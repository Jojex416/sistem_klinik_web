@extends('layouts.app')
@section('title', 'Edit Pasien')
@section('content')

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Pasien</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('pasien.update', $pasien) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">No. Rekam Medis</label>
                <input type="text" class="form-control" value="{{ $pasien->no_rm }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $pasien->nama) }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="L" {{ $pasien->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ $pasien->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control"
                       value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pasien->alamat) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Telepon</label>
                <input type="text" name="telepon" class="form-control"
                       value="{{ old('telepon', $pasien->telepon) }}">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i> Update
                </button>
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection