<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('user_id')) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        if (session()->has('user_id')) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:7'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 7 karakter'
        ]);

        if (!User::isValidPkuwsbEmail($request->email)) {
            return back()->withErrors([
                'email' => 'Email harus menggunakan domain @pkuwsb.id'
            ])->withInput();
        }

        $user = User::byEmail($request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah'
            ])->withInput();
        }

        session([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_nama' => $user->nama_lengkap,
            'user_foto' => $user->foto_profil_url
        ]);

        return redirect()->route('dashboard')->with('success', 'Login berhasil! Selamat datang ' . $user->first_name);
    }

    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:7',
            'password_confirmation' => 'required|same:password',
            'nama_lengkap' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 7 karakter',
            'password_confirmation.required' => 'Konfirmasi password harus diisi',
            'password_confirmation.same' => 'Konfirmasi password tidak cocok',
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter',
            'avatar.image' => 'File harus berupa gambar',
            'avatar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'avatar.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        if (!User::isValidPkuwsbEmail($request->email)) {
            return back()->withErrors([
                'email' => 'Email harus menggunakan domain @pkuwsb.id'
            ])->withInput();
        }

        if (!User::isValidPassword($request->password)) {
            $passwordErrors = User::getPasswordValidationErrors($request->password);
            return back()->withErrors([
                'password' => implode(', ', $passwordErrors)
            ])->withInput();
        }

        try {
            $fotoProfilPath = null;
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $filename = time() . '_' . Str::slug($request->nama_lengkap) . '.' . $file->getClientOriginalExtension();
                $storedPath = $file->storeAs('avatars', $filename, 'public');
                if (!$storedPath) {
                    return back()->withErrors([
                        'avatar' => 'Gagal mengupload avatar'
                    ])->withInput();
                }
                $fotoProfilPath = basename($storedPath);
            }

            $user = User::create([
                'email' => $request->email,
                'password' => $request->password,
                'nama_lengkap' => $request->nama_lengkap,
                'avatar' => $fotoProfilPath
            ]);

            session([
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_nama' => $user->nama_lengkap,
                'user_foto' => $user->foto_profil_url
            ]);

            return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang ' . $user->first_name);

        } catch (\Exception $e) {
            if (!empty($fotoProfilPath) && Storage::disk('public')->exists('avatars/' . $fotoProfilPath)) {
                Storage::disk('public')->delete('avatars/' . $fotoProfilPath);
            }

            return back()->withErrors([
                'general' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.'
            ])->withInput();
        }
    }

    public function logout(Request $request)
    {
        session()->flush();
        
        $request->session()->regenerate();

        return redirect()->route('login')->with('success', 'Logout berhasil');
    }

    public static function user()
    {
        if (!session()->has('user_id')) {
            return null;
        }

        return User::find(session('user_id'));
    }

    public static function check()
    {
        return session()->has('user_id');
    }

    public static function id()
    {
        return session('user_id');
    }

    public static function showProfile()
    {
        return view('profile.index');
    }

    public static function updateProfile(Request $request)
    {
        $user = User::find(session('user_id'));

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'nama.required' => 'Nama lengkap harus diisi',
            'nama.max' => 'Nama lengkap maksimal 255 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'avatar.image' => 'File harus berupa gambar',
            'avatar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'avatar.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        if (!User::isValidPkuwsbEmail($request->email)) {
            return back()->withErrors([
                'email' => 'Email harus menggunakan domain @pkuwsb.id'
            ])->withInput();
        }

        $oldAvatar = $user->avatar;

        $user->nama_lengkap = $request->nama;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . Str::slug($request->nama) . '.' . $file->getClientOriginalExtension();
            $storedPath = $file->storeAs('avatars', $filename, 'public');
            $user->avatar = basename($storedPath);
        }

        $user->save();

        if ($request->hasFile('avatar') && $oldAvatar && $oldAvatar !== $user->avatar && Storage::disk('public')->exists('avatars/' . $oldAvatar)) {
            Storage::disk('public')->delete('avatars/' . $oldAvatar);
        }

        session([
            'user_email' => $user->email,
            'user_nama' => $user->nama_lengkap,
            'user_foto' => $user->foto_profil_url
        ]);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diupdate');
    }

    public static function showProfileEdit()
    {
        return view('profile.edit');
    }
}
