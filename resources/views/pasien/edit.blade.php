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
                <label class="form-label">No. Rekam Medis</label>
                <input type="text" class="form-control" value="{{ $pasien->no_rm }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $pasien->nama) }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="L" {{ $pasien->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $pasien->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                           value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control"
                           value="{{ old('telepon', $pasien->telepon) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Penyakit</label>
                    <select name="jenis_penyakit" class="form-select">
                        <option value="">-- Pilih Penyakit --</option>
                        <option value="Demam"      {{ $pasien->jenis_penyakit == 'Demam'      ? 'selected' : '' }}>Demam</option>
                        <option value="Hipertensi" {{ $pasien->jenis_penyakit == 'Hipertensi' ? 'selected' : '' }}>Hipertensi</option>
                        <option value="Diabetes"   {{ $pasien->jenis_penyakit == 'Diabetes'   ? 'selected' : '' }}>Diabetes</option>
                        <option value="ISPA"       {{ $pasien->jenis_penyakit == 'ISPA'       ? 'selected' : '' }}>ISPA</option>
                        <option value="Diare"      {{ $pasien->jenis_penyakit == 'Diare'      ? 'selected' : '' }}>Diare</option>
                        <option value="Maag"       {{ $pasien->jenis_penyakit == 'Maag'       ? 'selected' : '' }}>Maag</option>
                        <option value="Asma"       {{ $pasien->jenis_penyakit == 'Asma'       ? 'selected' : '' }}>Asma</option>
                        <option value="Typhoid"    {{ $pasien->jenis_penyakit == 'Typhoid'    ? 'selected' : '' }}>Typhoid</option>
                        <option value="DBD"        {{ $pasien->jenis_penyakit == 'DBD'        ? 'selected' : '' }}>DBD</option>
                        <option value="Lainnya"    {{ $pasien->jenis_penyakit == 'Lainnya'    ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pasien->alamat) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label">Keluhan Pasien</label>
                <textarea name="keluhan" class="form-control" rows="3">{{ old('keluhan', $pasien->keluhan) }}</textarea>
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