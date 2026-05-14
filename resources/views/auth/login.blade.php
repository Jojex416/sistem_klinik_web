<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — RSU Medika Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            min-height: 100vh;
            display: flex;
            background: #f4f7fe;
        }

        /* LEFT PANEL */
        .left-panel {
            width: 55%;
            background: linear-gradient(135deg, #0a2463 0%, #1652a8 50%, #0099cc 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -100px; left: -100px;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -80px; right: -80px;
        }

        .left-content { position: relative; z-index: 1; text-align: center; color: white; }

        .hospital-icon {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.15);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 38px;
            margin: 0 auto 24px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .left-content h1 {
            font-size: 28px; font-weight: 700;
            margin-bottom: 8px; line-height: 1.3;
        }

        .left-content p {
            font-size: 14px; opacity: 0.8;
            line-height: 1.7; margin-bottom: 40px;
        }

        .features { display: flex; flex-direction: column; gap: 16px; width: 100%; max-width: 340px; }

        .feature-item {
            display: flex; align-items: center; gap: 14px;
            background: rgba(255,255,255,0.1);
            padding: 14px 18px; border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15);
        }

        .feature-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }

        .feature-text { font-size: 13px; font-weight: 500; }
        .feature-sub { font-size: 11px; opacity: 0.7; margin-top: 2px; }

        /* RIGHT PANEL */
        .right-panel {
            width: 45%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .login-header { margin-bottom: 32px; }

        .login-header .logo-small {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #0066ff, #00c6ff);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 20px;
            margin-bottom: 20px;
        }

        .login-header h2 {
            font-size: 24px; font-weight: 700;
            color: #1a202c; margin-bottom: 6px;
        }

        .login-header p {
            font-size: 13px; color: #718096;
        }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block; font-size: 13px;
            font-weight: 600; color: #4a5568;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute; left: 14px;
            top: 50%; transform: translateY(-50%);
            color: #a0aec0; font-size: 16px;
        }

        .input-wrapper input {
            width: 100%; padding: 11px 14px 11px 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px; font-size: 14px;
            color: #2d3748; outline: none;
            transition: all 0.2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .input-wrapper input:focus {
            border-color: #0066ff;
            box-shadow: 0 0 0 3px rgba(0,102,255,0.1);
        }

        .form-options {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 24px;
        }

        .remember-me {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: #4a5568; cursor: pointer;
        }

        .remember-me input { accent-color: #0066ff; }

        .forgot-link {
            font-size: 13px; color: #0066ff;
            text-decoration: none; font-weight: 500;
        }

        .btn-login {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, #0066ff, #00c6ff);
            color: white; border: none;
            border-radius: 10px; font-size: 14px;
            font-weight: 600; cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.2s;
            display: flex; align-items: center;
            justify-content: center; gap: 8px;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(0,102,255,0.3);
        }

        .error-msg {
            background: #fff0f0; border: 1px solid #feb2b2;
            color: #c53030; padding: 10px 14px;
            border-radius: 10px; font-size: 13px;
            margin-bottom: 18px;
            display: flex; align-items: center; gap: 8px;
        }

        .divider {
            text-align: center; margin: 24px 0;
            position: relative; color: #a0aec0; font-size: 12px;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute; top: 50%;
            width: 42%; height: 1px;
            background: #e2e8f0;
        }

        .divider::before { left: 0; }
        .divider::after { right: 0; }

        .demo-accounts {
            background: #f8faff;
            border: 1px solid #e8ecf4;
            border-radius: 12px; padding: 16px;
        }

        .demo-title {
            font-size: 11px; font-weight: 700;
            color: #a0aec0; text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 10px;
        }

        .demo-item {
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 8px 10px; border-radius: 8px;
            cursor: pointer; transition: background 0.2s;
            margin-bottom: 4px;
        }

        .demo-item:hover { background: #e8f4ff; }
        .demo-item:last-child { margin-bottom: 0; }

        .demo-role {
            font-size: 11px; font-weight: 700;
            padding: 3px 8px; border-radius: 20px;
        }

        .demo-email { font-size: 12px; color: #4a5568; }
        .demo-pass { font-size: 11px; color: #a0aec0; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 24px; }
        }
    </style>
</head>
<body>

<!-- Left Panel -->
<div class="left-panel">
    <div class="left-content">
        <div class="hospital-icon">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>
        <h1>RSU Medika Sehat</h1>
        <p>Sistem Informasi Klinik & Apotek<br>Terpadu untuk pelayanan kesehatan yang lebih baik</p>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-person-vcard-fill"></i></div>
                <div>
                    <div class="feature-text">Manajemen Pasien</div>
                    <div class="feature-sub">Rekam medis lengkap & terorganisir</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-capsule-pill"></i></div>
                <div>
                    <div class="feature-text">Sistem Apotek</div>
                    <div class="feature-sub">Kelola stok & penjualan obat</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-shield-check-fill"></i></div>
                <div>
                    <div class="feature-text">Multi Role Akses</div>
                    <div class="feature-sub">Admin, Dokter & Apoteker</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Right Panel -->
<div class="right-panel">
    <div class="login-box">
        <div class="login-header">
            <div class="logo-small"><i class="bi bi-heart-pulse-fill"></i></div>
            <h2>Selamat Datang!</h2>
            <p>Masuk ke Sistem Informasi RSU Medika Sehat</p>
        </div>

        @if($errors->any())
        <div class="error-msg">
            <i class="bi bi-x-circle-fill"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Alamat Email</label>
                <div class="input-wrapper">
                    <i class="bi bi-envelope-fill"></i>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" name="password"
                           placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk Sekarang
            </button>
        </form>

        <div class="divider">Akun Demo</div>

        <div class="demo-accounts">
            <div class="demo-title">Klik untuk isi otomatis</div>
            <div class="demo-item" onclick="fillLogin('admin@klinik.com','password123')">
                <div>
                    <div class="demo-email">admin@klinik.com</div>
                    <div class="demo-pass">password123</div>
                </div>
                <span class="demo-role" style="background:#fff0f0;color:#e53e3e">Admin</span>
            </div>
            <div class="demo-item" onclick="fillLogin('dokter@klinik.com','password123')">
                <div>
                    <div class="demo-email">dokter@klinik.com</div>
                    <div class="demo-pass">password123</div>
                </div>
                <span class="demo-role" style="background:#e8f4ff;color:#0066ff">Dokter</span>
            </div>
            <div class="demo-item" onclick="fillLogin('apoteker@klinik.com','password123')">
                <div>
                    <div class="demo-email">apoteker@klinik.com</div>
                    <div class="demo-pass">password123</div>
                </div>
                <span class="demo-role" style="background:#e8fff4;color:#00a36c">Apoteker</span>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(email, pass) {
    document.querySelector('input[name="email"]').value = email;
    document.querySelector('input[name="password"]').value = pass;
}
</script>
</body>
</html>