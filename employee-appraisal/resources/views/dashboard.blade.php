@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-primary fw-bold text-uppercase small mb-1">Dashboard HR</p>
            <h2 class="fw-bold mb-1">Ringkasan Employee Appraisal</h2>
            <p class="text-secondary mb-0">Data pegawai ditampilkan dari database Supabase yang sudah aktif.</p>
        </div>
        <a class="btn btn-primary no-print" href="{{ route('employees.create') }}">
            <i class="fa-solid fa-plus me-2"></i>Tambah Pegawai
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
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
        <div class="col-12 col-sm-6 col-xl">
            <div class="card metric-card bg-metric-green h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-white-50 fw-bold">Pegawai Aktif</div>
                        <div class="display-6 fw-bold">{{ $stats['aktif'] }}</div>
                    </div>
                    <span class="metric-icon"><i class="fa-solid fa-user-check"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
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
        <div class="col-12 col-sm-6 col-xl">
            <div class="card metric-card bg-metric-purple h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-white-50 fw-bold">Departemen</div>
                        <div class="display-6 fw-bold">{{ $stats['departemen'] }}</div>
                    </div>
                    <span class="metric-icon"><i class="fa-solid fa-building"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card metric-card bg-metric-slate h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-white-50 fw-bold">Total Penilaian</div>
                        <div class="display-6 fw-bold">{{ $stats['penilaian'] }}</div>
                    </div>
                    <span class="metric-icon"><i class="fa-solid fa-clipboard-check"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-7">
            <div class="card page-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h3 class="h5 fw-bold mb-1">Pegawai per Departemen</h3>
                            <p class="text-secondary small mb-0">Distribusi berdasarkan data pegawai.</p>
                        </div>
                        <i class="fa-solid fa-chart-column text-primary fs-4"></i>
                    </div>
                    <canvas id="departmentChart" height="140"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="card page-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h3 class="h5 fw-bold mb-1">Aktif vs Nonaktif</h3>
                            <p class="text-secondary small mb-0">Status pegawai saat ini.</p>
                        </div>
                        <i class="fa-solid fa-chart-pie text-primary fs-4"></i>
                    </div>
                    <canvas id="statusChart" height="190"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="card page-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h3 class="h5 fw-bold mb-1">Penilaian Bulanan</h3>
                            <p class="text-secondary small mb-0">Siap tersambung saat data penilaian tersedia.</p>
                        </div>
                        <span class="badge text-bg-light">Preview UI</span>
                    </div>
                    <canvas id="appraisalChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="card page-card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="h5 fw-bold mb-0">Pegawai Terbaru</h3>
                        <a class="small fw-bold" href="{{ route('employees.index') }}">Lihat semua</a>
                    </div>
                </div>
                <div class="card-body pt-2">
                    @forelse ($recentEmployees as $employee)
                        <div class="d-flex align-items-center justify-content-between gap-3 py-3 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                    {{ strtoupper(substr($employee->nama, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="fw-bold">{{ $employee->nama }}</div>
                                    <small class="text-secondary">{{ $employee->jabatan }}{{ $employee->departemen ? ' - '.$employee->departemen : '' }}</small>
                                </div>
                            </div>
                            <span class="soft-badge {{ $employee->status === 'aktif' ? 'success' : 'muted' }}">{{ $employee->status }}</span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fa-regular fa-folder-open mb-3"></i>
                            <h3 class="h5">Belum ada data</h3>
                            <p>Tambah pegawai pertama untuk mengisi dashboard.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const departmentLabels = @json($departmentSummary->pluck('nama_departemen'));
        const departmentTotals = @json($departmentSummary->pluck('total'));

        new Chart(document.getElementById('departmentChart'), {
            type: 'bar',
            data: {
                labels: departmentLabels,
                datasets: [{
                    label: 'Pegawai',
                    data: departmentTotals,
                    backgroundColor: '#2563eb',
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Aktif', 'Nonaktif'],
                datasets: [{
                    data: [{{ $stats['aktif'] }}, {{ $stats['nonaktif'] }}],
                    backgroundColor: ['#059669', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: { legend: { position: 'bottom' } }
            }
        });

        new Chart(document.getElementById('appraisalChart'), {
            type: 'line',
                data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Penilaian',
                    data: @json($monthlyAppraisalTotals),
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124, 58, 237, 0.12)',
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>
@endpush
