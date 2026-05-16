@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-lbl">Total Pasien</div>
                    <div class="stat-num">{{ $totalPasien }}</div>
                </div>
                <div class="stat-icon" style="background:#dcfce7">
                    <i class="bi bi-person-vcard-fill" style="color:#16a34a"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="bi bi-circle-fill me-1" style="color:#16a34a;font-size:8px"></i>
                Pasien terdaftar
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-lbl">Total Obat</div>
                    <div class="stat-num">{{ $totalObat }}</div>
                </div>
                <div class="stat-icon" style="background:#dbeafe">
                    <i class="bi bi-capsule-pill" style="color:#0b5ed7"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="bi bi-circle-fill me-1" style="color:#0b5ed7;font-size:8px"></i>
                Jenis obat tersedia
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-lbl">Total Pengguna</div>
                    <div class="stat-num">{{ $totalUser }}</div>
                </div>
                <div class="stat-icon" style="background:#faf5ff">
                    <i class="bi bi-people-fill" style="color:#7c3aed"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="bi bi-circle-fill me-1" style="color:#7c3aed;font-size:8px"></i>
                Staff aktif sistem
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-lbl">Stok Menipis</div>
                    <div class="stat-num" style="color:#dc2626">{{ $stokMenipis }}</div>
                </div>
                <div class="stat-icon" style="background:#fef2f2">
                    <i class="bi bi-exclamation-triangle-fill" style="color:#dc2626"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="bi bi-circle-fill me-1" style="color:#dc2626;font-size:8px"></i>
                Obat dengan stok ≤ 10
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-house-heart-fill text-success"></i>
                Selamat Datang di Klinik Sehat
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4"
                     style="background:#f0fdf4;border:1.5px solid #bbf7d0">
                    <div style="width:52px;height:52px;border-radius:14px;background:#16a34a;display:flex;align-items:center;justify-content:center;color:white;font-size:22px;flex-shrink:0;font-weight:800">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:800;color:#14532d">
                            Halo, {{ auth()->user()->name }}!
                        </div>
                        <div style="font-size:13px;color:#475569;margin-top:2px">
                            Anda login sebagai
                            @if(auth()->user()->role === 'admin')
                                <span style="color:#dc2626;font-weight:700">Administrator</span>
                            @elseif(auth()->user()->role === 'dokter')
                                <span style="color:#0b5ed7;font-weight:700">Dokter</span>
                            @else
                                <span style="color:#16a34a;font-weight:700">Apoteker</span>
                            @endif
                            — {{ now()->format('H:i') }} WIB
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    @if(in_array(auth()->user()->role, ['admin','dokter']))
                    <div class="col-md-6">
                        <a href="{{ route('pasien.create') }}" class="text-decoration-none">
                            <div class="p-3 rounded-3 border d-flex align-items-center gap-3"
                                 style="transition:all 0.2s;border-color:#dcfce7 !important"
                                 onmouseover="this.style.background='#f0fdf4'"
                                 onmouseout="this.style.background='white'">
                                <div style="width:40px;height:40px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="bi bi-person-plus-fill" style="color:#16a34a;font-size:18px"></i>
                                </div>
                                <div>
                                    <div style="font-size:13px;font-weight:700;color:#14532d">Daftarkan Pasien Baru</div>
                                    <div style="font-size:11px;color:#94a3b8">Input data pasien baru</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endif
                    @if(in_array(auth()->user()->role, ['admin','apoteker']))
                    <div class="col-md-6">
                        <a href="{{ route('obat.create') }}" class="text-decoration-none">
                            <div class="p-3 rounded-3 border d-flex align-items-center gap-3"
                                 style="transition:all 0.2s;border-color:#dcfce7 !important"
                                 onmouseover="this.style.background='#f0fdf4'"
                                 onmouseout="this.style.background='white'">
                                <div style="width:40px;height:40px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="bi bi-plus-circle-fill" style="color:#0b5ed7;font-size:18px"></i>
                                </div>
                                <div>
                                    <div style="font-size:13px;font-weight:700;color:#14532d">Tambah Stok Obat</div>
                                    <div style="font-size:11px;color:#94a3b8">Input data obat baru</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endif
                    @if(in_array(auth()->user()->role, ['admin','dokter']))
                    <div class="col-md-6">
                        <a href="{{ route('resep.index') }}" class="text-decoration-none">
                            <div class="p-3 rounded-3 border d-flex align-items-center gap-3"
                                 style="transition:all 0.2s;border-color:#dcfce7 !important"
                                 onmouseover="this.style.background='#f0fdf4'"
                                 onmouseout="this.style.background='white'">
                                <div style="width:40px;height:40px;background:#faf5ff;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="bi bi-file-medical-fill" style="color:#7c3aed;font-size:18px"></i>
                                </div>
                                <div>
                                    <div style="font-size:13px;font-weight:700;color:#14532d">Resep Dokter</div>
                                    <div style="font-size:11px;color:#94a3b8">Lihat & buat resep</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-person-circle text-success"></i>
                Informasi Akun
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="bi bi-person-fill" style="color:#16a34a"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Nama Lengkap</div>
                            <div style="font-size:13px;font-weight:700;color:#14532d">{{ auth()->user()->name }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="bi bi-envelope-fill" style="color:#16a34a"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Email</div>
                            <div style="font-size:13px;font-weight:700;color:#14532d">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="bi bi-shield-fill" style="color:#16a34a"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Role Akses</div>
                            <div style="font-size:13px;font-weight:700;color:#14532d">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="bi bi-clock-fill" style="color:#16a34a"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#94a3b8;font-weight:600">Waktu Sekarang</div>
                            <div style="font-size:13px;font-weight:700;color:#14532d">{{ now()->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection