@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="card auth-card w-100" style="max-width: 460px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="auth-logo mb-3"><i class="fa-solid fa-chart-line"></i></span>
                <h1 class="h3 fw-bold mb-1">Employee Appraisal</h1>
                <p class="text-secondary mb-0">Masuk untuk mengelola penilaian pegawai.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4">
                    Email atau password belum sesuai.
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold" for="email">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-regular fa-envelope text-secondary"></i></span>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold" for="password">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-lock text-secondary"></i></span>
                        <input class="form-control" id="password" type="password" name="password" required>
                        <button class="btn btn-outline-secondary" id="togglePassword" type="button"><i class="fa-regular fa-eye"></i></button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" id="remember" type="checkbox" name="remember">
                        <label class="form-check-label" for="remember">Remember Me</label>
                    </div>
                    <a class="small fw-bold" href="#">Forgot Password?</a>
                </div>

                <button class="btn btn-primary w-100 py-2" id="loginButton" type="submit">
                    <span class="button-text"><i class="fa-solid fa-right-to-bracket me-2"></i>Login</span>
                    <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                </button>

                <p class="text-center text-secondary small mt-4 mb-0">
                    Belum punya akun? <a class="fw-bold" href="{{ route('register') }}">Register</a>
                </p>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('togglePassword').addEventListener('click', () => {
            const password = document.getElementById('password');
            password.type = password.type === 'password' ? 'text' : 'password';
        });

        document.getElementById('loginForm').addEventListener('submit', () => {
            document.querySelector('#loginButton .button-text').classList.add('d-none');
            document.querySelector('#loginButton .spinner-border').classList.remove('d-none');
        });

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Login gagal',
                text: 'Periksa kembali email dan password.',
                confirmButtonColor: '#1d4ed8'
            });
        @endif
    </script>
@endpush
