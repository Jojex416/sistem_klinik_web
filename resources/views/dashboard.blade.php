@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label mb-2">Total Pasien</div>
                    <div class="stat-number">{{ $totalPasien }}</div>
                </div>
                <div class="stat-icon" style="background:#e8f4ff">
                    <i class="bi bi-person-vcard-fill" style="color:#0066ff"></i>
                </div>
            </div>
            <div class="mt-3 pt-3" style="border-top:1px solid #f4f7fe">
                <span style="font-size:12px;color:#718096">
                    <i class="bi bi-arrow-up-right text-success"></i> Data pasien terdaftar
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label mb-2">Total Obat</div>
                    <div class="stat-number">{{ $totalObat }}</div>
                </div>
                <div class="stat-icon" style="background:#e8fff4">
                    <i class="bi bi-capsule-pill" style="color:#00a36c"></i>
                </div>
            </div>
            <div class="mt-3 pt-3" style="border-top:1px solid #f4f7fe">
                <span style="font-size:12px;color:#718096">
                    <i class="bi bi-box-seam text-success"></i> Jenis obat tersedia
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label mb-2">Total Pengguna</div>
                    <div class="stat-number">{{ $totalUser }}</div>
                </div>
                <div class="stat-icon" style="background:#f0e8ff">
                    <i class="bi bi-people-fill" style="color:#7c3aed"></i>
                </div>
            </div>
            <div class="mt-3 pt-3" style="border-top:1px solid #f4f7fe">
                <span style="font-size:12px;color:#718096">
                    <i class="bi bi-shield-check text-success"></i> Staff aktif sistem
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label mb-2">Stok Menipis</div>
                    <div class="stat-number text-danger">{{ $stokMenipis }}</div>
                </div>
                <div class="stat-icon" style="background:#fff0f0">
                    <i class="bi bi-exclamation-triangle-fill" style="color:#e53e3e"></i>
                </div>
            </div>
            <div class="mt-3 pt-3" style="border-top:1px solid #f4f7fe">
                <span style="font-size:12px;color:#e53e3e">
                    <i class="bi bi-arrow-down-right"></i> Stok obat ≤ 10
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill text-primary"></i>
                <span class="fw-700" style="font-weight:600;font-size:14px">Informasi Sistem</span>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:linear-gradient(135deg,#0066ff,#00c6ff);display:flex;align-items:center;justify-content:center;color:white;font-size:24px">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div>
                        <h5 class="mb-1 fw-bold">Selamat Datang, {{ auth()->user()->name }}!</h5>
                        <p class="mb-0 text-muted" style="font-size:13px">
                            Anda masuk sebagai
                            @if(auth()->user()->role === 'admin')
                                <span class="badge-admin">Admin</span>
                            @elseif(auth()->user()->role === 'dokter')
                                <span class="badge-dokter">Dokter</span>
                            @else
                                <span class="badge-apoteker">Apoteker</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="row g-3">
                    @if(in_array(auth()->user()->role, ['admin','dokter']))
                    <div class="col-md-6">
                        <a href="{{ route('pasien.index') }}" class="text-decoration-none">
                            <div style="padding:14px;background:#f8faff;border-radius:12px;border:1px solid #e8ecf4;transition:all 0.2s" onmouseover="this.style.background='#e8f4ff'" onmouseout="this.style.background='#f8faff'">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-person-vcard-fill text-primary" style="font-size:20px"></i>
                                    <div>
                                        <div style="font-size:13px;font-weight:600;color:#1a202c">Kelola Pasien</div>
                                        <div style="font-size:11px;color:#718096">Lihat & tambah data pasien</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endif
                    @if(in_array(auth()->user()->role, ['admin','apoteker']))
                    <div class="col-md-6">
                        <a href="{{ route('obat.index') }}" class="text-decoration-none">
                            <div style="padding:14px;background:#f8faff;border-radius:12px;border:1px solid #e8ecf4;transition:all 0.2s" onmouseover="this.style.background='#e8fff4'" onmouseout="this.style.background='#f8faff'">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-capsule-pill text-success" style="font-size:20px"></i>
                                    <div>
                                        <div style="font-size:13px;font-weight:600;color:#1a202c">Kelola Obat</div>
                                        <div style="font-size:11px;color:#718096">Lihat & tambah data obat</div>
                                    </div>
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
                <i class="bi bi-clock-fill text-warning"></i>
                <span style="font-weight:600;font-size:14px">Info Akses</span>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;border-radius:10px;background:#f0f4ff;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-person-fill text-primary"></i>
                        </div>
                        <div>
                            <div style="font-size:12px;color:#718096">Nama</div>
                            <div style="font-size:13px;font-weight:600">{{ auth()->user()->name }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;border-radius:10px;background:#f0f4ff;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-envelope-fill text-primary"></i>
                        </div>
                        <div>
                            <div style="font-size:12px;color:#718096">Email</div>
                            <div style="font-size:13px;font-weight:600">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;border-radius:10px;background:#f0f4ff;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-shield-fill text-primary"></i>
                        </div>
                        <div>
                            <div style="font-size:12px;color:#718096">Hak Akses</div>
                            <div style="font-size:13px;font-weight:600">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;border-radius:10px;background:#f0f4ff;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-calendar-check-fill text-primary"></i>
                        </div>
                        <div>
                            <div style="font-size:12px;color:#718096">Login Terakhir</div>
                            <div style="font-size:13px;font-weight:600">{{ now()->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection