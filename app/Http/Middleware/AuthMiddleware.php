<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id')) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'error' => 'Unauthorized',
                    'message' => 'Anda harus login terlebih dahulu'
                ], 401);
            }
            
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini');
        }

        $user = \App\Models\User::find(session('user_id'));
        if (!$user) {
            session()->flush();
            
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'error' => 'User not found',
                    'message' => 'Akun tidak ditemukan'
                ], 401);
            }
            
            return redirect()->route('login')
                ->with('error', 'Sesi login tidak valid. Silakan login kembali');
        }

        return $next($request);
    }
}
