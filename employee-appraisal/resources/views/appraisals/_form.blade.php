@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-4">
        <i class="fa-solid fa-circle-exclamation me-2"></i>Periksa kembali data penilaian.
    </div>
@endif

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="employee_id">Pegawai</label>
        <select class="form-select" id="employee_id" name="employee_id" required>
            <option value="">Pilih pegawai</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((int) old('employee_id', $appraisal->employee_id ?? $selectedEmployee ?? 0) === $employee->id)>
                    {{ $employee->nama }} - {{ $employee->nip }}
                </option>
            @endforeach
        </select>
        @error('employee_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="periode">Periode</label>
        <input class="form-control" id="periode" type="date" name="periode" value="{{ old('periode', isset($appraisal) ? $appraisal->periode->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
        @error('periode')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="skor">Skor</label>
        <input class="form-control" id="skor" type="number" name="skor" min="0" max="100" value="{{ old('skor', $appraisal->skor ?? '') }}" required>
        @error('skor')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-bold" for="catatan">Catatan</label>
        <textarea class="form-control" id="catatan" name="catatan" rows="4">{{ old('catatan', $appraisal->catatan ?? '') }}</textarea>
        @error('catatan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a class="btn btn-light border" href="{{ route('appraisals.index') }}"><i class="fa-solid fa-arrow-left me-2"></i>Batal</a>
    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>{{ $submitLabel }}</button>
</div>
