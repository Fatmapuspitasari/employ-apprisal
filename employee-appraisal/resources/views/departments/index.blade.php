@extends('layouts.app')

@section('title', 'Departemen')

@section('content')
    <section class="card page-card">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-primary fw-bold text-uppercase small mb-1">Organisasi</p>
                    <h2 class="fw-bold mb-1">Departemen</h2>
                    <p class="text-secondary mb-0">Ringkasan departemen dihitung dari data pegawai.</p>
                </div>
                <a class="btn btn-primary" href="{{ route('employees.create') }}"><i class="fa-solid fa-plus me-2"></i>Tambah Pegawai</a>
            </div>

            @if ($departments->count())
                <div class="table-responsive rounded-4 border">
                    <table class="table table-modern table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Departemen</th>
                                <th>Total Pegawai</th>
                                <th>Aktif</th>
                                <th>Nonaktif</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($departments as $department)
                                <tr>
                                    <td><strong>{{ $department->nama_departemen }}</strong></td>
                                    <td>{{ $department->total }}</td>
                                    <td><span class="soft-badge success">{{ $department->aktif }}</span></td>
                                    <td><span class="soft-badge muted">{{ $department->nonaktif }}</span></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('employees.index', ['department' => $department->nama_departemen]) }}">
                                            <i class="fa-solid fa-users me-1"></i>Lihat Pegawai
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-regular fa-building mb-3"></i>
                    <h3 class="h5">Belum ada departemen</h3>
                    <p>Isi kolom departemen pada data pegawai untuk melihat ringkasan.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
