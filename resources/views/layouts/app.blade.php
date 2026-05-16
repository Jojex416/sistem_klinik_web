<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Klinik Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f0fdf4; }

        /* SIDEBAR */
        .sidebar {
            width: 255px; min-height: 100vh;
            background: #15803d;
            position: fixed; top:0; left:0;
            display: flex; flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 12px;
        }

        .brand-icon {
            width: 44px; height: 44px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: white;
            border: 1px solid rgba(255,255,255,0.25);
        }

        .brand-text .name {
            font-size: 14px; font-weight: 800;
            color: white; line-height: 1.2;
        }

        .brand-text .sub {
            font-size: 10px; color: rgba(255,255,255,0.6);
            font-weight: 500;
        }

        .sidebar-nav { padding: 16px 12px; flex: 1; overflow-y: auto; }

        .nav-section-title {
            font-size: 10px; font-weight: 700;
            color: rgba(255,255,255,0.4);
            letter-spacing: 1.2px; text-transform: uppercase;
            padding: 10px 10px 6px;
        }

        .nav-item-wrap { margin-bottom: 3px; }

        .nav-link-item {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 12px; border-radius: 10px;
            color: rgba(255,255,255,0.75);
            text-decoration: none; font-size: 13.5px;
            font-weight: 600; transition: all 0.2s;
        }

        .nav-link-item:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .nav-link-item.active {
            background: white;
            color: #15803d;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .nav-icon {
            width: 30px; height: 30px;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
            transition: all 0.2s;
        }

        .nav-link-item.active .nav-icon {
            background: #dcfce7;
            color: #15803d;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .user-info {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            background: rgba(255,255,255,0.08);
            margin-bottom: 10px;
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: rgba(255,255,255,0.2);
            color: white; font-weight: 800; font-size: 15px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .user-name { font-size: 13px; font-weight: 700; color: white; }
        .user-role { font-size: 11px; color: rgba(255,255,255,0.55); }

        .btn-logout {
            width: 100%; padding: 9px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8); border-radius: 10px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            font-family: 'Inter', sans-serif;
            display: flex; align-items: center;
            justify-content: center; gap: 8px;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        /* MAIN */
        .main { margin-left: 255px; }

        .topbar {
            background: white;
            padding: 14px 28px;
            border-bottom: 1px solid #dcfce7;
            display: flex; justify-content: space-between;
            align-items: center; position: sticky;
            top: 0; z-index: 99;
        }

        .page-title { font-size: 18px; font-weight: 800; color: #14532d; }
        .page-sub { font-size: 12px; color: #94a3b8; margin-top: 2px; }

        .topbar-right {
            display: flex; align-items: center; gap: 14px;
        }

        .role-badge {
            font-size: 12px; font-weight: 700;
            padding: 5px 14px; border-radius: 20px;
        }

        .role-admin    { background: #fef2f2; color: #dc2626; }
        .role-dokter   { background: #eff6ff; color: #0b5ed7; }
        .role-apoteker { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }

        .page-content { padding: 26px 28px; }

        /* CARDS */
        .card {
            border: 1px solid #dcfce7;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            background: white;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #dcfce7;
            padding: 16px 22px;
            border-radius: 14px 14px 0 0 !important;
            font-weight: 700; font-size: 14px; color: #14532d;
        }

        /* STAT CARDS */
        .stat-card {
            background: white;
            border: 1px solid #dcfce7;
            border-radius: 14px; padding: 22px;
            transition: all 0.25s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(22,163,74,0.1);
            border-color: #86efac;
        }

        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center;
            justify-content: center; font-size: 22px;
        }

        .stat-num {
            font-size: 30px; font-weight: 800;
            color: #14532d; margin: 10px 0 4px;
        }

        .stat-lbl { font-size: 13px; color: #64748b; font-weight: 600; }

        .stat-footer {
            font-size: 12px; color: #94a3b8;
            margin-top: 14px; padding-top: 14px;
            border-top: 1px solid #f0fdf4;
        }

        /* TABLE */
        .table th {
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.6px;
            color: #64748b; padding: 13px 16px;
            border-bottom: 1px solid #dcfce7;
            background: #f0fdf4;
        }

        .table td {
            padding: 13px 16px; font-size: 13.5px;
            vertical-align: middle; color: #334155;
            border-bottom: 1px solid #f0fdf4;
        }

        .table tbody tr:hover { background: #f0fdf4; }
        .table tbody tr:last-child td { border-bottom: none; }

        /* BUTTONS */
        .btn-primary {
            background: #16a34a; border: none;
            font-weight: 700; font-size: 13px;
            border-radius: 9px; padding: 8px 18px;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary:hover {
            background: #15803d;
            box-shadow: 0 4px 14px rgba(22,163,74,0.3);
            transform: translateY(-1px);
        }

        .btn-warning {
            background: #fffbeb; border: 1px solid #fcd34d;
            color: #92400e; font-weight: 700; font-size: 12px;
            border-radius: 8px; padding: 6px 12px;
        }

        .btn-warning:hover { background: #fcd34d; color: #78350f; }

        .btn-danger {
            background: #fef2f2; border: 1px solid #fca5a5;
            color: #dc2626; font-weight: 700; font-size: 12px;
            border-radius: 8px; padding: 6px 12px;
        }

        .btn-danger:hover { background: #dc2626; color: white; border-color: #dc2626; }

        .btn-secondary {
            background: #f1f5f9; border: 1px solid #e2e8f0;
            color: #475569; font-weight: 700; font-size: 13px;
            border-radius: 9px; padding: 8px 18px;
        }

        /* FORMS */
        .form-control, .form-select {
            border: 1.5px solid #dcfce7; border-radius: 9px;
            font-size: 13.5px; padding: 10px 14px;
            color: #14532d; font-family: 'Inter', sans-serif;
        }

        .form-control:focus, .form-select:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22,163,74,0.1);
        }

        .form-label {
            font-size: 13px; font-weight: 700;
            color: #334155; margin-bottom: 6px;
        }

        /* ALERTS */
        .alert-success {
            background: #f0fdf4; border: 1.5px solid #86efac;
            color: #166534; border-radius: 10px; font-size: 13.5px;
            font-weight: 600;
        }

        .alert-danger {
            background: #fef2f2; border: 1.5px solid #fca5a5;
            color: #dc2626; border-radius: 10px; font-size: 13.5px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
        <div class="brand-text">
            <div class="name">Klinik Sehat</div>
            <div class="sub">Sistem Informasi Klinik</div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-title">Utama</div>
        <div class="nav-item-wrap">
            <a href="{{ route('dashboard') }}"
               class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-grid-fill"></i></div>
                Dashboard
            </a>
        </div>

        @if(in_array(auth()->user()->role, ['admin','dokter']))
        <div class="nav-section-title mt-2">Pelayanan Medis</div>
        <div class="nav-item-wrap">
            <a href="{{ route('pasien.index') }}"
               class="nav-link-item {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-person-vcard-fill"></i></div>
                Data Pasien
            </a>
        </div>
        @endif

        @if(in_array(auth()->user()->role, ['admin','apoteker']))
        <div class="nav-section-title mt-2">Farmasi</div>
        <div class="nav-item-wrap">
            <a href="{{ route('obat.index') }}"
               class="nav-link-item {{ request()->routeIs('obat.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-capsule-pill"></i></div>
                Data Obat
            </a>
        </div>
        @endif

        @if(in_array(auth()->user()->role, ['admin','dokter','apoteker']))
        <div class="nav-section-title mt-2">Resep</div>
        <div class="nav-item-wrap">
            <a href="{{ route('resep.index') }}"
               class="nav-link-item {{ request()->routeIs('resep.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-file-medical-fill"></i></div>
                Resep Dokter
            </a>
        </div>
        @if(auth()->user()->role === 'dokter')
        <div class="nav-item-wrap">
            <a href="{{ route('resep.create') }}"
               class="nav-link-item {{ request()->routeIs('resep.create') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-plus-circle-fill"></i></div>
                Buat Resep
            </a>
        </div>
        @endif
        @endif

        @if(auth()->user()->role === 'admin')
        <div class="nav-section-title mt-2">Administrasi</div>
        <div class="nav-item-wrap">
            <a href="{{ route('users.index') }}"
               class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-people-fill"></i></div>
                Manajemen User
            </a>
        </div>
        @endif
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div style="min-width:0">
                <div class="user-name text-truncate">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Keluar dari Sistem
            </button>
        </form>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <div>
            <div class="page-title">@yield('title', 'Dashboard')</div>
            <div class="page-sub">
                <i class="bi bi-geo-alt-fill me-1"></i>Klinik Sehat &nbsp;•&nbsp;
                <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
        <div class="topbar-right">
            <div class="text-end d-none d-md-block">
                <div style="font-size:13px;font-weight:700;color:#14532d">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;color:#94a3b8">{{ auth()->user()->email }}</div>
            </div>
            @if(auth()->user()->role === 'admin')
                <span class="role-badge role-admin"><i class="bi bi-shield-fill me-1"></i>Admin</span>
            @elseif(auth()->user()->role === 'dokter')
                <span class="role-badge role-dokter"><i class="bi bi-heart-pulse-fill me-1"></i>Dokter</span>
            @else
                <span class="role-badge role-apoteker"><i class="bi bi-capsule-pill me-1"></i>Apoteker</span>
            @endif
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>