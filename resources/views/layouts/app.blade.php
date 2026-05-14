<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — RSU Medika Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: #f4f7fe;
            color: #2d3748;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0; left: 0;
            border-right: 1px solid #e8ecf4;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid #e8ecf4;
        }

        .sidebar-brand .brand-logo {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #0066ff, #00c6ff);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 20px;
        }

        .sidebar-brand .brand-name {
            font-size: 15px; font-weight: 700;
            color: #1a202c; line-height: 1.2;
        }

        .sidebar-brand .brand-sub {
            font-size: 11px; color: #718096; font-weight: 400;
        }

        .sidebar-menu {
            padding: 16px 12px;
            flex: 1;
            overflow-y: auto;
        }

        .menu-label {
            font-size: 10px; font-weight: 700;
            color: #a0aec0; letter-spacing: 1px;
            text-transform: uppercase;
            padding: 8px 8px 4px;
        }

        .nav-item-custom {
            margin-bottom: 2px;
        }

        .nav-link-custom {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #4a5568;
            text-decoration: none;
            font-size: 13.5px; font-weight: 500;
            transition: all 0.2s;
        }

        .nav-link-custom:hover {
            background: #f0f4ff;
            color: #0066ff;
        }

        .nav-link-custom.active {
            background: linear-gradient(135deg, #0066ff15, #00c6ff15);
            color: #0066ff;
            font-weight: 600;
        }

        .nav-link-custom.active .nav-icon {
            background: linear-gradient(135deg, #0066ff, #00c6ff);
            color: white;
        }

        .nav-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            background: #f0f4ff;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        /* ===== USER PROFILE SIDEBAR ===== */
        .sidebar-user {
            padding: 14px 16px;
            border-top: 1px solid #e8ecf4;
            background: #fafbff;
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0066ff, #00c6ff);
            color: white; font-weight: 700; font-size: 14px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .user-name { font-size: 13px; font-weight: 600; color: #1a202c; }
        .user-role { font-size: 11px; color: #718096; }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 0;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: #ffffff;
            padding: 14px 28px;
            border-bottom: 1px solid #e8ecf4;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky; top: 0; z-index: 99;
        }

        .topbar-title {
            font-size: 18px; font-weight: 700; color: #1a202c;
        }

        .topbar-sub {
            font-size: 12px; color: #a0aec0; margin-top: 1px;
        }

        .topbar-right .badge-role {
            font-size: 11px; padding: 5px 12px; border-radius: 20px;
            font-weight: 600;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content {
            padding: 24px 28px;
        }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid #e8ecf4;
            border-radius: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            background: #ffffff;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #e8ecf4;
            padding: 16px 20px;
            border-radius: 16px 16px 0 0 !important;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e8ecf4;
            background: #fff;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,102,255,0.1);
        }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }

        .stat-number { font-size: 28px; font-weight: 700; color: #1a202c; }
        .stat-label { font-size: 13px; color: #718096; font-weight: 500; }

        /* ===== TABLES ===== */
        .table th {
            font-size: 12px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: #718096; border-bottom: 1px solid #e8ecf4;
            padding: 12px 16px;
        }

        .table td {
            padding: 12px 16px;
            font-size: 13.5px;
            vertical-align: middle;
            border-bottom: 1px solid #f4f7fe;
            color: #2d3748;
        }

        .table tbody tr:hover { background: #f8faff; }
        .table tbody tr:last-child td { border-bottom: none; }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: linear-gradient(135deg, #0066ff, #00c6ff);
            border: none; font-weight: 600; font-size: 13px;
            border-radius: 10px; padding: 8px 18px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0055dd, #00aaee);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,102,255,0.3);
        }

        .btn-warning {
            background: #fff8e6; border: 1px solid #f6c23e;
            color: #d4a017; font-weight: 600; font-size: 13px;
            border-radius: 10px; padding: 6px 12px;
        }

        .btn-warning:hover { background: #f6c23e; color: #fff; }

        .btn-danger {
            background: #fff0f0; border: 1px solid #e53e3e;
            color: #e53e3e; font-weight: 600; font-size: 13px;
            border-radius: 10px; padding: 6px 12px;
        }

        .btn-danger:hover { background: #e53e3e; color: #fff; }

        .btn-secondary {
            background: #f4f7fe; border: 1px solid #e8ecf4;
            color: #4a5568; font-weight: 600; font-size: 13px;
            border-radius: 10px; padding: 8px 18px;
        }

        /* ===== BADGES ===== */
        .badge-admin { background: #fff0f0; color: #e53e3e; font-weight: 600; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
        .badge-dokter { background: #e8f4ff; color: #0066ff; font-weight: 600; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
        .badge-apoteker { background: #e8fff4; color: #00a36c; font-weight: 600; padding: 4px 10px; border-radius: 20px; font-size: 11px; }

        /* ===== FORMS ===== */
        .form-control, .form-select {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13.5px;
            padding: 10px 14px;
            color: #2d3748;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0066ff;
            box-shadow: 0 0 0 3px rgba(0,102,255,0.1);
        }

        .form-label { font-size: 13px; font-weight: 600; color: #4a5568; margin-bottom: 6px; }

        /* ===== ALERTS ===== */
        .alert-success {
            background: #e8fff4; border: 1px solid #9ae6b4;
            color: #276749; border-radius: 12px; font-size: 13.5px;
        }

        .alert-danger {
            background: #fff0f0; border: 1px solid #feb2b2;
            color: #c53030; border-radius: 12px; font-size: 13.5px;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #f4f7fe; }
        ::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 4px; }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand d-flex align-items-center gap-3">
        <div class="brand-logo"><i class="bi bi-heart-pulse-fill"></i></div>
        <div>
            <div class="brand-name">RSU Medika Sehat</div>
            <div class="brand-sub">Sistem Informasi Klinik</div>
        </div>
    </div>

    <!-- Menu -->
    <div class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>

        <div class="nav-item-custom">
            <a href="{{ route('dashboard') }}"
               class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></div>
                Dashboard
            </a>
        </div>

        @if(in_array(auth()->user()->role, ['admin','dokter']))
        <div class="menu-label mt-2">Pelayanan Medis</div>
        <div class="nav-item-custom">
            <a href="{{ route('pasien.index') }}"
               class="nav-link-custom {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-person-vcard-fill"></i></div>
                Data Pasien
            </a>
        </div>
        @endif

        @if(in_array(auth()->user()->role, ['admin','apoteker']))
        <div class="menu-label mt-2">Farmasi</div>
        <div class="nav-item-custom">
            <a href="{{ route('obat.index') }}"
               class="nav-link-custom {{ request()->routeIs('obat.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-capsule-pill"></i></div>
                Data Obat
            </a>
        </div>
        @endif

        @if(auth()->user()->role === 'admin')
        <div class="menu-label mt-2">Administrasi</div>
        <div class="nav-item-custom">
            <a href="{{ route('users.index') }}"
               class="nav-link-custom {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="bi bi-people-fill"></i></div>
                Manajemen User
            </a>
        </div>
        @endif
    </div>

    <!-- User Profile -->
    <div class="sidebar-user d-flex align-items-center gap-3">
        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="flex-grow-1" style="min-width:0">
            <div class="user-name text-truncate">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm p-0" style="color:#a0aec0;background:none;border:none"
                    title="Logout">
                <i class="bi bi-box-arrow-right" style="font-size:18px"></i>
            </button>
        </form>
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-content">

    <!-- Topbar -->
    <div class="topbar">
        <div>
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-sub">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-md-block">
                <div style="font-size:13px;font-weight:600;color:#1a202c">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;color:#a0aec0">{{ auth()->user()->email }}</div>
            </div>
            @if(auth()->user()->role === 'admin')
                <span class="badge-admin">Admin</span>
            @elseif(auth()->user()->role === 'dokter')
                <span class="badge-dokter">Dokter</span>
            @else
                <span class="badge-apoteker">Apoteker</span>
            @endif
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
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