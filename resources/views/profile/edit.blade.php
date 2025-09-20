@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h4 fw-bold">Edit Profil</h1>
                <p class="text-muted mb-0">Perbarui data akun Anda.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light text-dark"><strong>Informasi Akun</strong></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    value="{{ old('nama', session('user_nama')) }}" required>
                                <small class="text-muted">Gunakan nama lengkap sesuai identitas.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', session('user_email')) }}" required>
                                <small class="text-muted">Gunakan email domain @pkuwsb.id.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Profil (Avatar)</label>
                                <input type="file" name="avatar" class="form-control" accept="image/*">
                                <small class="text-muted">Format: jpg, jpeg, png, gif. Maks 2MB.</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan
                                    Perubahan</button>
                                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light text-dark"><strong>Pratinjau Avatar</strong></div>
                    <div class="card-body text-center">
                        <img src="{{ session('user_foto', asset('images/default-avatar.jpg')) }}"
                            class="rounded-circle mb-3 shadow-sm" width="120" height="120" alt="Avatar">
                        <div class="fw-semibold">{{ session('user_nama') }}</div>
                        <div class="text-muted">{{ session('user_email') }}</div>
                        <div class="small text-muted mt-2">Avatar baru akan terlihat setelah disimpan.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection