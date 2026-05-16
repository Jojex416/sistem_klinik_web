@extends('layouts.app')
@section('title', 'Buat Resep')
@section('content')

<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-file-medical-fill me-2 text-primary"></i>Buat Resep Dokter
        </h6>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('resep.store') }}" method="POST" id="formResep">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Pilih Pasien</label>
                    <select name="pasien_id" class="form-select @error('pasien_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Pasien --</option>
                        @foreach($pasiens as $p)
                        <option value="{{ $p->id }}" {{ old('pasien_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} — {{ $p->no_rm }}
                        </option>
                        @endforeach
                    </select>
                    @error('pasien_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Periksa</label>
                    <input type="date" name="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Diagnosa</label>
                    <textarea name="diagnosa" class="form-control @error('diagnosa') is-invalid @enderror"
                              rows="2" placeholder="Tulis diagnosa penyakit..." required>{{ old('diagnosa') }}</textarea>
                    @error('diagnosa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan Tambahan <span class="text-muted">(opsional)</span></label>
                    <textarea name="catatan" class="form-control" rows="2"
                              placeholder="Contoh: minum obat sesudah makan...">{{ old('catatan') }}</textarea>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="form-label mb-0 fw-bold">
                        <i class="bi bi-capsule-pill me-1 text-success"></i>Daftar Obat Resep
                    </label>
                    <button type="button" class="btn btn-sm btn-primary" onclick="tambahObat()">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Obat
                    </button>
                </div>

                <div id="obat-list">
                    <div class="obat-item p-3 rounded-3 mb-3" style="background:#f8faff;border:1.5px solid #e2e8f0">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label">Nama Obat</label>
                                <select name="obat_id[]" class="form-select" required>
                                    <option value="">-- Pilih Obat --</option>
                                    @foreach($obats as $o)
                                    <option value="{{ $o->id }}">
                                        {{ $o->nama_obat }} (Stok: {{ $o->stok }} {{ $o->satuan }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control"
                                       min="1" value="1" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Aturan Pakai</label>
                                <select name="aturan_pakai[]" class="form-select" required>
                                    <option value="1x sehari">1x sehari</option>
                                    <option value="2x sehari">2x sehari</option>
                                    <option value="3x sehari">3x sehari</option>
                                    <option value="4x sehari">4x sehari</option>
                                    <option value="Jika perlu">Jika perlu</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm w-100"
                                        onclick="hapusObat(this)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Resep
                </button>
                <a href="{{ route('resep.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function tambahObat() {
    const list = document.getElementById('obat-list');
    const first = list.querySelector('.obat-item');
    const clone = first.cloneNode(true);
    clone.querySelectorAll('select')[0].selectedIndex = 0;
    clone.querySelector('input[type="number"]').value = 1;
    list.appendChild(clone);
}

function hapusObat(btn) {
    const items = document.querySelectorAll('.obat-item');
    if (items.length > 1) {
        btn.closest('.obat-item').remove();
    } else {
        alert('Minimal harus ada 1 obat dalam resep!');
    }
}
</script>
@endsection