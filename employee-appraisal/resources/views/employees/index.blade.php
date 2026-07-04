@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
    <section class="card page-card">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-primary fw-bold text-uppercase small mb-1">Master Data</p>
                    <h2 class="fw-bold mb-1">Data Pegawai</h2>
                    <p class="text-secondary mb-0">Kelola data pegawai yang tersimpan di database Supabase.</p>
                </div>
                <div class="btn-toolbar gap-2 no-print" role="toolbar" aria-label="Aksi data pegawai">
                    <a class="btn btn-primary" href="{{ route('employees.create') }}"><i class="fa-solid fa-plus me-2"></i>Tambah Pegawai</a>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importModal" type="button"><i class="fa-solid fa-file-import me-2"></i>Import CSV</button>
                    <a class="btn btn-outline-success" href="{{ route('employees.export') }}"><i class="fa-solid fa-file-excel me-2"></i>Export CSV</a>
                    <button class="btn btn-outline-danger" onclick="window.print()" type="button"><i class="fa-solid fa-file-pdf me-2"></i>Export PDF</button>
                    <button class="btn btn-outline-secondary" onclick="window.print()" type="button"><i class="fa-solid fa-print me-2"></i>Print</button>
                    <button class="btn btn-outline-dark" onclick="window.location.reload()" type="button"><i class="fa-solid fa-rotate-right me-2"></i>Refresh</button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 rounded-4 shadow-sm">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="card metric-card bg-metric-blue h-100">
                        <div class="card-body d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-white-50 fw-bold">Total Pegawai</div>
                                <div class="display-6 fw-bold">{{ $stats['total'] }}</div>
                            </div>
                            <span class="metric-icon"><i class="fa-solid fa-users"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card metric-card bg-metric-green h-100">
                        <div class="card-body d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-white-50 fw-bold">Aktif</div>
                                <div class="display-6 fw-bold">{{ $stats['aktif'] }}</div>
                            </div>
                            <span class="metric-icon"><i class="fa-solid fa-user-check"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card metric-card bg-metric-amber h-100">
                        <div class="card-body d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-white-50 fw-bold">Nonaktif</div>
                                <div class="display-6 fw-bold">{{ $stats['nonaktif'] }}</div>
                            </div>
                            <span class="metric-icon"><i class="fa-solid fa-user-clock"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <form class="row g-3 align-items-end mb-4 no-print" method="GET" action="{{ route('employees.index') }}">
                <div class="col-12 col-lg-3">
                    <label class="form-label fw-bold" for="search">Search</label>
                    <input class="form-control" id="search" type="search" name="search" value="{{ $search }}" placeholder="NIP, nama, email">
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label fw-bold" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status</option>
                        <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label fw-bold" for="departmentFilter">Departemen</label>
                    <select class="form-select" id="departmentFilter" name="department">
                        <option value="">Semua</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department }}" @selected(request('department') === $department)>{{ $department }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label fw-bold" for="positionFilter">Jabatan</label>
                    <select class="form-select" id="positionFilter" name="position">
                        <option value="">Semua</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position }}" @selected(request('position') === $position)>{{ $position }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label fw-bold" for="dateFilter">Filter Tanggal</label>
                    <input class="form-control" id="dateFilter" type="date" name="created_at" value="{{ $createdAt }}">
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter me-2"></i>Terapkan</button>
                    <a class="btn btn-light border" href="{{ route('employees.index') }}"><i class="fa-solid fa-rotate-left me-2"></i>Reset</a>
                </div>
            </form>

            @if ($employees->count())
                <div class="table-responsive rounded-4 border">
                    <table class="table table-modern table-striped table-hover align-middle mb-0" id="employeeTable">
                        <thead>
                            <tr>
                                <th role="button" data-sort="0">NIP <i class="fa-solid fa-sort ms-1"></i></th>
                                <th role="button" data-sort="1">Nama <i class="fa-solid fa-sort ms-1"></i></th>
                                <th>Email</th>
                                <th role="button" data-sort="3">Jabatan <i class="fa-solid fa-sort ms-1"></i></th>
                                <th role="button" data-sort="4">Departemen <i class="fa-solid fa-sort ms-1"></i></th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $employee)
                                <tr>
                                    <td>{{ $employee->nip }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                                {{ strtoupper(substr($employee->nama, 0, 1)) }}
                                            </span>
                                            <strong>{{ $employee->nama }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $employee->email ?: '-' }}</td>
                                    <td>{{ $employee->jabatan }}</td>
                                    <td>{{ $employee->departemen ?: '-' }}</td>
                                    <td>
                                        <span class="soft-badge {{ $employee->status === 'aktif' ? 'success' : 'muted' }}">
                                            {{ $employee->status }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Aksi pegawai">
                                            <button class="btn btn-outline-secondary js-detail" type="button"
                                                data-nama="{{ $employee->nama }}"
                                                data-nip="{{ $employee->nip }}"
                                                data-email="{{ $employee->email ?: '-' }}"
                                                data-jabatan="{{ $employee->jabatan }}"
                                                data-departemen="{{ $employee->departemen ?: '-' }}"
                                                data-status="{{ $employee->status }}">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                            <a class="btn btn-outline-primary" href="{{ route('employees.edit', $employee) }}" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a class="btn btn-outline-success" href="{{ route('appraisals.create', ['employee_id' => $employee->id]) }}" title="Penilaian"><i class="fa-solid fa-star"></i></a>
                                            <a class="btn btn-outline-info" href="{{ route('appraisals.index') }}" title="Riwayat"><i class="fa-solid fa-clock-rotate-left"></i></a>
                                            <form class="d-inline js-delete-form" action="{{ route('employees.destroy', $employee) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger" type="submit" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($employees->hasPages())
                    <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 mt-4 no-print">
                        @if ($employees->onFirstPage())
                            <span class="btn btn-light border disabled">Sebelumnya</span>
                        @else
                            <a class="btn btn-light border" href="{{ $employees->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        <span class="text-secondary small fw-semibold">
                            Halaman {{ $employees->currentPage() }} dari {{ $employees->lastPage() }}
                        </span>

                        @if ($employees->hasMorePages())
                            <a class="btn btn-light border" href="{{ $employees->nextPageUrl() }}">Berikutnya</a>
                        @else
                            <span class="btn btn-light border disabled">Berikutnya</span>
                        @endif
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fa-regular fa-folder-open mb-3"></i>
                    @if ($search || $status)
                        <h3 class="h5">Data tidak ditemukan</h3>
                        <p>Coba ubah kata kunci atau filter status.</p>
                    @else
                        <h3 class="h5">Belum ada data pegawai</h3>
                        <p>Tambahkan pegawai pertama untuk mulai memakai aplikasi.</p>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ route('employees.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h3 class="modal-title h5" id="importModalLabel">Import Data Pegawai</h3>
                    <button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary small">Gunakan CSV dengan kolom: nip, nama, email, jabatan, departemen, status.</p>
                    <input class="form-control" type="file" name="file" accept=".csv,text/csv" required>
                    @error('file')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light border" data-bs-dismiss="modal" type="button">Batal</button>
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-file-import me-2"></i>Import</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus data pegawai?',
                    text: 'Data yang dihapus tidak bisa dikembalikan.',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('.js-detail').forEach((button) => {
            button.addEventListener('click', () => {
                Swal.fire({
                    title: button.dataset.nama,
                    html: `
                        <div class="text-start">
                            <p><strong>NIP:</strong> ${button.dataset.nip}</p>
                            <p><strong>Email:</strong> ${button.dataset.email}</p>
                            <p><strong>Jabatan:</strong> ${button.dataset.jabatan}</p>
                            <p><strong>Departemen:</strong> ${button.dataset.departemen}</p>
                            <p><strong>Status:</strong> ${button.dataset.status}</p>
                        </div>
                    `,
                    confirmButtonColor: '#1d4ed8'
                });
            });
        });

        document.querySelectorAll('[data-sort]').forEach((header) => {
            header.addEventListener('click', () => {
                const table = document.getElementById('employeeTable');
                const tbody = table.querySelector('tbody');
                const column = Number(header.dataset.sort);
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const direction = header.dataset.direction === 'asc' ? 'desc' : 'asc';

                rows.sort((a, b) => {
                    const first = a.children[column].innerText.trim().toLowerCase();
                    const second = b.children[column].innerText.trim().toLowerCase();
                    return direction === 'asc' ? first.localeCompare(second) : second.localeCompare(first);
                });

                header.dataset.direction = direction;
                rows.forEach((row) => tbody.appendChild(row));
            });
        });

        @if ($errors->has('file'))
            new bootstrap.Modal(document.getElementById('importModal')).show();
        @endif
    </script>
@endpush
