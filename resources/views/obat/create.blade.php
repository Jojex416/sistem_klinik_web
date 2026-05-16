@extends('layouts.app')
@section('title', 'Tambah Obat')
@section('content')

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-capsule-pill me-2"></i>Tambah Obat</h6>
    </div>
    <div class="card-body">

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('obat.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Obat</label>
                    <input type="text" name="kode_obat"
                           class="form-control @error('kode_obat') is-invalid @enderror"
                           value="{{ old('kode_obat') }}" placeholder="Contoh: OBT-001">
                    @error('kode_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Obat</label>
                    <input type="text" name="nama_obat"
                           class="form-control @error('nama_obat') is-invalid @enderror"
                           value="{{ old('nama_obat') }}">
                    @error('nama_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Antibiotik"  {{ old('kategori') == 'Antibiotik'  ? 'selected' : '' }}>Antibiotik</option>
                        <option value="Analgesik"   {{ old('kategori') == 'Analgesik'   ? 'selected' : '' }}>Analgesik</option>
                        <option value="Vitamin"     {{ old('kategori') == 'Vitamin'     ? 'selected' : '' }}>Vitamin</option>
                        <option value="Antasida"    {{ old('kategori') == 'Antasida'    ? 'selected' : '' }}>Antasida</option>
                        <option value="Lainnya"     {{ old('kategori') == 'Lainnya'     ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan</label>
                    <select name="satuan" class="form-select">
                        <option value="">-- Pilih Satuan --</option>
                        <option value="Tablet"  {{ old('satuan') == 'Tablet'  ? 'selected' : '' }}>Tablet</option>
                        <option value="Kapsul"  {{ old('satuan') == 'Kapsul'  ? 'selected' : '' }}>Kapsul</option>
                        <option value="Botol"   {{ old('satuan') == 'Botol'   ? 'selected' : '' }}>Botol</option>
                        <option value="Sachet"  {{ old('satuan') == 'Sachet'  ? 'selected' : '' }}>Sachet</option>
                        <option value="Ampul"   {{ old('satuan') == 'Ampul'   ? 'selected' : '' }}>Ampul</option>
                        <option value="Tube"    {{ old('satuan') == 'Tube'    ? 'selected' : '' }}>Tube</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" min="0"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok', 0) }}">
                    @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" min="0"
                           class="form-control @error('harga_beli') is-invalid @enderror"
                           value="{{ old('harga_beli') }}">
                    @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" min="0"
                           class="form-control @error('harga_jual') is-invalid @enderror"
                           value="{{ old('harga_jual') }}">
                    @error('harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Tanggal Expired</label>
                <input type="date" name="expired_date" class="form-control"
                       value="{{ old('expired_date') }}">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection