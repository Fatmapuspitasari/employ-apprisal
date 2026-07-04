@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <section class="card page-card">
        <div class="card-body p-4">
            <p class="text-primary fw-bold text-uppercase small mb-1">Sistem</p>
            <h2 class="fw-bold mb-1">Pengaturan</h2>
            <p class="text-secondary mb-4">Atur preferensi dasar aplikasi untuk sesi penggunaan saat ini.</p>

            @if (session('success'))
                <div class="alert alert-success border-0 rounded-4">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('settings.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold" for="company_name">Nama Aplikasi/Perusahaan</label>
                        <input class="form-control" id="company_name" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" required>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-bold" for="period">Periode Penilaian</label>
                        <select class="form-select" id="period" name="period" required>
                            @foreach (['Bulanan', 'Triwulan', 'Semester', 'Tahunan'] as $period)
                                <option value="{{ $period }}" @selected(old('period', $settings['period']) === $period)>{{ $period }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-bold" for="minimum_score">Skor Minimum</label>
                        <input class="form-control" id="minimum_score" type="number" name="minimum_score" min="0" max="100" value="{{ old('minimum_score', $settings['minimum_score']) }}" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </section>
@endsection
