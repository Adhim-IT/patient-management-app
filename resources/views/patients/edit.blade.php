@extends('layouts.app')

@section('title', 'Edit Pasien - ' . ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? ''))

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">
                            <i class="bi bi-pencil-square text-warning"></i>
                            Edit Data Pasien
                        </h1>
                        <p class="text-muted mb-0">
                            Memperbarui data: <strong>{{ $patient['first_name'] ?? '' }}
                                {{ $patient['last_name'] ?? '' }}</strong>
                            <span class="badge bg-primary">{{ $patient['rm_number'] }}</span>
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('patients.show', $patient['id']) }}" class="btn btn-outline-info me-2">
                            <i class="bi bi-eye"></i>
                            Lihat Detail
                        </a>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('patients.update', $patient['id']) }}" method="POST" id="patientEditForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                    
                <div class="col-lg-8">
                        
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">
                                    <i class="bi bi-person-circle"></i>
                                    Informasi Pribadi
                                </h5>
                                <div class="d-flex align-items-center">
                                    @if(!empty($patient['avatar']))
                                        <img src="{{ $patient['avatar'] }}" alt="Current Avatar" class="rounded-circle me-2"
                                            width="40" height="40">
                                    @endif
                                    <small class="text-white-50">ID: {{ $patient['id'] }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">   

                                <div class="col-md-6">
                                    <label for="rm_number" class="form-label fw-semibold">
                                        <i class="bi bi-hash"></i> No. Rekam Medis <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('rm_number') is-invalid @enderror"
                                        id="rm_number" name="rm_number"
                                        value="{{ old('rm_number', $patient['rm_number']) }}" required>
                                    @error('rm_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="avatar_file" class="form-label fw-semibold">
                                        <i class="bi bi-image"></i> Avatar (File Gambar)
                                    </label>
                                    <input type="file" class="form-control @error('avatar_file') is-invalid @enderror" id="avatar_file"
                                        name="avatar_file" accept="image/*">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah. Maks 2MB. Format: jpg, jpeg, png, gif.</small>
                                    @error('avatar_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if(!empty($patient['avatar']))
                                        <div class="form-text">
                                            Avatar saat ini: <a href="{{ $patient['avatar'] }}" target="_blank">Lihat</a>
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label fw-semibold">
                                        <i class="bi bi-person"></i> Nama Depan <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name"
                                        value="{{ old('first_name', $patient['first_name']) }}" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label fw-semibold">
                                        <i class="bi bi-person"></i> Nama Belakang <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name"
                                        value="{{ old('last_name', $patient['last_name']) }}" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="gender" class="form-label fw-semibold">
                                        <i class="bi bi-gender-ambiguous"></i> Jenis Kelamin <span
                                            class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('gender') is-invalid @enderror" id="gender"
                                        name="gender" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        @foreach($enums['gender'] as $value => $label)
                                            <option value="{{ $value }}" {{ (old('gender', $patient['gender']) == $value) ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="birth_place" class="form-label fw-semibold">
                                        <i class="bi bi-geo-alt"></i> Tempat Lahir
                                    </label>
                                    <input type="text" class="form-control @error('birth_place') is-invalid @enderror"
                                        id="birth_place" name="birth_place"
                                        value="{{ old('birth_place', $patient['birth_place'] ?? '') }}">
                                    @error('birth_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="birth_date" class="form-label fw-semibold">
                                        <i class="bi bi-calendar"></i> Tanggal Lahir
                                    </label>
                                    <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                        id="birth_date" name="birth_date"
                                        value="{{ old('birth_date', $patient['birth_date'] ? date('Y-m-d', strtotime($patient['birth_date'])) : '') }}">
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="phone_number" class="form-label fw-semibold">
                                        <i class="bi bi-telephone"></i> Nomor Telepon
                                    </label>
                                    <input type="tel" class="form-control @error('phone_number') is-invalid @enderror"
                                        id="phone_number" name="phone_number"
                                        value="{{ old('phone_number', $patient['phone_number'] ?? '') }}">
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-house-door"></i>
                                Informasi Alamat
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label for="street_address" class="form-label fw-semibold">
                                        <i class="bi bi-signpost"></i> Alamat Jalan
                                    </label>
                                    <textarea class="form-control @error('street_address') is-invalid @enderror"
                                        id="street_address" name="street_address"
                                        rows="3">{{ old('street_address', $patient['street_address'] ?? '') }}</textarea>
                                    @error('street_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="city_address" class="form-label fw-semibold">
                                        <i class="bi bi-building"></i> Kota/Kabupaten
                                    </label>
                                    <input type="text" class="form-control @error('city_address') is-invalid @enderror"
                                        id="city_address" name="city_address"
                                        value="{{ old('city_address', $patient['city_address'] ?? '') }}">
                                    @error('city_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="state_address" class="form-label fw-semibold">
                                        <i class="bi bi-map"></i> Provinsi
                                    </label>
                                    <input type="text" class="form-control @error('state_address') is-invalid @enderror"
                                        id="state_address" name="state_address"
                                        value="{{ old('state_address', $patient['state_address'] ?? '') }}">
                                    @error('state_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                        
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-exclamation-triangle"></i>
                                Kontak Darurat
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="emergency_full_name" class="form-label fw-semibold">
                                        <i class="bi bi-person-plus"></i> Nama Lengkap
                                    </label>
                                    <input type="text"
                                        class="form-control @error('emergency_full_name') is-invalid @enderror"
                                        id="emergency_full_name" name="emergency_full_name"
                                        value="{{ old('emergency_full_name', $patient['emergency_full_name'] ?? '') }}">
                                    @error('emergency_full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="emergency_phone_number" class="form-label fw-semibold">
                                        <i class="bi bi-telephone-plus"></i> Nomor Telepon
                                    </label>
                                    <input type="tel"
                                        class="form-control @error('emergency_phone_number') is-invalid @enderror"
                                        id="emergency_phone_number" name="emergency_phone_number"
                                        value="{{ old('emergency_phone_number', $patient['emergency_phone_number'] ?? '') }}">
                                    @error('emergency_phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-card-checklist"></i>
                                Data Identitas & Medis
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label for="identity_number" class="form-label fw-semibold">
                                        <i class="bi bi-card-text"></i> NIK
                                    </label>
                                    <input type="text" class="form-control @error('identity_number') is-invalid @enderror"
                                        id="identity_number" name="identity_number"
                                        value="{{ old('identity_number', $patient['identity_number'] ?? '') }}">
                                    @error('identity_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="bpjs_number" class="form-label fw-semibold">
                                        <i class="bi bi-credit-card"></i> No. BPJS
                                    </label>
                                    <input type="text" class="form-control @error('bpjs_number') is-invalid @enderror"
                                        id="bpjs_number" name="bpjs_number"
                                        value="{{ old('bpjs_number', $patient['bpjs_number'] ?? '') }}">
                                    @error('bpjs_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="blood_type" class="form-label fw-semibold">
                                        <i class="bi bi-droplet"></i> Golongan Darah
                                    </label>
                                    <select class="form-select @error('blood_type') is-invalid @enderror" id="blood_type"
                                        name="blood_type">
                                        <option value="">Pilih Golongan Darah</option>
                                        @foreach($enums['blood_type'] as $type)
                                            <option value="{{ $type }}" {{ (old('blood_type', $patient['blood_type'] ?? '') == $type) ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('blood_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                                
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-people"></i>
                                Informasi Sosial
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label for="ethnic" class="form-label fw-semibold">
                                        <i class="bi bi-globe"></i> Suku
                                    </label>
                                    <select class="form-select @error('ethnic') is-invalid @enderror" id="ethnic"
                                        name="ethnic">
                                        <option value="">Pilih Suku</option>
                                        @foreach($enums['ethnic'] as $ethnic)
                                            <option value="{{ $ethnic }}" {{ (old('ethnic', $patient['ethnic'] ?? '') == $ethnic) ? 'selected' : '' }}>
                                                {{ $ethnic }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('ethnic')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="education" class="form-label fw-semibold">
                                        <i class="bi bi-mortarboard"></i> Pendidikan
                                    </label>
                                    <select class="form-select @error('education') is-invalid @enderror" id="education"
                                        name="education">
                                        <option value="">Pilih Pendidikan</option>
                                        @foreach($enums['education'] as $education)
                                            <option value="{{ $education }}" {{ (old('education', $patient['education'] ?? '') == $education) ? 'selected' : '' }}>
                                                {{ $education }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('education')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="married_status" class="form-label fw-semibold">
                                        <i class="bi bi-heart"></i> Status Pernikahan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('married_status') is-invalid @enderror"
                                        id="married_status" name="married_status" required>
                                        <option value="">Pilih Status</option>
                                        @foreach($enums['married_status'] as $status)
                                            <option value="{{ $status }}" {{ (old('married_status', $patient['married_status']) == $status) ? 'selected' : '' }}>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('married_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="job" class="form-label fw-semibold">
                                        <i class="bi bi-briefcase"></i> Pekerjaan
                                    </label>
                                    <select class="form-select @error('job') is-invalid @enderror" id="job" name="job">
                                        <option value="">Pilih Pekerjaan</option>
                                        @foreach($enums['job'] as $job)
                                            <option value="{{ $job }}" {{ (old('job', $patient['job'] ?? '') == $job) ? 'selected' : '' }}>
                                                {{ $job }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('job')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-dark text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-person-hearts"></i>
                                Informasi Keluarga
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="father_name" class="form-label fw-semibold">
                                        <i class="bi bi-person"></i> Nama Ayah
                                    </label>
                                    <input type="text" class="form-control @error('father_name') is-invalid @enderror"
                                        id="father_name" name="father_name"
                                        value="{{ old('father_name', $patient['father_name'] ?? '') }}">
                                    @error('father_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="mother_name" class="form-label fw-semibold">
                                        <i class="bi bi-person"></i> Nama Ibu
                                    </label>
                                    <input type="text" class="form-control @error('mother_name') is-invalid @enderror"
                                        id="mother_name" name="mother_name"
                                        value="{{ old('mother_name', $patient['mother_name'] ?? '') }}">
                                    @error('mother_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light text-dark">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-chat-dots"></i>
                                Informasi Tambahan
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="communication_barrier" class="form-label fw-semibold">
                                        <i class="bi bi-chat-square-text"></i> Hambatan Komunikasi
                                    </label>
                                    <textarea class="form-control @error('communication_barrier') is-invalid @enderror"
                                        id="communication_barrier" name="communication_barrier"
                                        rows="2">{{ old('communication_barrier', $patient['communication_barrier'] ?? '') }}</textarea>
                                    @error('communication_barrier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="disability_status" class="form-label fw-semibold">
                                        <i class="bi bi-universal-access"></i> Status Disabilitas
                                    </label>
                                    <input type="text" class="form-control @error('disability_status') is-invalid @enderror"
                                        id="disability_status" name="disability_status"
                                        value="{{ old('disability_status', $patient['disability_status'] ?? '') }}">
                                    @error('disability_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-muted text-dark">
                            <h6 class="fw-bold mb-0">
                                <i class="bi bi-clock-history"></i>
                                Informasi Sistem
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-12">
                                    <small class="text-muted">
                                        <strong>Dibuat:</strong>
                                        {{ isset($patient['created_at']) ? date('d/m/Y H:i', strtotime($patient['created_at'])) : '-' }}
                                    </small>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted">
                                        <strong>Diperbarui:</strong>
                                        {{ isset($patient['updated_at']) ? date('d/m/Y H:i', strtotime($patient['updated_at'])) : '-' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning btn-lg" id="updateBtn">
                                    <i class="bi bi-check-circle"></i>
                                    Perbarui Data Pasien
                                </button>
                                <a href="{{ route('patients.show', $patient['id']) }}" class="btn btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                    Lihat Detail
                                </a>
                                <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i>
                                    Batal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Phone number formatting
            $('#phone_number, #emergency_phone_number').on('input', function () {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 0 && !value.startsWith('0')) {
                    value = '0' + value;
                }
                $(this).val(value);
            });

            // Auto calculate age from birth date
            $('#birth_date').on('change', function () {
                const birthDate = new Date($(this).val());
                const today = new Date();
                const age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));

                if (age > 0) {
                    if (!$('#ageDisplay').length) {
                        $(this).after(`<div class="form-text text-success" id="ageDisplay"><i class="bi bi-info-circle"></i> Umur: ${age} tahun</div>`);
                    } else {
                        $('#ageDisplay').html(`<i class="bi bi-info-circle"></i> Umur: ${age} tahun`);
                    }
                } else {
                    $('#ageDisplay').remove();
                }
            });

            // Trigger age calculation on page load
            if ($('#birth_date').val()) {
                $('#birth_date').trigger('change');
            }

            // Form validation and submission
            $('#patientEditForm').on('submit', function (e) {
                let isValid = true;

                // Check required fields
                $(this).find('input[required], select[required]').each(function () {
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);

                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Mohon periksa kembali data yang Anda masukkan',
                        confirmButtonText: 'OK'
                    });
                    return false;
                }

                // Show confirmation before updating
                e.preventDefault();

                Swal.fire({
                    title: 'Konfirmasi Perubahan',
                    text: 'Apakah Anda yakin ingin memperbarui data pasien ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#ffc107',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Perbarui',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        $('#updateBtn').prop('disabled', true);
                        $('#updateBtn').html('<i class="spinner-border spinner-border-sm me-2"></i>Memperbarui...');

                        // Show processing alert
                        Swal.fire({
                            title: 'Memperbarui Data',
                            text: 'Sedang memproses perubahan data pasien...',
                            icon: 'info',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Submit form
                        $(this)[0].submit();
                    }
                });
            });

            // Real-time validation
            $('input, select, textarea').on('blur', function () {
                if ($(this).attr('required') && !$(this).val()) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            // Clear validation errors on input
            $('input, select, textarea').on('input change', function () {
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').remove();
            });
        });
    </script>
@endpush