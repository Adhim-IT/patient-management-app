@extends('layouts.auth')

@section('title', 'Registrasi')
@section('card-title', 'Daftar Akun Baru')
@section('card-subtitle', 'Lengkapi form di bawah untuk membuat akun')

@section('content')
    <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data" id="registerForm">
        @csrf

        
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">
                <i class="bi bi-envelope"></i> Email <span class="text-danger">*</span>
            </label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                value="{{ old('email') }}" placeholder="nama@pkuwsb.id" required autocomplete="email">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">
                <i class="bi bi-info-circle"></i> Harus menggunakan domain @pkuwsb.id
            </div>
        </div>

        
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label fw-semibold">
                <i class="bi bi-person"></i> Nama Lengkap <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap"
                name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap Anda" required
                autocomplete="name">
            @error('nama_lengkap')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

                        
                
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">
                <i class="bi bi-lock"></i> Password <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Minimal 7 karakter" required autocomplete="new-password">
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            
            <div class="mt-2">
                <div class="password-requirements" id="passwordRequirements">
                    <div class="form-text text-muted">
                        <small>Password harus memenuhi:</small>
                    </div>
                    <ul class="list-unstyled mt-1" style="font-size: 0.875rem;">
                        <li id="req-length" class="text-muted">
                            <i class="bi bi-circle"></i> Minimal 7 karakter
                        </li>
                        <li id="req-number" class="text-muted">
                            <i class="bi bi-circle"></i> Mengandung angka
                        </li>
                        <li id="req-upper" class="text-muted">
                            <i class="bi bi-circle"></i> Mengandung huruf kapital
                        </li>
                        <li id="req-lower" class="text-muted">
                            <i class="bi bi-circle"></i> Mengandung huruf kecil
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        
        <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-semibold">
                <i class="bi bi-lock-fill"></i> Konfirmasi Password <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                    id="password_confirmation" name="password_confirmation" placeholder="Ulangi password Anda" required
                    autocomplete="new-password">
                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                    <i class="bi bi-eye" id="eyeIconConfirm"></i>
                </button>
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div id="passwordMatchIndicator" class="form-text"></div>
        </div>

        
        <div class="mb-4">
            <label for="avatar" class="form-label fw-semibold">
                <i class="bi bi-camera"></i> Avatar
            </label>
            <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatar" name="avatar"
                accept="image/jpeg,image/png,image/jpg,image/gif">
            @error('avatar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">
                <i class="bi bi-info-circle"></i> Opsional. Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.
            </div>

            
            <div id="imagePreview" class="mt-2" style="display: none;">
                <img id="previewImg" class="rounded" style="max-width: 100px; max-height: 100px;">
            </div>
        </div>

        
        <div class="d-grid">
            <button type="submit" class="btn btn-primary py-2" id="registerBtn">
                <i class="bi bi-person-plus"></i> Daftar Akun
            </button>
        </div>
    </form>
@endsection
@section('footer-links')
    <p class="text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">
            Masuk di sini
        </a>
    </p>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            
            $('#togglePassword').click(function () {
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

            $('#toggleConfirmPassword').click(function () {
                const passwordField = $('#password_confirmation');
                const eyeIcon = $('#eyeIconConfirm');

                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    eyeIcon.removeClass('bi-eye').addClass('bi-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    eyeIcon.removeClass('bi-eye-slash').addClass('bi-eye');
                }
            });

            
            $('#email').on('blur', function () {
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

            
            $('#password').on('input', function () {
                const password = $(this).val();
                checkPasswordStrength(password);
            });

            function checkPasswordStrength(password) {
                const requirements = {
                    length: password.length >= 7,
                    number: /[0-9]/.test(password),
                    upper: /[A-Z]/.test(password),
                    lower: /[a-z]/.test(password)
                };

                
                Object.keys(requirements).forEach(req => {
                    const element = $(`#req-${req}`);
                    const icon = element.find('i');

                    if (requirements[req]) {
                        element.removeClass('text-muted').addClass('text-success');
                        icon.removeClass('bi-circle').addClass('bi-check-circle-fill');
                    } else {
                        element.removeClass('text-success').addClass('text-muted');
                        icon.removeClass('bi-check-circle-fill').addClass('bi-circle');
                    }
                });
            }

            
            $('#password_confirmation').on('input', function () {
                const password = $('#password').val();
                const confirmPassword = $(this).val();
                const indicator = $('#passwordMatchIndicator');

                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        indicator.html('<i class="bi bi-check-circle text-success"></i> Password cocok')
                            .removeClass('text-danger').addClass('text-success');
                        $(this).removeClass('is-invalid').addClass('is-valid');
                    } else {
                        indicator.html('<i class="bi bi-x-circle text-danger"></i> Password tidak cocok')
                            .removeClass('text-success').addClass('text-danger');
                        $(this).removeClass('is-valid').addClass('is-invalid');
                    }
                } else {
                    indicator.html('');
                    $(this).removeClass('is-valid is-invalid');
                }
            });

            
            $('#avatar').on('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#previewImg').attr('src', e.target.result);
                        $('#imagePreview').show();
                    };
                    reader.readAsDataURL(file);
                } else {
                    $('#imagePreview').hide();
                }
            });

            
            $('#registerForm').on('submit', function () {
                $('#registerBtn').prop('disabled', true);
                $('#registerBtn').html('<i class="spinner-border spinner-border-sm me-2"></i>Mendaftar...');
            });
        });
    </script>
@endpush
