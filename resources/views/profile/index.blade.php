@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center patient-header">
                    <img src="{{ session('user_foto', asset('images/default-avatar.jpg')) }}"
                        class="rounded-circle me-3 shadow-sm" width="72" height="72" alt="Avatar">
                    <div>
                        <h1 class="h4 fw-bold mb-1">{{ session('user_nama', 'Pengguna') }}</h1>
                        <div class="text-muted">{{ session('user_email') }}</div>
                    </div>
                    <div class="ms-auto">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary"><i class="bi bi-pencil-square"></i>
                            Edit Profil</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light text-dark"><strong>Informasi Akun</strong></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted d-block">Nama Lengkap</small>
                            <div class="fw-semibold">{{ session('user_nama', 'Pengguna') }}</div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Email</small>
                            <div class="fw-semibold">{{ session('user_email') }}</div>
                        </div>
                        <div class="mb-0">
                            <small class="text-muted d-block">Peran</small>
                            <div class="fw-semibold">{{ session('user_role', 'Operator') }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light text-dark"><strong>Aksi</strong></div>
                    <div class="card-body d-grid gap-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary"><i
                                class="bi bi-speedometer2"></i> Kembali ke Dashboard</a>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-primary"><i class="bi bi-people"></i>
                            Kelola Pasien</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection