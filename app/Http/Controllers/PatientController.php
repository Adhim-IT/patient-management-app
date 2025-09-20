<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    private $apiBaseUrl;
    private $apiHeaders;

    public function __construct()
    {
        $this->apiBaseUrl = config('services.mockapi.base_url');
        $this->apiHeaders = [
            'X-username' => config('services.mockapi.username'),
            'X-password' => config('services.mockapi.password'),
            'Accept' => 'application/json',
            'Cache-Control' => 'no-cache',
        ];
    }

    private function http()
    {
        return Http::withHeaders($this->apiHeaders)
            ->timeout(config('services.mockapi.timeout', 30));
    }

    private function normalizePatient(array $patient): array
    {
        if (isset($patient['ethnic']) && is_string($patient['ethnic'])) {
            $decoded = json_decode($patient['ethnic'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                if (is_array($decoded)) {
                    $patient['ethnic'] = implode(', ', $decoded);
                } elseif (is_string($decoded)) {
                    $patient['ethnic'] = $decoded;
                }
            } else {
                if (preg_match('/^\".*\"$/', $patient['ethnic'])) {
                    $patient['ethnic'] = trim($patient['ethnic'], '"');
                }
            }
        }
        return $patient;
    }

    public function index(Request $request)
    {
        try {
            $params = [
                'page' => $request->get('page', 1),
                'per_page' => $request->get('per_page', 10),
                't' => time(), // cache-busting
            ];

            if ($request->filled('search')) {
                $term = $request->get('search');
                $params['search'] = $term;
                $params['q'] = $term;
                $params['name'] = $term;
                $params['rm_number'] = $term;
            }

            if ($request->filled('filter') && $request->filled('filter_value')) {
                $params[$request->get('filter')] = $request->get('filter_value');
            }

            $url = $this->apiBaseUrl . '/patient';
            Log::info('Patient index request', ['url' => $url, 'params' => $params]);
            $response = $this->http()->get($url, $params);
            Log::info('Patient index response', ['status' => $response->status()]);

            if ($response->successful()) {
                $data = $response->json();
                $patients = $data['data']['data'] ?? [];
                $patients = array_map(function ($p) { return $this->normalizePatient($p); }, $patients);
                $pagination = [
                    'current_page' => $data['data']['current_page'] ?? 1,
                    'last_page' => $data['data']['last_page'] ?? 1,
                    'per_page' => $data['data']['per_page'] ?? 10,
                    'total' => $data['data']['total'] ?? 0
                ];
            } else {
                Log::warning('Patient index failed', ['status' => $response->status(), 'body' => $response->body()]);
                throw new \Exception('API Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Patient index error: ' . $e->getMessage());
            $patients = [];
            $pagination = ['current_page' => 1, 'last_page' => 1, 'per_page' => 10, 'total' => 0];
            session()->flash('error', 'Gagal memuat data pasien: ' . $e->getMessage());
        }
        $filterOptions = $this->getFilterOptions();

        return view('patients.index', compact('patients', 'pagination', 'filterOptions'));
    }

    public function create()
    {
        $enums = $this->getEnumOptions();
        return view('patients.create', compact('enums'));
    }

    public function store(Request $request)
   {
        $validated = $request->validate([
            'rm_number' => 'required|digits:6',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:male,female',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'phone_number' => 'nullable|string|max:20',
            'street_address' => 'nullable|string',
            'city_address' => 'nullable|string|max:100',
            'state_address' => 'nullable|string|max:100',
            'emergency_full_name' => 'nullable|string|max:150',
            'emergency_phone_number' => 'nullable|string|max:20',
            'identity_number' => 'nullable|digits:16',
            'bpjs_number' => 'nullable|digits:13',
            'ethnic' => 'nullable|string',
            'education' => 'nullable|in:SD,SMP,SMA,D1,D2,D3,D4,S1,S2,S3,Pendidikan Profesi',
            'communication_barrier' => 'nullable|string',
            'disability_status' => 'nullable|string|max:100',
            'married_status' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'father_name' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:100',
            'job' => 'nullable|in:Pelajar,Mahasiswa,Pegawai Negeri,Pegawai Swasta,Wiraswasta,Petani,Nelayan,Buruh,Ibu Rumah Tangga,Tidak Bekerja,Pensiunan,Lainnya',
            'blood_type' => 'nullable|in:A,B,O,AB'
        ], [
            'rm_number.digits' => 'No. RM harus 6 digit',
            'identity_number.digits' => 'NIK harus 16 digit',
            'bpjs_number.digits' => 'Nomor BPJS harus 13 digit',
            'avatar_file.image' => 'File avatar harus berupa gambar',
            'avatar_file.mimes' => 'Format avatar harus jpg, jpeg, png, atau gif',
            'avatar_file.max' => 'Ukuran avatar maksimal 2MB'
        ]);

        try {
            if ($request->hasFile('avatar_file')) {
                $file = $request->file('avatar_file');
                $filename = time() . '_' . Str::slug($request->first_name . ' ' . $request->last_name) . '.' . $file->getClientOriginalExtension();
                $storedPath = $file->storeAs('avatars', $filename, 'public');
                $publicUrl = asset('storage/' . $storedPath);
                $validated['avatar'] = $publicUrl;
            }
            unset($validated['avatar_file']);
            if (isset($validated['ethnic']) && !empty($validated['ethnic'])) {
                $validated['ethnic'] = json_encode([$validated['ethnic']]);
            }

            $url = $this->apiBaseUrl . '/patient';
            Log::info('Patient create request', ['url' => $url, 'payload' => $validated]);
            $response = $this->http()->asJson()->post($url, $validated);
            Log::info('Patient create response', ['status' => $response->status(), 'body' => $response->body()]);

            if ($response->successful()) {
                return redirect()->route('patients.index')
                    ->with('success', 'Pasien berhasil ditambahkan');
            }
            if ($response->status() === 422) {
                $json = $response->json();
                $apiErrors = $json['errors'] ?? [];
                // Normalize keys to match our inputs
                return back()->withErrors($apiErrors)->withInput();
            }

            $status = $response->status();
            $body = $response->body();
            Log::warning('Patient create failed', ['status' => $status, 'body' => $body]);
            $errorData = $response->json();
            $errorMessage = $errorData['message'] ?? 'Gagal menambahkan pasien (status ' . $status . ')';
            
            return back()->withErrors(['api_error' => $errorMessage])->withInput();

        } catch (\Exception $e) {
            Log::error('Patient store error: ' . $e->getMessage());
            return back()->withErrors(['api_error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function show($id)
    {
        try {
            $url = $this->apiBaseUrl . "/patient/{$id}";
            $response = $this->http()->get($url);

            if ($response->successful()) {
                $data = $response->json();
                $patient = $data['data'] ?? $data;
                $patient = $this->normalizePatient($patient);
                return view('patients.show', compact('patient'));
            } elseif ($response->status() === 404) {
                return redirect()->route('patients.index')
                    ->with('error', 'Pasien tidak ditemukan');
            } else {
                throw new \Exception('API Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Patient show error: ' . $e->getMessage());
            return redirect()->route('patients.index')
                ->with('error', 'Gagal memuat data pasien: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $url = $this->apiBaseUrl . "/patient/{$id}";
            $response = $this->http()->get($url);

            if ($response->successful()) {
                $data = $response->json();
                $patient = $data['data'] ?? $data;
                $patient = $this->normalizePatient($patient);
                $enums = $this->getEnumOptions();
                return view('patients.edit', compact('patient', 'enums'));
            } elseif ($response->status() === 404) {
                return redirect()->route('patients.index')
                    ->with('error', 'Pasien tidak ditemukan');
            } else {
                throw new \Exception('API Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Patient edit error: ' . $e->getMessage());
            return redirect()->route('patients.index')
                ->with('error', 'Gagal memuat data pasien: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'rm_number' => 'required|digits:6',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:male,female',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'phone_number' => 'nullable|string|max:20',
            'street_address' => 'nullable|string',
            'city_address' => 'nullable|string|max:100',
            'state_address' => 'nullable|string|max:100',
            'emergency_full_name' => 'nullable|string|max:150',
            'emergency_phone_number' => 'nullable|string|max:20',
            'identity_number' => 'nullable|digits:16',
            'bpjs_number' => 'nullable|digits:13',
            'ethnic' => 'nullable|string',
            'education' => 'nullable|in:SD,SMP,SMA,D1,D2,D3,D4,S1,S2,S3,Pendidikan Profesi',
            'communication_barrier' => 'nullable|string',
            'disability_status' => 'nullable|string|max:100',
            'married_status' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'father_name' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:100',
            'job' => 'nullable|in:Pelajar,Mahasiswa,Pegawai Negeri,Pegawai Swasta,Wiraswasta,Petani,Nelayan,Buruh,Ibu Rumah Tangga,Tidak Bekerja,Pensiunan,Lainnya',
            'blood_type' => 'nullable|in:A,B,O,AB'
        ], [
            'rm_number.digits' => 'No. RM harus 6 digit',
            'identity_number.digits' => 'NIK harus 16 digit',
            'bpjs_number.digits' => 'Nomor BPJS harus 13 digit',
            'avatar_file.image' => 'File avatar harus berupa gambar',
            'avatar_file.mimes' => 'Format avatar harus jpg, jpeg, png, atau gif',
            'avatar_file.max' => 'Ukuran avatar maksimal 2MB'
        ]);

        try {
            // Handle avatar upload (optional)
            if ($request->hasFile('avatar_file')) {
                $file = $request->file('avatar_file');
                $filename = time() . '_' . Str::slug($request->first_name . ' ' . $request->last_name) . '.' . $file->getClientOriginalExtension();
                $storedPath = $file->storeAs('avatars', $filename, 'public');
                $publicUrl = asset('storage/' . $storedPath);
                $validated['avatar'] = $publicUrl;
            }
            unset($validated['avatar_file']);

            // API mengharapkan ethnic sebagai JSON string
            if (isset($validated['ethnic']) && !empty($validated['ethnic'])) {
                $validated['ethnic'] = json_encode([$validated['ethnic']]);
            }

            $url = $this->apiBaseUrl . "/patient/{$id}";
            Log::info('Patient update request', ['url' => $url, 'payload' => $validated]);
            $response = $this->http()->asJson()->put($url, $validated);
            Log::info('Patient update response', ['status' => $response->status(), 'body' => $response->body()]);

            if ($response->successful()) {
                return redirect()->route('patients.show', $id)
                    ->with('success', 'Data pasien berhasil diperbarui');
            }

            if ($response->status() === 422) {
                $json = $response->json();
                $apiErrors = $json['errors'] ?? [];
                return back()->withErrors($apiErrors)->withInput();
            }

            $status = $response->status();
            $body = $response->body();
            Log::warning('Patient update failed', ['status' => $status, 'body' => $body]);
            $errorData = $response->json();
            $errorMessage = $errorData['message'] ?? 'Gagal memperbarui data pasien (status ' . $status . ')';
            
            return back()->withErrors(['api_error' => $errorMessage])->withInput();

        } catch (\Exception $e) {
            Log::error('Patient update error: ' . $e->getMessage());
            return back()->withErrors(['api_error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $url = $this->apiBaseUrl . "/patient/{$id}";
            $response = $this->http()->delete($url);

            if ($response->successful()) {
                return redirect()->route('patients.index')
                    ->with('success', 'Pasien berhasil dihapus');
            } elseif ($response->status() === 404) {
                return redirect()->route('patients.index')
                    ->with('error', 'Pasien tidak ditemukan');
            } else {
                throw new \Exception('API Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Patient destroy error: ' . $e->getMessage());
            return redirect()->route('patients.index')
                ->with('error', 'Gagal menghapus pasien: ' . $e->getMessage());
        }
    }

    public function getDetailAjax($id)
    {
        try {
            $url = $this->apiBaseUrl . "/patient/{$id}";
            $response = $this->http()->get($url);

            if ($response->successful()) {
                $data = $response->json();
                $patient = $data['data'] ?? $data;
                $patient = $this->normalizePatient($patient);
                
                return response()->json([
                    'success' => true,
                    'data' => $patient
                ]);
            } elseif ($response->status() === 404) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pasien tidak ditemukan'
                ], 404);
            } else {
                throw new \Exception('API Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Patient AJAX detail error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data pasien: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $searchTerm = $request->get('q', '');
            
            $params = [
                'search' => $searchTerm,
                'q' => $searchTerm,
                'name' => $searchTerm,
                'rm_number' => $searchTerm,
                'per_page' => 10,
                't' => time(),
            ];

            $url = $this->apiBaseUrl . '/patient';
            $response = $this->http()->get($url, $params);

            if ($response->successful()) {
                $data = $response->json();
                $list = $data['data']['data'] ?? [];
                $list = array_map(function ($p) { return $this->normalizePatient($p); }, $list);
                return response()->json([
                    'success' => true,
                    'data' => $list
                ]);
            } else {
                throw new \Exception('API Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Patient search error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan pencarian: ' . $e->getMessage()
            ], 500);
        }
    }

    public function filter(Request $request)
    {
        try {
            $filterField = $request->get('field');
            $filterValue = $request->get('value');
            
            $params = [
                'per_page' => 10,
                $filterField => $filterValue,
                't' => time(),
            ];

            $url = $this->apiBaseUrl . '/patient';
            $response = $this->http()->get($url, $params);

            if ($response->successful()) {
                $data = $response->json();
                $list = $data['data']['data'] ?? [];
                $list = array_map(function ($p) { return $this->normalizePatient($p); }, $list);
                return response()->json([
                    'success' => true,
                    'data' => $list
                ]);
            } else {
                throw new \Exception('API Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Patient filter error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan filter: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getEnumOptions(): array
    {
        return [
            'gender' => ['male' => 'Laki-laki', 'female' => 'Perempuan'],
            'ethnic' => ['Jawa', 'Sunda', 'Batak', 'Minang', 'Bugis', 'Papua', 'Lainnya'],
            'education' => ['SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3', 'Pendidikan Profesi'],
            'married_status' => ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'],
            'job' => ['Pelajar', 'Mahasiswa', 'Pegawai Negeri', 'Pegawai Swasta', 'Wiraswasta', 'Petani', 'Nelayan', 'Buruh', 'Ibu Rumah Tangga', 'Tidak Bekerja', 'Pensiunan', 'Lainnya'],
            'blood_type' => ['A', 'B', 'O', 'AB']
        ];
    }

    private function getFilterOptions(): array
    {
        return [
            'gender' => 'Jenis Kelamin',
            'education' => 'Pendidikan', 
            'married_status' => 'Status Pernikahan',
            'blood_type' => 'Golongan Darah'
        ];
    }
}