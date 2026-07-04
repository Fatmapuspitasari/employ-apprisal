@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="card auth-card w-100" style="max-width: 540px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="auth-logo mb-3"><i class="fa-solid fa-user-plus"></i></span>
                <h1 class="h3 fw-bold mb-1">Buat Akun</h1>
                <p class="text-secondary mb-0">UI register disiapkan tanpa mengubah struktur tabel.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold" for="name">Nama</label>
                    <input class="form-control" id="name" type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold" for="email">Email</label>
                    <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="password_confirmation">Konfirmasi Password</label>
                        <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required>
                    </div>
                </div>

                <div class="mt-3 mb-4">
                    <label class="form-label fw-bold" for="role">Role</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="Admin">Admin</option>
                        <option value="HRD">HRD</option>
                        <option value="Supervisor">Supervisor</option>
                        <option value="Karyawan">Karyawan</option>
                    </select>
                </div>

                <button class="btn btn-primary w-100 py-2" type="submit"><i class="fa-solid fa-user-plus me-2"></i>Register</button>
                <p class="text-center text-secondary small mt-4 mb-0">
                    Sudah punya akun? <a class="fw-bold" href="{{ route('login') }}">Login</a>
                </p>
            </form>
        </div>
    </div>
@endsection
