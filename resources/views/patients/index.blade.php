@extends('layouts.app')

@section('title', 'Manajemen Pasien')

@section('content')
    <div class="container-fluid">

        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">
                            <i class="bi bi-people text-primary"></i>
                            Manajemen Pasien
                        </h1>
                        <p class="text-muted mb-0">Kelola data pasien dengan fitur pencarian dan filter</p>
                    </div>
                    <div>
                        <a href="{{ route('patients.create') }}" class="btn btn-primary">
                            <i class="bi bi-person-plus"></i>
                            Tambah Pasien
                        </a>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form action="{{ route('patients.index') }}" method="GET" id="searchFilterForm">
                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label for="search" class="form-label fw-semibold">
                                        <i class="bi bi-search"></i> Pencarian
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="search" name="search"
                                            value="{{ request('search') }}"
                                            placeholder="Cari berdasarkan No. RM atau nama...">
                                        <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <label for="filter" class="form-label fw-semibold">
                                        <i class="bi bi-funnel"></i> Filter
                                    </label>
                                    <select class="form-select" id="filter" name="filter">
                                        <option value="">Pilih Filter</option>
                                        @foreach($filterOptions as $key => $label)
                                            <option value="{{ $key }}" {{ request('filter') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-md-3">
                                    <label for="filter_value" class="form-label fw-semibold">
                                        <i class="bi bi-sliders"></i> Nilai Filter
                                    </label>
                                    <select class="form-select" id="filter_value" name="filter_value" disabled>
                                        <option value="">Pilih Nilai</option>
                                    </select>
                                </div>


                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-arrow-clockwise"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">
                                Daftar Pasien
                                @if($pagination['total'] > 0)
                                    <span class="badge bg-primary ms-2">{{ number_format($pagination['total']) }} pasien</span>
                                @endif
                            </h5>


                            <div class="d-flex align-items-center">
                                <label class="me-2 text-muted">Tampilkan:</label>
                                <select class="form-select form-select-sm" id="perPageSelect" style="width: auto;">
                                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if(!empty($patients))
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="px-4">Avatar</th>
                                            <th>No. RM</th>
                                            <th>Nama Pasien</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Telepon</th>
                                            <th>Status</th>
                                            <th class="text-center" width="150">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patients as $patient)
                                            <tr>
                                                <td class="px-4">
                                                    <img src="{{ $patient['avatar'] ?? asset('images/default-patient.png') }}"
                                                        alt="Avatar" class="rounded-circle" width="45" height="45">
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">{{ $patient['rm_number'] ?? 'N/A' }}</span>
                                                </td>
                                                <td>
                                                    <div>
                                                        <div class="fw-semibold">{{ $patient['first_name'] ?? '' }}
                                                            {{ $patient['last_name'] ?? '' }}
                                                        </div>
                                                        @if(!empty($patient['identity_number']))
                                                            <small class="text-muted">NIK: {{ $patient['identity_number'] }}</small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($patient['gender'] == 'male')
                                                        <span class="badge bg-info">
                                                            <i class="bi bi-person-standing"></i> Laki-laki
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-person-standing-dress"></i> Perempuan
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($patient['birth_date']))
                                                        {{ date('d/m/Y', strtotime($patient['birth_date'])) }}
                                                        <br><small class="text-muted">
                                                            {{ floor((time() - strtotime($patient['birth_date'])) / (365.25 * 24 * 3600)) }}
                                                            tahun
                                                        </small>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $patient['phone_number'] ?? '-' }}
                                                </td>
                                                <td>
                                                    @if(!empty($patient['married_status']))
                                                        <span class="badge bg-light text-dark">{{ $patient['married_status'] }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">

                                                        @if(isset($patient['id']))
                                                            <button type="button" class="btn btn-outline-info btn-detail-ajax"
                                                                data-patient-id="{{ $patient['id'] }}" title="Quick View">
                                                                <i class="bi bi-eye-fill"></i>
                                                            </button>
                                                        @endif


                                                        @if(isset($patient['id']))
                                                            <a href="/patients/{{ $patient['id'] }}" class="btn btn-outline-primary"
                                                                title="Lihat Detail">
                                                                <i class="bi bi-person-lines-fill"></i>
                                                            </a>


                                                            <a href="/patients/{{ $patient['id'] }}/edit"
                                                                class="btn btn-outline-warning" title="Edit">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif


                                                        @if(isset($patient['id']))
                                                            <button type="button" class="btn btn-outline-danger btn-delete"
                                                                data-patient-id="{{ $patient['id'] }}"
                                                                data-patient-name="{{ ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '') }}"
                                                                title="Hapus">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>


                            @if($pagination['last_page'] > 1)
                                <div class="card-footer bg-white border-top">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Menampilkan
                                            {{ (($pagination['current_page'] - 1) * $pagination['per_page']) + 1 }}
                                            sampai
                                            {{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }}
                                            dari {{ number_format($pagination['total']) }} pasien
                                        </div>

                                        <nav aria-label="Pagination Navigation">
                                            <ul class="pagination pagination-sm mb-0">
                                                @if($pagination['current_page'] > 1)
                                                    <li class="page-item">
                                                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => 1]) }}">
                                                            <i class="bi bi-chevron-double-left"></i>
                                                        </a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link"
                                                            href="{{ request()->fullUrlWithQuery(['page' => $pagination['current_page'] - 1]) }}">
                                                            <i class="bi bi-chevron-left"></i>
                                                        </a>
                                                    </li>
                                                @endif

                                                @for($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['last_page'], $pagination['current_page'] + 2); $i++)
                                                    <li class="page-item {{ $i == $pagination['current_page'] ? 'active' : '' }}">
                                                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">
                                                            {{ $i }}
                                                        </a>
                                                    </li>
                                                @endfor

                                                @if($pagination['current_page'] < $pagination['last_page'])
                                                    <li class="page-item">
                                                        <a class="page-link"
                                                            href="{{ request()->fullUrlWithQuery(['page' => $pagination['current_page'] + 1]) }}">
                                                            <i class="bi bi-chevron-right"></i>
                                                        </a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link"
                                                            href="{{ request()->fullUrlWithQuery(['page' => $pagination['last_page']]) }}">
                                                            <i class="bi bi-chevron-double-right"></i>
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            @endif

                        @else

                            <div class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox display-4 d-block mb-3 text-muted"></i>
                                    <h5>Tidak ada data pasien</h5>
                                    @if(request('search') || request('filter'))
                                        <p class="mb-3">Tidak ditemukan hasil untuk kriteria pencarian Anda</p>
                                        <a href="{{ route('patients.index') }}" class="btn btn-outline-primary">
                                            <i class="bi bi-arrow-clockwise"></i> Reset Pencarian
                                        </a>
                                    @else
                                        <p class="mb-3">Belum ada pasien yang terdaftar dalam sistem</p>
                                        <a href="{{ route('patients.create') }}" class="btn btn-primary">
                                            <i class="bi bi-person-plus"></i> Tambah Pasien Pertama
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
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

                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="bi bi-trash"></i> Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold">Apakah Anda yakin?</h6>
                            <p class="mb-0">Data pasien <strong id="patientNameToDelete"></strong> akan dihapus permanen dan
                                tidak dapat dikembalikan.</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Ya, Hapus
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
            // Filter options mapping
            const filterOptions = {
                'gender': {
                    'male': 'Laki-laki',
                    'female': 'Perempuan'
                },
                'ethnic': [
                    'Jawa', 'Sunda', 'Batak', 'Minang', 'Bugis', 'Papua', 'Lainnya'
                ],
                'education': [
                    'SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3', 'Pendidikan Profesi'
                ],
                'married_status': [
                    'Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'
                ],
                'job': [
                    'Pelajar', 'Mahasiswa', 'Pegawai Negeri', 'Pegawai Swasta', 'Wiraswasta',
                    'Petani', 'Nelayan', 'Buruh', 'Ibu Rumah Tangga', 'Tidak Bekerja', 'Pensiunan', 'Lainnya'
                ],
                'blood_type': ['A', 'B', 'O', 'AB']
            };

            // Handle filter change
            $('#filter').change(function () {
                const selectedFilter = $(this).val();
                const filterValueSelect = $('#filter_value');


                filterValueSelect.html('<option value="">Pilih Nilai</option>');

                if (selectedFilter && filterOptions[selectedFilter]) {
                    filterValueSelect.prop('disabled', false);

                    const options = filterOptions[selectedFilter];

                    if (Array.isArray(options)) {
                       
                        options.forEach(option => {
                            const selected = '{{ request("filter_value") }}' === option ? 'selected' : '';
                            filterValueSelect.append(`<option value="${option}" ${selected}>${option}</option>`);
                        });
                    } else {
                       
                        Object.entries(options).forEach(([key, value]) => {
                            const selected = '{{ request("filter_value") }}' === key ? 'selected' : '';
                            filterValueSelect.append(`<option value="${key}" ${selected}>${value}</option>`);
                        });
                    }
                } else {
                    filterValueSelect.prop('disabled', true);
                }
            });

           
            if ($('#filter').val()) {
                $('#filter').trigger('change');
            }

           
            $('#clearSearch').click(function () {
                $('#search').val('');
            });

           
            $('#perPageSelect').change(function () {
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('per_page', $(this).val());
                currentUrl.searchParams.delete('page'); 
                window.location.href = currentUrl.toString();
            });

           
            let searchTimeout;
            $('#search').on('input', function () {
                clearTimeout(searchTimeout);
                const searchTerm = $(this).val();

                if (searchTerm.length >= 3 || searchTerm.length === 0) {
                    searchTimeout = setTimeout(function () {
                       
                        $('#searchFilterForm').submit();
                    }, 500);
                }
            });

           
            $('.btn-detail-ajax').click(function () {
                const patientId = $(this).data('patient-id');

                $('#quickViewModal').modal('show');
                $('#quickViewContent').html(`
                                        <div class="text-center py-4">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p class="mt-2 text-muted">Memuat data pasien...</p>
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
                                                            <p class="text-muted mb-3">
                                                                <span class="badge bg-primary">${patient.rm_number || 'N/A'}</span>
                                                            </p>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="row g-3">
                                                                <div class="col-sm-6">
                                                                    <strong><i class="bi bi-person"></i> Jenis Kelamin:</strong><br>
                                                                    <span class="badge bg-${patient.gender === 'male' ? 'info' : 'success'}">${patient.gender === 'male' ? 'Laki-laki' : 'Perempuan'}</span>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <strong><i class="bi bi-calendar"></i> Tanggal Lahir:</strong><br>
                                                                    ${patient.birth_date ? new Date(patient.birth_date).toLocaleDateString('id-ID') : '-'}
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <strong><i class="bi bi-telephone"></i> Telepon:</strong><br>
                                                                    ${patient.phone_number || '-'}
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <strong><i class="bi bi-heart"></i> Status Pernikahan:</strong><br>
                                                                    ${patient.married_status || '-'}
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <strong><i class="bi bi-briefcase"></i> Pekerjaan:</strong><br>
                                                                    ${patient.job || '-'}
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <strong><i class="bi bi-droplet"></i> Golongan Darah:</strong><br>
                                                                    ${patient.blood_type ? '<span class="badge bg-danger">' + patient.blood_type + '</span>' : '-'}
                                                                </div>
                                                                <div class="col-12">
                                                                    <strong><i class="bi bi-geo-alt"></i> Alamat:</strong><br>
                                                                    <div class="text-muted">
                                                                        ${patient.street_address || '-'}
                                                                        ${patient.city_address ? ', ' + patient.city_address : ''}
                                                                        ${patient.state_address ? ', ' + patient.state_address : ''}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="mt-4">
                                                                <a href="/patients/${patient.id}" class="btn btn-primary">
                                                                    <i class="bi bi-eye"></i> Lihat Detail Lengkap
                                                                </a>
                                                                <a href="/patients/${patient.id}/edit" class="btn btn-outline-warning">
                                                                    <i class="bi bi-pencil"></i> Edit Data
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

           
            $('.btn-delete').click(function () {
                const patientId = $(this).data('patient-id');
                const patientName = $(this).data('patient-name');

                $('#patientNameToDelete').text(patientName);
                $('#deleteForm').attr('action', `/patients/${patientId}`);
                $('#deleteModal').modal('show');
            });

           
            $('#deleteForm').on('submit', function (e) {
                e.preventDefault();

                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');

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
                       
                        submitBtn.prop('disabled', true);
                        submitBtn.html('<i class="spinner-border spinner-border-sm me-2"></i>Menghapus...');

                                
                        form[0].submit();
                    }
                });
            });
        });
    </script>
@endpush