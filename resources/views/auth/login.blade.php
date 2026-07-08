<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Tanah Merah Caffe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; min-height:100vh; display:flex; overflow:hidden; }

        /* ══ PANEL KIRI ══ */
        .left {
            flex:1;
            background: #0a1628;
            display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            padding:60px 48px;
            position:relative; overflow:hidden;
        }

        /* Orbs dekoratif */
        .orb { position:absolute; border-radius:50%; filter:blur(80px); pointer-events:none; }
        .orb-1 { width:360px; height:360px; background:rgba(21,101,192,0.35); top:-80px; left:-80px; }
        .orb-2 { width:280px; height:280px; background:rgba(13,45,130,0.4); bottom:-60px; right:-60px; }
        .orb-3 { width:180px; height:180px; background:rgba(30,136,229,0.2); top:50%; left:55%; transform:translate(-50%,-50%); }

        /* Grid dots latar */
        .left::before {
            content:'';
            position:absolute; inset:0;
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        .left-inner { position:relative; z-index:1; width:100%; max-width:360px; text-align:center; }

        /* Logo */
        .logo-wrap {
            position:relative;
            width:108px; height:108px;
            margin:0 auto 28px;
        }
        .logo-wrap::before {
            content:'';
            position:absolute; inset:-6px;
            border-radius:50%;
            background: conic-gradient(from 0deg, #1e88e5, #42a5f5, #1565c0, #0d47a1, #1e88e5);
            animation: rotateBorder 4s linear infinite;
        }
        .logo-wrap::after {
            content:'';
            position:absolute; inset:-3px;
            border-radius:50%;
            background: #0a1628;
        }
        @keyframes rotateBorder { to { transform:rotate(360deg); } }
        .logo-wrap img {
            position:absolute; inset:0;
            width:100%; height:100%;
            object-fit:cover; border-radius:50%;
            z-index:1;
        }

        .brand-name {
            font-size:20px; font-weight:800;
            color:white; letter-spacing:2px;
            text-transform:uppercase; margin-bottom:6px;
        }
        .brand-sub {
            font-size:11px; color:rgba(255,255,255,0.4);
            letter-spacing:3px; text-transform:uppercase;
            margin-bottom:40px;
        }

        /* Divider bergaya */
        .divider {
            display:flex; align-items:center; gap:12px;
            margin-bottom:36px;
        }
        .divider-line { flex:1; height:1px; background:rgba(255,255,255,0.08); }
        .divider-dot { width:4px; height:4px; border-radius:50%; background:rgba(255,255,255,0.2); }

        /* Fitur */
        .features { list-style:none; text-align:left; }
        .features li {
            display:flex; align-items:center; gap:12px;
            padding:10px 0;
            color:rgba(255,255,255,0.65);
            font-size:13px; font-weight:400;
            border-bottom:1px solid rgba(255,255,255,0.04);
        }
        .features li:last-child { border-bottom:none; }
        .feat-icon {
            width:32px; height:32px; border-radius:8px;
            background:rgba(255,255,255,0.06);
            display:flex; align-items:center; justify-content:center;
            font-size:15px; flex-shrink:0;
        }

        /* Badge versi */
        .version-badge {
            margin-top:40px;
            display:inline-flex; align-items:center; gap:6px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:20px; padding:6px 14px;
            font-size:11px; color:rgba(255,255,255,0.35);
        }
        .version-dot { width:6px; height:6px; border-radius:50%; background:#22c55e; }

        /* ══ PANEL KANAN ══ */
        .right {
            width:480px; flex-shrink:0;
            background:white;
            display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            padding:60px 52px;
        }

        .form-wrap { width:100%; }

        .form-eyebrow {
            display:inline-flex; align-items:center; gap:6px;
            background:#eff6ff; border:1px solid #bfdbfe;
            border-radius:20px; padding:5px 12px;
            font-size:11px; font-weight:600; color:#1d4ed8;
            letter-spacing:0.5px; margin-bottom:20px;
        }
        .eyebrow-dot { width:6px; height:6px; border-radius:50%; background:#3b82f6; }

        .form-title { font-size:26px; font-weight:800; color:#0f172a; margin-bottom:6px; line-height:1.2; }
        .form-subtitle { font-size:14px; color:#94a3b8; margin-bottom:36px; }

        /* Alert */
        .alert {
            display:flex; align-items:center; gap:10px;
            padding:13px 16px; border-radius:10px;
            font-size:13px; margin-bottom:22px;
        }
        .alert-err { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
        .alert-ok  { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }

        /* Field */
        .field { margin-bottom:18px; }
        .field label {
            display:block; font-size:13px; font-weight:600;
            color:#374151; margin-bottom:8px;
        }
        .input-box { position:relative; }
        .input-box input {
            width:100%; padding:13px 46px 13px 16px;
            border:1.5px solid #e2e8f0; border-radius:10px;
            font-size:14px; color:#0f172a; background:#f8fafc;
            font-family:'Inter',sans-serif; outline:none; transition:0.2s;
        }
        .input-box input:focus {
            border-color:#3b82f6; background:white;
            box-shadow:0 0 0 3px rgba(59,130,246,0.1);
        }
        .input-box input::placeholder { color:#cbd5e1; }
        .input-suffix {
            position:absolute; right:14px; top:50%; transform:translateY(-50%);
            color:#cbd5e1; font-size:16px; cursor:pointer; transition:0.2s;
            user-select:none; line-height:1;
        }
        .input-suffix:hover { color:#3b82f6; }

        /* Strength bar password */
        .strength-wrap { margin-top:6px; display:none; }
        .strength-bars { display:flex; gap:4px; margin-bottom:4px; }
        .strength-bar { height:3px; flex:1; border-radius:3px; background:#e2e8f0; transition:0.3s; }
        .strength-label { font-size:11px; color:#94a3b8; }

        /* Options row */
        .row-opts {
            display:flex; align-items:center;
            justify-content:space-between;
            margin-bottom:26px;
        }
        .check-label {
            display:flex; align-items:center; gap:8px;
            font-size:13px; color:#64748b; cursor:pointer;
        }
        .check-label input[type=checkbox] {
            width:16px; height:16px; accent-color:#3b82f6; cursor:pointer;
        }
        .link-blue {
            font-size:13px; color:#3b82f6; font-weight:500;
            text-decoration:none;
        }
        .link-blue:hover { text-decoration:underline; }

        /* Tombol submit */
        .btn-submit {
            width:100%; padding:15px;
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color:white; border:none; border-radius:10px;
            font-size:15px; font-weight:700; font-family:'Inter',sans-serif;
            cursor:pointer; letter-spacing:0.3px; position:relative;
            overflow:hidden; transition:0.25s;
        }
        .btn-submit::before {
            content:'';
            position:absolute; inset:0;
            background:linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
        }
        .btn-submit:hover {
            transform:translateY(-2px);
            box-shadow:0 8px 24px rgba(29,78,216,0.4);
        }
        .btn-submit:active { transform:translateY(0); }
        .btn-submit.loading .btn-text { opacity:0; }
        .btn-submit.loading::after {
            content:''; position:absolute;
            width:20px; height:20px;
            border:2px solid rgba(255,255,255,0.3); border-top-color:white;
            border-radius:50%; top:50%; left:50%;
            transform:translate(-50%,-50%);
            animation:spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform:translate(-50%,-50%) rotate(360deg); } }

        /* Footer */
        .form-foot {
            text-align:center; margin-top:24px;
            font-size:13px; color:#94a3b8;
        }
        .form-foot a { color:#3b82f6; font-weight:600; text-decoration:none; }
        .form-foot a:hover { text-decoration:underline; }
        .copyright { text-align:center; margin-top:28px; font-size:11px; color:#cbd5e1; }

        @media(max-width:768px) {
            .left { display:none; }
            .right { width:100%; padding:40px 28px; }
        }
    </style>
</head>
<body>

{{-- Panel Kiri --}}
<div class="left">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="left-inner">
        <div class="logo-wrap">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="brand-name">Tanah Merah Caffe</div>
        <div class="brand-sub">Point of Sale System</div>

        <div class="divider">
            <div class="divider-line"></div>
            <div class="divider-dot"></div>
            <div class="divider-line"></div>
        </div>

        <ul class="features">
            <li><span class="feat-icon">📦</span> Kelola produk & kategori dengan mudah</li>
            <li><span class="feat-icon">🖥️</span> Kasir digital yang cepat dan akurat</li>
            <li><span class="feat-icon">📊</span> Laporan penjualan real-time</li>
            <li><span class="feat-icon">🔔</span> Notifikasi stok menipis otomatis</li>
            <li><span class="feat-icon">🧾</span> Struk digital untuk pelanggan</li>
        </ul>

        <div class="version-badge">
            <span class="version-dot"></span>
            v2.0 · Sistem aktif & berjalan
        </div>
    </div>
</div>

{{-- Panel Kanan --}}
<div class="right">
    <div class="form-wrap">

        <div class="form-eyebrow">
            <span class="eyebrow-dot"></span>
            PORTAL KASIR
        </div>
        <div class="form-title">Masuk ke akun Anda</div>
        <div class="form-subtitle">Masukkan kredensial Anda untuk mengakses sistem POS</div>

        @if(session('status'))
            <div class="alert alert-ok">✅ {{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-err">⚠️ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="field">
                <label for="email">Alamat Email</label>
                <div class="input-box">
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required autofocus autocomplete="email">
                    <span class="input-suffix">✉️</span>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-box">
                    <input type="password" id="password" name="password"
                        placeholder="Masukkan password"
                        required autocomplete="current-password">
                    <span class="input-suffix" onclick="togglePwd('password','eye1')" id="eye1">👁</span>
                </div>
            </div>

            <div class="row-opts">
                <label class="check-label">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link-blue">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-submit" id="btnLogin">
                <span class="btn-text">Masuk ke Sistem</span>
            </button>
        </form>

        @if(Route::has('register'))
            <div class="form-foot">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        @endif

        <div class="copyright">© {{ date('Y') }} Tanah Merah Caffe · All rights reserved</div>
    </div>
</div>

<script>
function togglePwd(fieldId, eyeId) {
    const f = document.getElementById(fieldId);
    const e = document.getElementById(eyeId);
    f.type = f.type === 'password' ? 'text' : 'password';
    e.textContent = f.type === 'password' ? '👁' : '🙈';
}
document.getElementById('loginForm').addEventListener('submit', function() {
    document.getElementById('btnLogin').classList.add('loading');
});
</script>
</body>
</html>
