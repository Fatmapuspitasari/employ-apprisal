@extends('layouts.app')

@section('title', 'Penilaian')

@section('content')
    <section class="card page-card">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-primary fw-bold text-uppercase small mb-1">Performance</p>
                    <h2 class="fw-bold mb-1">Penilaian Pegawai</h2>
                    <p class="text-secondary mb-0">Kelola skor appraisal per pegawai dan periode.</p>
                </div>
                <a class="btn btn-primary" href="{{ route('appraisals.create') }}"><i class="fa-solid fa-plus me-2"></i>Tambah Penilaian</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 rounded-4"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</div>
            @endif

            @if ($appraisals->count())
                <div class="table-responsive rounded-4 border">
                    <table class="table table-modern table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Pegawai</th>
                                <th>Periode</th>
                                <th>Skor</th>
                                <th>Predikat</th>
                                <th>Catatan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appraisals as $appraisal)
                                <tr>
                                    <td><strong>{{ $appraisal->employee->nama }}</strong><br><small class="text-secondary">{{ $appraisal->employee->nip }}</small></td>
                                    <td>{{ $appraisal->periode->format('d M Y') }}</td>
                                    <td><span class="badge text-bg-primary">{{ $appraisal->skor }}</span></td>
                                    <td>{{ $appraisal->predikat }}</td>
                                    <td>{{ $appraisal->catatan ?: '-' }}</td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a class="btn btn-outline-primary" href="{{ route('appraisals.edit', $appraisal) }}"><i class="fa-solid fa-pen"></i></a>
                                            <form class="d-inline js-delete-form" method="POST" action="{{ route('appraisals.destroy', $appraisal) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $appraisals->links() }}</div>
            @else
                <div class="empty-state">
                    <i class="fa-regular fa-clipboard mb-3"></i>
                    <h3 class="h5">Belum ada penilaian</h3>
                    <p>Tambahkan penilaian pertama untuk mulai membuat laporan appraisal.</p>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus penilaian?',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then((result) => result.isConfirmed && form.submit());
            });
        });
    </script>
@endpush
