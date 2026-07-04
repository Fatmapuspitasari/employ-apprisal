@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <section class="card page-card">
        <div class="card-body p-4">
            <p class="text-primary fw-bold text-uppercase small mb-1">Akun</p>
            <h2 class="fw-bold mb-1">Profile</h2>
            <p class="text-secondary mb-4">Perbarui informasi akun dan password.</p>

            @if (session('success'))
                <div class="alert alert-success border-0 rounded-4">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="name">Nama</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="role">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            @foreach (['Admin', 'HRD', 'Supervisor', 'Karyawan'] as $role)
                                <option value="{{ $role }}" @selected(old('role', auth()->user()->role ?? 'Admin') === $role)>{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="password">Password Baru</label>
                        <input class="form-control" id="password" type="password" name="password">
                        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="password_confirmation">Konfirmasi Password</label>
                        <input class="form-control" id="password_confirmation" type="password" name="password_confirmation">
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>Simpan Profile</button>
                </div>
            </form>
        </div>
    </section>
@endsection
