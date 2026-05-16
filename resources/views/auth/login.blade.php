<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Klinik Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }

        body {
            min-height: 100vh;
            background: #f0fdf4;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 64px; height: 64px;
            background: #16a34a;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 28px;
            margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(22,163,74,0.3);
        }

        .brand-name {
            font-size: 20px; font-weight: 800;
            color: #14532d; letter-spacing: -0.3px;
        }

        .brand-sub {
            font-size: 12px; color: #86efac;
            font-weight: 500; margin-top: 2px;
            color: #16a34a;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 32px 36px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            border: 1px solid #dcfce7;
        }

        .card-title {
            font-size: 20px; font-weight: 800;
            color: #14532d; margin-bottom: 4px;
        }

        .card-sub {
            font-size: 13px; color: #6b7280;
            margin-bottom: 24px;
        }

        hr {
            border: none;
            border-top: 1px solid #f0fdf4;
            margin-bottom: 24px;
        }

        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 7px;
        }

        .input-wrap { position: relative; }

        .input-wrap i {
            position: absolute; left: 13px;
            top: 50%; transform: translateY(-50%);
            color: #9ca3af; font-size: 15px;
        }

        .input-wrap input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px; font-size: 14px;
            color: #111827; outline: none;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
            background: #f9fafb;
        }

        .input-wrap input:focus {
            border-color: #16a34a;
            background: white;
            box-shadow: 0 0 0 3px rgba(22,163,74,0.1);
        }

        .input-wrap input::placeholder { color: #d1d5db; }

        .error-box {
            background: #fef2f2; border: 1px solid #fecaca;
            color: #dc2626; padding: 10px 14px;
            border-radius: 10px; font-size: 13px;
            margin-bottom: 16px; font-weight: 500;
            display: flex; align-items: center; gap: 8px;
        }

        .btn-login {
            width: 100%; padding: 12px;
            background: #16a34a;
            color: white; border: none;
            border-radius: 10px; font-size: 14px;
            font-weight: 700; cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s; margin-top: 8px;
            box-shadow: 0 4px 12px rgba(22,163,74,0.25);
        }

        .btn-login:hover {
            background: #15803d;
            box-shadow: 0 6px 20px rgba(22,163,74,0.35);
            transform: translateY(-1px);
        }

        .divider {
            display: flex; align-items: center;
            gap: 10px; margin: 20px 0;
        }

        .divider hr {
            flex: 1; border: none;
            border-top: 1px solid #e5e7eb;
            margin: 0;
        }

        .divider span {
            font-size: 11px; color: #9ca3af;
            font-weight: 600; white-space: nowrap;
        }

        .quick-login {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 8px;
        }

        .quick-btn {
            padding: 8px 4px;
            border-radius: 8px;
            border: 1.5px solid #e5e7eb;
            background: white; cursor: pointer;
            text-align: center; transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .quick-btn:hover {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .quick-btn .role {
            font-size: 11px; font-weight: 700;
            display: block; margin-bottom: 2px;
        }

        .quick-btn .email {
            font-size: 9px; color: #9ca3af;
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px; color: #9ca3af;
        }

        .footer strong { color: #16a34a; }
    </style>
</head>
<body>

    <!-- Brand -->
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>
        <div class="brand-name">Klinik Sehat</div>
        <div class="brand-sub">Sistem Informasi Klinik & Apotek</div>
    </div>

    <!-- Card -->
    <div class="card">
        <div class="card-title">Selamat Datang</div>
        <div class="card-sub">Masuk ke sistem menggunakan akun Anda</div>
        <hr>

        @if($errors->any())
        <div class="error-box">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Alamat Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope-fill"></i>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="email@kliniksehat.com"
                           required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label>Kata Sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" name="password"
                           placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-login">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="divider">
            <hr><span>Akun Demo</span><hr>
        </div>

        <div class="quick-login">
            <div class="quick-btn" onclick="fillLogin('admin@klinik.com','password123')">
                <span class="role" style="color:#dc2626">Admin</span>
                <span class="email">admin@klinik.com</span>
            </div>
            <div class="quick-btn" onclick="fillLogin('dokter@klinik.com','password123')">
                <span class="role" style="color:#0b5ed7">Dokter</span>
                <span class="email">dokter@klinik.com</span>
            </div>
            <div class="quick-btn" onclick="fillLogin('apoteker@klinik.com','password123')">
                <span class="role" style="color:#16a34a">Apoteker</span>
                <span class="email">apoteker@klinik.com</span>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; 2026 <strong>Klinik Sehat</strong> — Sistem Informasi Klinik & Apotek
    </div>

<script>
function fillLogin(email, pass) {
    document.querySelector('input[name="email"]').value = email;
    document.querySelector('input[name="password"]').value = pass;
}
</script>
</body>
</html>