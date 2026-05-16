@extends('layouts.app')
@section('title', 'Detail Resep')
@section('content')

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-file-medical-fill me-2 text-primary"></i>Detail Resep #{{ $resep->id }}
                </h6>
                @if($resep->status === 'menunggu')
                    <span style="background:#fff8e6;color:#d97706;font-size:11px;padding:5px 14px;border-radius:20px;font-weight:700">
                        <i class="bi bi-clock-fill me-1"></i>Menunggu
                    </span>
                @elseif($resep->status === 'diproses')
                    <span style="background:#eff6ff;color:#0b5ed7;font-size:11px;padding:5px 14px;border-radius:20px;font-weight:700">
                        <i class="bi bi-arrow-repeat me-1"></i>Diproses
                    </span>
                @else
                    <span style="background:#f0fdf4;color:#16a34a;font-size:11px;padding:5px 14px;border-radius:20px;font-weight:700">
                        <i class="bi bi-check-circle-fill me-1"></i>Selesai
                    </span>
                @endif
            </div>
            <div class="card-body p-4">

                {{-- Info Pasien --}}
                <div class="p-3 rounded-3 mb-4" style="background:#f8faff;border:1.5px solid #e2e8f0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Nama Pasien</div>
                            <div style="font-size:14px;font-weight:800;color:#0f172a">{{ $resep->pasien->nama }}</div>
                        </div>
                        <div class="col-md-3">
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">No. RM</div>
                            <div style="font-size:14px;font-weight:700;color:#0f172a">{{ $resep->pasien->no_rm }}</div>
                        </div>
                        <div class="col-md-3">
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Tanggal Periksa</div>
                            <div style="font-size:14px;font-weight:700;color:#0f172a">
                                {{ \Carbon\Carbon::parse($resep->tanggal)->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Dokter</div>
                            <div style="font-size:14px;font-weight:700;color:#0f172a">Dr. {{ $resep->dokter->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Keluhan</div>
                            <div style="font-size:14px;font-weight:700;color:#0f172a">
                                {{ $resep->pasien->keluhan ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Diagnosa --}}
                <div class="mb-4">
                    <div style="font-size:12px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">
                        Diagnosa
                    </div>
                    <div style="font-size:14px;color:#0f172a;font-weight:600;line-height:1.7">
                        {{ $resep->diagnosa }}
                    </div>
                </div>

                {{-- Daftar Obat --}}
                <div class="mb-4">
                    <div style="font-size:12px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:12px">
                        Daftar Obat
                    </div>
                    @foreach($resep->obats as $item)
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-2"
                         style="background:#f8faff;border:1.5px solid #e2e8f0">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:38px;height:38px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <i class="bi bi-capsule-pill text-primary"></i>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:700;color:#0f172a">{{ $item->obat->nama_obat }}</div>
                                <div style="font-size:11px;color:#94a3b8">{{ $item->aturan_pakai }}</div>
                            </div>
                        </div>
                        <div style="font-size:13px;font-weight:700;color:#0b5ed7">
                            {{ $item->jumlah }} {{ $item->obat->satuan }}
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($resep->catatan)
                <div class="p-3 rounded-3" style="background:#fffbeb;border:1.5px solid #fcd34d">
                    <div style="font-size:11px;color:#92400e;font-weight:700;margin-bottom:4px">
                        <i class="bi bi-info-circle-fill me-1"></i>Catatan Dokter
                    </div>
                    <div style="font-size:13px;color:#78350f">{{ $resep->catatan }}</div>
                </div>
                @endif

            </div>
            <div class="card-footer d-flex gap-2" style="background:white;border-top:1px solid #e2e8f0;padding:16px 22px">
                @if(in_array(auth()->user()->role, ['apoteker','admin']) && $resep->status === 'menunggu')
                <form action="{{ route('resep.selesai', $resep) }}" method="POST"
                      onsubmit="return confirm('Tandai selesai? Stok obat akan dikurangi!')">
                    @csrf
                    <button class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Tandai Selesai
                    </button>
                </form>
                @endif
                <a href="{{ route('resep.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-bold">
                <i class="bi bi-person-vcard-fill me-2 text-primary"></i>Info Pasien
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div>
                        <div style="font-size:11px;color:#94a3b8;font-weight:600">Nama</div>
                        <div style="font-size:13px;font-weight:700">{{ $resep->pasien->nama }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;font-weight:600">Jenis Kelamin</div>
                        <div style="font-size:13px;font-weight:700">
                            {{ $resep->pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;font-weight:600">Tanggal Lahir</div>
                        <div style="font-size:13px;font-weight:700">
                            {{ \Carbon\Carbon::parse($resep->pasien->tanggal_lahir)->format('d/m/Y') }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;font-weight:600">Telepon</div>
                        <div style="font-size:13px;font-weight:700">{{ $resep->pasien->telepon ?? '-' }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;font-weight:600">Jenis Penyakit</div>
                        <div style="font-size:13px;font-weight:700">{{ $resep->pasien->jenis_penyakit ?? '-' }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;font-weight:600">Keluhan</div>
                        <div style="font-size:13px;font-weight:700">{{ $resep->pasien->keluhan ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection