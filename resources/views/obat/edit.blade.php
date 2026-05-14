@extends('layouts.app')
@section('title', 'Edit Obat')
@section('content')

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Obat</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('obat.update', $obat) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kode Obat</label>
                    <input type="text" class="form-control" value="{{ $obat->kode_obat }}" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Obat</label>
                    <input type="text" name="nama_obat"
                           class="form-control @error('nama_obat') is-invalid @enderror"
                           value="{{ old('nama_obat', $obat->nama_obat) }}">
                    @error('nama_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="Antibiotik" {{ $obat->kategori == 'Antibiotik' ? 'selected' : '' }}>Antibiotik</option>
                        <option value="Analgesik" {{ $obat->kategori == 'Analgesik' ? 'selected' : '' }}>Analgesik</option>
                        <option value="Vitamin" {{ $obat->kategori == 'Vitamin' ? 'selected' : '' }}>Vitamin</option>
                        <option value="Antasida" {{ $obat->kategori == 'Antasida' ? 'selected' : '' }}>Antasida</option>
                        <option value="Lainnya" {{ $obat->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Satuan</label>
                    <select name="satuan" class="form-select">
                        <option value="Tablet" {{ $obat->satuan == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                        <option value="Kapsul" {{ $obat->satuan == 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                        <option value="Botol" {{ $obat->satuan == 'Botol' ? 'selected' : '' }}>Botol</option>
                        <option value="Ampul" {{ $obat->satuan == 'Ampul' ? 'selected' : '' }}>Ampul</option>
                        <option value="Tube" {{ $obat->satuan == 'Tube' ? 'selected' : '' }}>Tube</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" min="0" class="form-control"
                           value="{{ old('stok', $obat->stok) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" min="0" class="form-control"
                           value="{{ old('harga_beli', $obat->harga_beli) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" min="0" class="form-control"
                           value="{{ old('harga_jual', $obat->harga_jual) }}">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Expired</label>
                <input type="date" name="expired_date" class="form-control"
                       value="{{ old('expired_date', $obat->expired_date) }}">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i> Update
                </button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection