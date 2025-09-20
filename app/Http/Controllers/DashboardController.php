<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
           
            $user = AuthController::user();
            
            if (!$user) {
                return redirect()->route('login')->with('error', 'Session expired. Please login again.');
            }

            
            $stats = $this->getDashboardStats();
            
            $recentPatients = $this->getRecentPatients();

            return view('dashboard.index', compact('user', 'stats', 'recentPatients'));

        } catch (\Exception $e) {
            \Log::error('Dashboard error: ' . $e->getMessage());
            
            return view('dashboard.index', [
                'user' => AuthController::user(),
                'stats' => $this->getDefaultStats(),
                'recentPatients' => [],
                'error' => 'Terjadi kesalahan saat memuat data dashboard'
            ]);
        }
    }

    private function getDashboardStats(): array
    {
        try {
            $response = Http::withHeaders([
                'X-username' => config('services.mockapi.username'),
                'X-password' => config('services.mockapi.password'),
            ])->timeout(30)->get(config('services.mockapi.base_url') . '/patient', [
                'per_page' => 1,
                'page' => 1
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $totalPatients = $data['data']['total'] ?? 0;

                $maleResponse = Http::withHeaders([
                    'X-username' => config('services.mockapi.username'),
                    'X-password' => config('services.mockapi.password'),
                ])->timeout(30)->get(config('services.mockapi.base_url') . '/patient', [
                    'gender' => 'male',
                    'per_page' => 1
                ]);

                $femaleResponse = Http::withHeaders([
                    'X-username' => config('services.mockapi.username'),
                    'X-password' => config('services.mockapi.password'),
                ])->timeout(30)->get(config('services.mockapi.base_url') . '/patient', [
                    'gender' => 'female', 
                    'per_page' => 1
                ]);

                $maleCount = $maleResponse->successful() ? ($maleResponse->json()['data']['total'] ?? 0) : 0;
                $femaleCount = $femaleResponse->successful() ? ($femaleResponse->json()['data']['total'] ?? 0) : 0;

                return [
                    'total_patients' => $totalPatients,
                    'male_patients' => $maleCount,
                    'female_patients' => $femaleCount,
                    'api_status' => 'connected'
                ];
            }

        } catch (\Exception $e) {
            \Log::error('Dashboard stats API error: ' . $e->getMessage());
        }

        return $this->getDefaultStats();
    }

    private function getRecentPatients(): array
    {
        try {
            $response = Http::withHeaders([
                'X-username' => config('services.mockapi.username'),
                'X-password' => config('services.mockapi.password'),
            ])->timeout(30)->get(config('services.mockapi.base_url') . '/patient', [
                'per_page' => 5,
                'page' => 1
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $patients = $data['data']['data'] ?? [];
                
                return $patients;
            }

        } catch (\Exception $e) {
            \Log::error('Recent patients API error: ' . $e->getMessage());
        }

        return [];
    }

   
    private function getDefaultStats(): array
    {
        return [
            'total_patients' => 0,
            'male_patients' => 0,
            'female_patients' => 0,
            'api_status' => 'disconnected'
        ];
    }
}
