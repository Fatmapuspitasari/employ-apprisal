@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
    <section class="card page-card">
        <div class="card-header bg-white border-0 p-4 pb-0">
            <p class="text-primary fw-bold text-uppercase small mb-1">Penilaian</p>
            <h2 class="fw-bold mb-1">Edit Penilaian</h2>
            <p class="text-secondary mb-0">Perbarui skor {{ $appraisal->employee->nama }}.</p>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('appraisals.update', $appraisal) }}">
                @csrf
                @method('PUT')
                @include('appraisals._form', ['submitLabel' => 'Update Penilaian'])
            </form>
        </div>
    </section>
@endsection
