@extends('layouts.app')
@section('title', 'Tambah Pasien')
@section('content')

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2"></i>Tambah Pasien</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('pasien.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">No. Rekam Medis</label>
                <input type="text" name="no_rm"
                       class="form-control @error('no_rm') is-invalid @enderror"
                       value="{{ old('no_rm') }}" placeholder="Contoh: RM-001">
                @error('no_rm')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                           value="{{ old('tanggal_lahir') }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control"
                           value="{{ old('telepon') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Penyakit</label>
                    <select name="jenis_penyakit" class="form-select">
                        <option value="">-- Pilih Penyakit --</option>
                        <option value="Demam">Demam</option>
                        <option value="Hipertensi">Hipertensi</option>
                        <option value="Diabetes">Diabetes</option>
                        <option value="ISPA">ISPA</option>
                        <option value="Diare">Diare</option>
                        <option value="Maag">Maag</option>
                        <option value="Asma">Asma</option>
                        <option value="Typhoid">Typhoid</option>
                        <option value="DBD">DBD</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label">Keluhan Pasien</label>
                <textarea name="keluhan" class="form-control" rows="3"
                          placeholder="Tuliskan keluhan yang dirasakan pasien...">{{ old('keluhan') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection