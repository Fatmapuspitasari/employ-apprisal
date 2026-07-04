@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    <section class="card page-card">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-primary fw-bold text-uppercase small mb-1">Akses</p>
                    <h2 class="fw-bold mb-1">User Management</h2>
                    <p class="text-secondary mb-0">Daftar akun yang dapat masuk ke aplikasi.</p>
                </div>
                <a class="btn btn-primary" href="{{ route('users.create') }}"><i class="fa-solid fa-user-plus me-2"></i>Tambah User</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 rounded-4">{{ session('success') }}</div>
            @endif

            <div class="table-responsive rounded-4 border">
                <table class="table table-modern table-striped align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th></tr></thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge text-bg-light">{{ $user->role ?? 'Admin' }}</span></td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </section>
@endsection
