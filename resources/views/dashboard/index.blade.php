@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">Dashboard</h1>
                        <p class="text-muted mb-0">
                            Selamat datang, <strong>{{ session('user_nama') }}</strong>!
                            Berikut adalah ringkasan sistem manajemen pasien.
                        </p>
                    </div>
                    <div class="text-end">
                        <p class="text-muted mb-0">{{ date('l, d F Y') }}</p>
                        <p class="text-muted mb-0" id="currentTime"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-3 p-3 stat-icon">
                                    <i class="bi bi-people fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="stat-value mb-1">{{ number_format($stats['total_patients']) }}</div>
                                <div class="stat-label">Total Pasien</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-3 p-3 stat-icon">
                                    <i class="bi bi-person-standing fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="stat-value mb-1">{{ number_format($stats['male_patients']) }}</div>
                                <div class="stat-label">Pasien Laki-laki</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-3 p-3 stat-icon">
                                    <i class="bi bi-person-standing-dress fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="stat-value mb-1">{{ number_format($stats['female_patients']) }}</div>
                                <div class="stat-label">Pasien Perempuan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-3 p-3 stat-icon">
                                    <i
                                        class="bi bi-{{ $stats['api_status'] == 'connected' ? 'wifi' : 'wifi-off' }} fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex align-items-center mb-1 stat-value">
                                    <span class="me-2 rounded-circle d-inline-block"
                                        style="width:10px;height:10px;background-color: {{ $stats['api_status'] == 'connected' ? '#4caf50' : '#dc3545' }};"></span>
                                    <span>{{ $stats['api_status'] == 'connected' ? 'Online' : 'Offline' }}</span>
                                </div>
                                <div class="stat-label">Status API</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-clock-history text-primary"></i>
                                Pasien Terbaru
                            </h5>
                            <a href="{{ route('patients.index') }}" class="btn btn-outline-primary btn-sm">
                                Lihat Semua <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(!empty($recentPatients))
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Avatar</th>
                                            <th>No. RM</th>
                                            <th>Nama Pasien</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentPatients as $patient)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $patient['avatar'] ?? asset('images/default-patient.png') }}"
                                                            alt="Avatar" class="rounded-circle" width="40" height="40">
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">{{ $patient['rm_number'] ?? 'N/A' }}</span>
                                                </td>
                                                <td>
                                                    <div>
                                                        <div class="fw-semibold">
                                                            {{ ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '') }}
                                                        </div>
                                                        @if(!empty($patient['phone_number']))
                                                            <small class="text-muted">{{ $patient['phone_number'] }}</small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    @if(isset($patient['gender']) && $patient['gender'] == 'male')
                                                        <span class="badge bg-info">Laki-laki</span>
                                                    @elseif(isset($patient['gender']) && $patient['gender'] == 'female')
                                                        <span class="badge bg-success">Perempuan</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($patient['birth_date']))
                                                        {{ date('d/m/Y', strtotime($patient['birth_date'])) }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        @if(isset($patient['id']))
                                                            <a href="{{ route('patients.show', $patient['id']) }}"
                                                                class="btn btn-outline-primary" title="Lihat Detail">
                                                                <i class="bi bi-person-lines-fill"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-outline-info btn-detail-ajax"
                                                                data-patient-id="{{ $patient['id'] }}" title="Quick View">
                                                                <i class="bi bi-eye-fill"></i>
                                                            </button>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                    <p class="mb-0">Belum ada data pasien atau API tidak tersedia</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-lightning text-warning"></i>
                            Aksi Cepat
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                            <a href="{{ route('patients.create') }}" class="btn btn-primary">
                                <i class="bi bi-person-plus"></i>
                                Tambah Pasien Baru
                            </a>
                            <a href="{{ route('patients.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i>
                                Cari Pasien
                            </a>
                            <hr class="my-2">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="bg-light rounded p-3">
                                            <i class="bi bi-calendar-event text-primary fs-4"></i>
                                            <div class="fw-semibold mt-2">{{ date('d') }}</div>
                                            <small class="text-muted">{{ date('M Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="bg-light rounded p-3">
                                            <i class="bi bi-person-badge text-success fs-4"></i>
                                            <div class="fw-semibold mt-2">
                                                {{ session('user_nama') ? explode(' ', session('user_nama'))[0] : 'User' }}
                                            </div>
                                            <small class="text-muted">Operator</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="quickViewModalLabel">
                        <i class="bi bi-person-circle"></i> Detail Pasien
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="quickViewContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data pasien...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function () { 
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID');
                $('#currentTime').text(timeString);
            }

            setInterval(updateTime, 1000);
            updateTime();

            $('.btn-detail-ajax').click(function () {
                const patientId = $(this).data('patient-id');
                $('#quickViewModal').modal('show');
                $('#quickViewContent').html(`
                                                    <div class="text-center">
                                                        <div class="spinner-border text-primary" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <p class="mt-2">Memuat data pasien...</p>
                                                    </div>
                                                `);

                $.ajax({
                    url: `/patients/${patientId}/detail-ajax`,
                    method: 'GET',
                    success: function (response) {

                        if (response.success && response.data) {
                            const patient = response.data;
                            const html = `
                                                                <div class="row">
                                                                    <div class="col-md-4 text-center">
                                                                        <img src="${patient.avatar || '/images/default-patient.png'}" 
                                                                             alt="Avatar" 
                                                                             class="rounded-circle mb-3" 
                                                                             width="120" 
                                                                             height="120">
                                                                        <h5 class="fw-bold">${patient.first_name || ''} ${patient.last_name || ''}</h5>
                                                                        <p class="text-muted">${patient.rm_number || 'N/A'}</p>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <div class="row g-3">
                                                                            <div class="col-sm-6">
                                                                                <strong>Jenis Kelamin:</strong><br>
                                                                                <span class="badge bg-${patient.gender === 'male' ? 'info' : 'success'}">${patient.gender === 'male' ? 'Laki-laki' : 'Perempuan'}</span>
                                                                            </div>
                                                                            <div class="col-sm-6">
                                                                                <strong>Tanggal Lahir:</strong><br>
                                                                                ${patient.birth_date ? new Date(patient.birth_date).toLocaleDateString('id-ID') : '-'}
                                                                            </div>
                                                                            <div class="col-sm-6">
                                                                                <strong>Telepon:</strong><br>
                                                                                ${patient.phone_number || '-'}
                                                                            </div>
                                                                            <div class="col-sm-6">
                                                                                <strong>Status Pernikahan:</strong><br>
                                                                                ${patient.married_status || '-'}
                                                                            </div>
                                                                            <div class="col-12">
                                                                                <strong>Alamat:</strong><br>
                                                                                ${patient.street_address || '-'}
                                                                                ${patient.city_address ? ', ' + patient.city_address : ''}
                                                                                ${patient.state_address ? ', ' + patient.state_address : ''}
                                                                            </div>
                                                                        </div>
                                                                        <div class="mt-3">
                                                                            <a href="/patients/${patient.id}" class="btn btn-primary">
                                                                                <i class="bi bi-eye"></i> Lihat Detail Lengkap
                                                                            </a>
                                                                            <a href="/patients/${patient.id}/edit" class="btn btn-outline-secondary">
                                                                                <i class="bi bi-pencil"></i> Edit
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            `;
                            $('#quickViewContent').html(html);
                        } else {
                            $('#quickViewContent').html(`
                                                                <div class="alert alert-danger">
                                                                    <i class="bi bi-exclamation-triangle"></i>
                                                                    ${response.message || 'Gagal memuat data pasien'}
                                                                </div>
                                                            `);
                        }
                    },
                    error: function (xhr) {

                        $('#quickViewContent').html(`
                                                            <div class="alert alert-danger">
                                                                <i class="bi bi-exclamation-triangle"></i>
                                                                Terjadi kesalahan saat memuat data pasien. Status: ${xhr.status}
                                                            </div>
                                                        `);
                    }
                });
            });
        });
    </script>
@endpush