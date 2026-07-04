@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-4">
        <i class="fa-solid fa-circle-exclamation me-2"></i>Periksa kembali data yang diisi.
    </div>
@endif

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="nip">NIP</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="fa-solid fa-id-badge text-secondary"></i></span>
            <input class="form-control" id="nip" type="text" name="nip" value="{{ old('nip', $employee->nip ?? '') }}" required autofocus>
        </div>
        @error('nip')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="nama">Nama</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="fa-regular fa-user text-secondary"></i></span>
            <input class="form-control" id="nama" type="text" name="nama" value="{{ old('nama', $employee->nama ?? '') }}" required>
        </div>
        @error('nama')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="email">Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="fa-regular fa-envelope text-secondary"></i></span>
            <input class="form-control" id="email" type="email" name="email" value="{{ old('email', $employee->email ?? '') }}">
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="jabatan">Jabatan</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="fa-solid fa-briefcase text-secondary"></i></span>
            <input class="form-control" id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan ?? '') }}" required>
        </div>
        @error('jabatan')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="departemen">Departemen</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="fa-solid fa-building text-secondary"></i></span>
            <input class="form-control" id="departemen" type="text" name="departemen" value="{{ old('departemen', $employee->departemen ?? '') }}">
        </div>
        @error('departemen')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-bold" for="status">Status</label>
        <select class="form-select" id="status" name="status" required>
            @php($selectedStatus = old('status', $employee->status ?? 'aktif'))
            <option value="aktif" @selected($selectedStatus === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($selectedStatus === 'nonaktif')>Nonaktif</option>
        </select>
        @error('status')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a class="btn btn-light border" href="{{ route('employees.index') }}"><i class="fa-solid fa-arrow-left me-2"></i>Batal</a>
    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>{{ $submitLabel }}</button>
</div>
