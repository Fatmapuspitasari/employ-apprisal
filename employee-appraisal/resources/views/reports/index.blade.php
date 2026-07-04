@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-primary fw-bold text-uppercase small mb-1">Analitik</p>
            <h2 class="fw-bold mb-1">Laporan Appraisal</h2>
            <p class="text-secondary mb-0">Ringkasan kinerja berdasarkan data penilaian.</p>
        </div>
        <button class="btn btn-outline-secondary no-print" onclick="window.print()" type="button"><i class="fa-solid fa-print me-2"></i>Print</button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-3"><div class="card metric-card bg-metric-blue h-100"><div class="card-body"><div class="text-white-50 fw-bold">Pegawai</div><div class="display-6 fw-bold">{{ $stats['employees'] }}</div></div></div></div>
        <div class="col-12 col-md-3"><div class="card metric-card bg-metric-green h-100"><div class="card-body"><div class="text-white-50 fw-bold">Penilaian</div><div class="display-6 fw-bold">{{ $stats['appraisals'] }}</div></div></div></div>
        <div class="col-12 col-md-3"><div class="card metric-card bg-metric-amber h-100"><div class="card-body"><div class="text-white-50 fw-bold">Rata-rata</div><div class="display-6 fw-bold">{{ $stats['average_score'] }}</div></div></div></div>
        <div class="col-12 col-md-3"><div class="card metric-card bg-metric-purple h-100"><div class="card-body"><div class="text-white-50 fw-bold">Skor Tertinggi</div><div class="display-6 fw-bold">{{ $stats['best_score'] }}</div></div></div></div>
    </div>

    <section class="card page-card">
        <div class="card-body p-4">
            <h3 class="h5 fw-bold mb-3">Top Penilaian</h3>
            @if ($topEmployees->count())
                <div class="table-responsive rounded-4 border">
                    <table class="table table-modern table-striped align-middle mb-0">
                        <thead><tr><th>Pegawai</th><th>Periode</th><th>Skor</th><th>Predikat</th><th>Catatan</th></tr></thead>
                        <tbody>
                            @foreach ($topEmployees as $appraisal)
                                <tr>
                                    <td><strong>{{ $appraisal->employee->nama }}</strong><br><small class="text-secondary">{{ $appraisal->employee->departemen ?: '-' }}</small></td>
                                    <td>{{ $appraisal->periode->format('d M Y') }}</td>
                                    <td><span class="badge text-bg-primary">{{ $appraisal->skor }}</span></td>
                                    <td>{{ $appraisal->predikat }}</td>
                                    <td>{{ $appraisal->catatan ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-regular fa-chart-bar mb-3"></i>
                    <h3 class="h5">Belum ada laporan</h3>
                    <p>Tambahkan data penilaian untuk mengisi laporan.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
