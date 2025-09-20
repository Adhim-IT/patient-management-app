@extends('layouts.auth')

@section('title', 'Login')
@section('card-title', 'Masuk ke Akun Anda')
@section('card-subtitle', 'Silakan masukkan kredensial Anda untuk mengakses sistem')

@section('content')
<form action="{{ route('login.post') }}" method="POST" id="loginForm">
    @csrf
    

    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">
            <i class="bi bi-envelope"></i> Email
        </label>
        <input type="email" 
               class="form-control @error('email') is-invalid @enderror" 
               id="email" 
               name="email" 
               value="{{ old('email') }}" 
               placeholder="nama@pkuwsb.id"
               required 
               autocomplete="email" 
               autofocus>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">
            <i class="bi bi-info-circle"></i> Gunakan email dengan domain @pkuwsb.id
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-semibold">
            <i class="bi bi-lock"></i> Password
        </label>
        <div class="input-group">
            <input type="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   id="password" 
                   name="password" 
                   placeholder="Masukkan password Anda"
                   required 
                   autocomplete="current-password">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember" name="remember">
            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary py-2" id="loginBtn">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
        </button>
    </div>
</form>
@endsection

@section('footer-links')
<p class="text-muted">
    Belum punya akun? 
    <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">
        Daftar di sini
    </a>
</p>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('#togglePassword').click(function() {
        const passwordField = $('#password');
        const eyeIcon = $('#eyeIcon');
        
        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text');
            eyeIcon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            eyeIcon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    $('#email').on('blur', function() {
        const email = $(this).val();
        if (email && !email.endsWith('@pkuwsb.id')) {
            $(this).addClass('is-invalid');
            if (!$(this).siblings('.invalid-feedback').length) {
                $(this).after('<div class="invalid-feedback">Email harus menggunakan domain @pkuwsb.id</div>');
            }
        } else {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        }
    });

    $('#loginForm').on('submit', function() {
        $('#loginBtn').prop('disabled', true);
        $('#loginBtn').html('<i class="spinner-border spinner-border-sm me-2"></i>Memproses...');
    });

    $('#email').focus();
});
</script>
@endpush
