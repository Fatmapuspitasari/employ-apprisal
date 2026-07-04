@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
    <section class="card page-card">
        <div class="card-header bg-white border-0 p-4 pb-0">
            <div>
                <p class="text-primary fw-bold text-uppercase small mb-1">Data Pegawai</p>
                <h2 class="fw-bold mb-1">Edit Pegawai</h2>
                <p class="text-secondary mb-0">Perbarui data {{ $employee->nama }}.</p>
            </div>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('employees.update', $employee) }}">
                @csrf
                @method('PUT')
                @include('employees._form', ['submitLabel' => 'Update Pegawai'])
            </form>
        </div>
    </section>
@endsection
