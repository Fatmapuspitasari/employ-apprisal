@extends('layouts.app')

@section('title', 'Tambah Penilaian')

@section('content')
    <section class="card page-card">
        <div class="card-header bg-white border-0 p-4 pb-0">
            <p class="text-primary fw-bold text-uppercase small mb-1">Penilaian</p>
            <h2 class="fw-bold mb-1">Tambah Penilaian</h2>
            <p class="text-secondary mb-0">Isi skor penilaian pegawai untuk satu periode.</p>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('appraisals.store') }}">
                @csrf
                @include('appraisals._form', ['appraisal' => null, 'submitLabel' => 'Simpan Penilaian'])
            </form>
        </div>
    </section>
@endsection
