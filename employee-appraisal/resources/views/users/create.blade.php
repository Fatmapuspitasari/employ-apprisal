@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <section class="card page-card">
        <div class="card-body p-4">
            <p class="text-primary fw-bold text-uppercase small mb-1">Akses</p>
            <h2 class="fw-bold mb-1">Tambah User</h2>
            <p class="text-secondary mb-4">Buat akun baru untuk mengakses aplikasi.</p>

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-4">Periksa kembali data user.</div>
            @endif

            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="name">Nama</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold" for="role">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            @foreach (['Admin', 'HRD', 'Supervisor', 'Karyawan'] as $role)
                                <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" required>
                        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold" for="password_confirmation">Konfirmasi Password</label>
                        <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a class="btn btn-light border" href="{{ route('users.index') }}">Batal</a>
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-user-plus me-2"></i>Simpan User</button>
                </div>
            </form>
        </div>
    </section>
@endsection
