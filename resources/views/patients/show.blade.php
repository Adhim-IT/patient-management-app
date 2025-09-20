@extends('layouts.app')

@section('title', 'Detail Pasien - ' . ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? ''))

@section('content')
    <div class="container">

        <div class="row mb-4">
            <div class="col-12 patient-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="{{ $patient['avatar'] ?? asset('images/default-patient.png') }}" alt="Avatar"
                            class="rounded-circle me-3" width="60" height="60">
                        <div>
                            <h1 class="h3 fw-bold text-dark mb-1">
                                {{ $patient['first_name'] ?? '' }} {{ $patient['last_name'] ?? '' }}
                            </h1>
                            <div class="d-flex flex-wrap gap-2 align-items-center text-muted">
                                <span class="badge rounded-pill bg-light text-dark border">RM:
                                    {{ $patient['rm_number'] }}</span>
                                @if($patient['gender'] == 'male')
                                    <span class="badge rounded-pill bg-light text-dark border">Laki-laki</span>
                                @else
                                    <span class="badge rounded-pill bg-light text-dark border">Perempuan</span>
                                @endif
                                @if(!empty($patient['blood_type']))
                                    <span class="badge rounded-pill bg-light text-dark border">Gol.
                                        {{ $patient['blood_type'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div>
                        <a href="/patients/{{ $patient['id'] }}/edit" class="btn btn-outline-primary me-2">
                            <i class="bi bi-pencil-square"></i>
                            Edit Data
                        </a>
                        <button type="button" class="btn btn-outline-danger me-2" id="deleteBtn"
                            data-patient-id="{{ $patient['id'] }}"
                            data-patient-name="{{ ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '') }}">
                            <i class="bi bi-trash"></i>
                            Hapus
                        </button>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light text-dark">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-circle"></i>
                            Informasi Pribadi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-hash text-primary me-2"></i>
                                        <strong>No. Rekam Medis</strong>
                                    </div>
                                    <div class="ms-4">
                                        <span class="badge bg-primary fs-6">{{ $patient['rm_number'] }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-gender-ambiguous text-primary me-2"></i>
                                        <strong>Jenis Kelamin</strong>
                                    </div>
                                    <div class="ms-4">
                                        @if($patient['gender'] == 'male')
                                            <span class="badge bg-info">
                                                <i class="bi bi-person-standing"></i> Laki-laki
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="bi bi-person-standing-dress"></i> Perempuan
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        <strong>Tempat Lahir</strong>
                                    </div>
                                    <div class="ms-4 text-muted">
                                        {{ $patient['birth_place'] ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-calendar text-primary me-2"></i>
                                        <strong>Tanggal Lahir</strong>
                                    </div>
                                    <div class="ms-4">
                                        @if(!empty($patient['birth_date']))
                                            {{ date('d F Y', strtotime($patient['birth_date'])) }}
                                            <br><small class="text-muted">
                                                {{ floor((time() - strtotime($patient['birth_date'])) / (365.25 * 24 * 3600)) }}
                                                tahun
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-telephone text-primary me-2"></i>
                                        <strong>Nomor Telepon</strong>
                                    </div>
                                    <div class="ms-4">
                                        @if(!empty($patient['phone_number']))
                                            <a href="tel:{{ $patient['phone_number'] }}" class="text-decoration-none">
                                                {{ $patient['phone_number'] }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light text-dark">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-house-door"></i>
                            Informasi Alamat
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(!empty($patient['street_address']) || !empty($patient['city_address']) || !empty($patient['state_address']))
                            <div class="d-flex align-items-start">
                                <i class="bi bi-geo-alt-fill text-info me-3 mt-1"></i>
                                <div>
                                    @if(!empty($patient['street_address']))
                                        <div class="fw-semibold">{{ $patient['street_address'] }}</div>
                                    @endif
                                    @if(!empty($patient['city_address']) || !empty($patient['state_address']))
                                        <div class="text-muted">
                                            {{ $patient['city_address'] ?? '' }}{{ !empty($patient['city_address']) && !empty($patient['state_address']) ? ', ' : '' }}{{ $patient['state_address'] ?? '' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="text-center text-muted py-3">
                                <i class="bi bi-house-slash fs-1 d-block mb-2"></i>
                                <p class="mb-0">Alamat belum diisi</p>
                            </div>
                        @endif
                    </div>
                </div>

               
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light text-dark">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-exclamation-triangle"></i>
                            Kontak Darurat
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(!empty($patient['emergency_full_name']) || !empty($patient['emergency_phone_number']))
                            <div class="row">
                                @if(!empty($patient['emergency_full_name']))
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person-plus text-warning me-2"></i>
                                            <div>
                                                <strong>{{ $patient['emergency_full_name'] }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($patient['emergency_phone_number']))
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-telephone-plus text-warning me-2"></i>
                                            <div>
                                                <a href="tel:{{ $patient['emergency_phone_number'] }}" class="text-decoration-none">
                                                    {{ $patient['emergency_phone_number'] }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-center text-muted py-3">
                                <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                                <p class="mb-0">Kontak darurat belum diisi</p>
                            </div>
                        @endif
                    </div>
                </div>

               
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light text-dark">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-hearts"></i>
                            Informasi Keluarga
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-person text-dark me-2"></i>
                                        <strong>Nama Ayah</strong>
                                    </div>
                                    <div class="ms-4 text-muted">
                                        {{ $patient['father_name'] ?? '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-person text-dark me-2"></i>
                                        <strong>Nama Ibu</strong>
                                    </div>
                                    <div class="ms-4 text-muted">
                                        {{ $patient['mother_name'] ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-lg-4">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light text-dark">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-card-checklist"></i>
                            Data Identitas & Medis
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div class="info-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-card-text text-success me-2"></i>
                                    <strong>NIK</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['identity_number']))
                                        <code>{{ $patient['identity_number'] }}</code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-credit-card text-success me-2"></i>
                                    <strong>No. BPJS</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['bpjs_number']))
                                        <code>{{ $patient['bpjs_number'] }}</code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-droplet text-success me-2"></i>
                                    <strong>Golongan Darah</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['blood_type']))
                                        <span class="badge bg-danger fs-6">{{ $patient['blood_type'] }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light text-dark">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-people"></i>
                            Informasi Sosial
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div class="info-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-globe text-secondary me-2"></i>
                                    <strong>Suku</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['ethnic']))
                                        <span class="badge bg-light text-dark">{{ $patient['ethnic'] }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-mortarboard text-secondary me-2"></i>
                                    <strong>Pendidikan</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['education']))
                                        <span class="badge bg-light text-dark">{{ $patient['education'] }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-heart text-secondary me-2"></i>
                                    <strong>Status Pernikahan</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['married_status']))
                                        <span class="badge bg-light text-dark">{{ $patient['married_status'] }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-briefcase text-secondary me-2"></i>
                                    <strong>Pekerjaan</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['job']))
                                        <span class="badge bg-light text-dark">{{ $patient['job'] }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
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
                        <div class="space-y-3">
                            <div class="info-item mb-3">
                                <div class="d-flex align-items-start mb-2">
                                    <i class="bi bi-chat-square-text text-muted me-2 mt-1"></i>
                                    <strong>Hambatan Komunikasi</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['communication_barrier']))
                                        <div class="p-2 bg-light rounded text-muted">
                                            {{ $patient['communication_barrier'] }}
                                        </div>
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-universal-access text-muted me-2"></i>
                                    <strong>Status Disabilitas</strong>
                                </div>
                                <div class="ms-4">
                                    @if(!empty($patient['disability_status']))
                                        <span class="badge bg-warning text-dark">{{ $patient['disability_status'] }}</span>
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light text-dark">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-info-circle"></i>
                            Informasi Sistem
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="small text-muted">
                            <div class="mb-2">
                                <strong>ID Sistem:</strong> {{ $patient['id'] }}
                            </div>
                            @if(isset($patient['created_at']))
                                <div class="mb-2">
                                    <strong>Dibuat:</strong><br>
                                    {{ date('d F Y, H:i', strtotime($patient['created_at'])) }}
                                </div>
                            @endif
                            @if(isset($patient['updated_at']))
                                <div>
                                    <strong>Terakhir Diperbarui:</strong><br>
                                    {{ date('d F Y, H:i', strtotime($patient['updated_at'])) }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>


                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light text-dark">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-lightning"></i>
                            Aksi Cepat
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="/patients/{{ $patient['id'] }}/edit" class="btn btn-outline-primary">
                                <i class="bi bi-pencil-square"></i>
                                Edit Data Pasien
                            </a>
                            <button type="button" class="btn btn-outline-secondary" id="printBtn">
                                <i class="bi bi-printer"></i>
                                Cetak Detail
                            </button>
                            @if(!empty($patient['phone_number']))
                                <a href="tel:{{ $patient['phone_number'] }}" class="btn btn-outline-success">
                                    <i class="bi bi-telephone"></i>
                                    Hubungi Pasien
                                </a>
                            @endif
                            @if(!empty($patient['emergency_phone_number']))
                                <a href="tel:{{ $patient['emergency_phone_number'] }}" class="btn btn-outline-warning">
                                    <i class="bi bi-telephone-plus"></i>
                                    Hubungi Kontak Darurat
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="bi bi-trash"></i> Konfirmasi Hapus Pasien
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold text-danger">PERINGATAN!</h6>
                            <p class="mb-2">Anda akan menghapus data pasien:</p>
                            <div class="bg-light p-2 rounded">
                                <strong>{{ $patient['first_name'] ?? '' }} {{ $patient['last_name'] ?? '' }}</strong><br>
                                <small class="text-muted">{{ $patient['rm_number'] }}</small>
                            </div>
                            <p class="mt-2 mb-0 text-danger small">
                                <strong>Data yang dihapus tidak dapat dikembalikan!</strong>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                    <form method="POST" action="/patients/{{ $patient['id'] }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" id="confirmDeleteBtn">
                            <i class="bi bi-trash"></i> Ya, Hapus Pasien
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Delete confirmation
            $('#deleteBtn').click(function () {
                $('#deleteModal').modal('show');
            });

            // Delete form submission
            $('#confirmDeleteBtn').click(function (e) {
                e.preventDefault();

                const form = $(this).closest('form');

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Apakah Anda yakin ingin menghapus data pasien ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Menghapus Pasien',
                            text: 'Sedang memproses penghapusan...',
                            icon: 'info',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Submit form
                        form[0].submit();
                    }
                });
            });

            // Print functionality
            $('#printBtn').click(function () {
                window.print();
            });

            // Add print styles when printing
            if (window.matchMedia) {
                const mediaQueryList = window.matchMedia('print');
                mediaQueryList.addListener(function (mql) {
                    if (mql.matches) {
                        // Hide unnecessary elements when printing
                        $('.btn, .navbar, .modal').hide();
                    } else {
                        $('.btn, .navbar, .modal').show();
                    }
                });
            }
        });
    </script>


    <style media="print">
        .btn,
        .navbar,
        .modal-backdrop,
        .modal {
            display: none !important;
        }

        .container {
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        .card-header {
            background-color: #f8f9fa !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
        }
    </style>
@endpush