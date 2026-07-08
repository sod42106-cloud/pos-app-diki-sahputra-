<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — Tanah Merah Caffe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { height:100%; }
        body {
            font-family:'Inter',sans-serif;
            height:100%;
            display:flex;
            background:#f8fafc;
        }

        /* ══ PANEL KIRI ══ */
        .left {
            width:420px; flex-shrink:0;
            background:#0a1628;
            position:sticky; top:0; height:100vh;
            display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            padding:52px 44px; overflow:hidden;
        }

        .orb { position:absolute; border-radius:50%; filter:blur(90px); pointer-events:none; }
        .orb-1 { width:380px; height:380px; background:rgba(21,101,192,0.3);  top:-100px; left:-100px; }
        .orb-2 { width:300px; height:300px; background:rgba(13,45,130,0.35);  bottom:-80px; right:-80px; }
        .orb-3 { width:200px; height:200px; background:rgba(30,136,229,0.15); top:50%; left:50%; transform:translate(-50%,-50%); }
        .left::before {
            content:''; position:absolute; inset:0;
            background-image:radial-gradient(rgba(255,255,255,0.035) 1px, transparent 1px);
            background-size:26px 26px;
        }

        .left-inner { position:relative; z-index:1; width:100%; text-align:center; }

        .logo-wrap { position:relative; width:96px; height:96px; margin:0 auto 22px; }
        .logo-wrap::before {
            content:''; position:absolute; inset:-5px; border-radius:50%;
            background:conic-gradient(from 0deg,#1e88e5 0%,#42a5f5 30%,#0d47a1 60%,#1e88e5 100%);
            animation:spinRing 5s linear infinite;
        }
        .logo-wrap::after {
            content:''; position:absolute; inset:-2px;
            border-radius:50%; background:#0a1628;
        }
        @keyframes spinRing { to { transform:rotate(360deg); } }
        .logo-wrap img {
            position:absolute; inset:0; width:100%; height:100%;
            object-fit:cover; border-radius:50%; z-index:1;
        }

        .brand-name { font-size:17px; font-weight:800; color:#fff; letter-spacing:2px; text-transform:uppercase; margin-bottom:4px; }
        .brand-sub  { font-size:10px; color:rgba(255,255,255,0.38); letter-spacing:3px; text-transform:uppercase; margin-bottom:36px; }

        .thin-line { height:1px; background:linear-gradient(90deg,transparent,rgba(255,255,255,0.12),transparent); margin-bottom:32px; }

        /* Info box di panel kiri */
        .info-box {
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:14px; padding:20px;
            text-align:left; margin-bottom:24px;
        }
        .info-box-title {
            font-size:12px; font-weight:700; color:rgba(255,255,255,0.7);
            margin-bottom:14px; display:flex; align-items:center; gap:8px;
        }
        .info-step {
            display:flex; align-items:flex-start; gap:10px;
            margin-bottom:12px;
        }
        .info-step:last-child { margin-bottom:0; }
        .info-num {
            width:20px; height:20px; border-radius:6px; flex-shrink:0;
            background:rgba(59,130,246,0.2); border:1px solid rgba(59,130,246,0.3);
            display:flex; align-items:center; justify-content:center;
            font-size:10px; font-weight:700; color:#60a5fa;
        }
        .info-txt { font-size:11px; color:rgba(255,255,255,0.45); line-height:1.5; padding-top:1px; }

        .security-note {
            display:flex; align-items:center; gap:8px;
            background:rgba(34,197,94,0.08); border:1px solid rgba(34,197,94,0.15);
            border-radius:10px; padding:11px 13px;
            font-size:11px; color:rgba(255,255,255,0.45);
        }
        .security-icon { font-size:16px; flex-shrink:0; }

        .badge {
            margin-top:24px;
            display:inline-flex; align-items:center; gap:6px;
            background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.07);
            border-radius:20px; padding:5px 13px;
            font-size:10px; color:rgba(255,255,255,0.32);
        }
        .badge-dot { width:6px; height:6px; border-radius:50%; background:#22c55e; animation:pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

        /* ══ PANEL KANAN ══ */
        .right {
            flex:1; overflow-y:auto;
            display:flex; align-items:center; justify-content:center;
            padding:52px 48px; background:#f8fafc;
            min-height:100vh;
        }

        .form-card {
            width:100%; max-width:440px;
            background:white; border-radius:20px;
            padding:40px 44px;
            box-shadow:0 4px 24px rgba(0,0,0,0.06), 0 1px 4px rgba(0,0,0,0.04);
            border:1px solid rgba(0,0,0,0.05);
        }

        /* Icon besar di atas */
        .lock-icon-wrap {
            width:64px; height:64px; border-radius:18px;
            background:linear-gradient(135deg,#eff6ff,#dbeafe);
            border:1px solid #bfdbfe;
            display:flex; align-items:center; justify-content:center;
            font-size:28px; margin-bottom:22px;
        }

        .eyebrow {
            display:inline-flex; align-items:center; gap:6px;
            background:#eff6ff; border:1px solid #bfdbfe;
            border-radius:20px; padding:4px 12px;
            font-size:10px; font-weight:700; color:#1d4ed8;
            letter-spacing:0.6px; text-transform:uppercase;
            margin-bottom:14px;
        }
        .eyebrow-dot { width:6px; height:6px; border-radius:50%; background:#3b82f6; }

        .card-title    { font-size:22px; font-weight:800; color:#0f172a; margin-bottom:6px; }
        .card-subtitle { font-size:13px; color:#94a3b8; margin-bottom:28px; line-height:1.6; }

        /* Alert sukses */
        .alert-ok {
            display:flex; align-items:flex-start; gap:10px;
            padding:13px 14px; border-radius:10px; margin-bottom:22px;
            font-size:13px; background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d;
            line-height:1.5;
        }
        .alert-ok .alert-icon { font-size:16px; flex-shrink:0; margin-top:1px; }

        .alert-err {
            display:flex; align-items:center; gap:10px;
            padding:12px 14px; border-radius:10px; margin-bottom:18px;
            font-size:12px; background:#fef2f2; border:1px solid #fecaca; color:#b91c1c;
        }

        /* Field */
        .field { margin-bottom:18px; }
        .field label {
            display:block; font-size:12px; font-weight:600;
            color:#374151; margin-bottom:7px;
        }
        .input-box { position:relative; }
        .input-box input {
            width:100%; padding:13px 44px 13px 14px;
            border:1.5px solid #e2e8f0; border-radius:10px;
            font-size:14px; color:#0f172a; background:#f8fafc;
            font-family:'Inter',sans-serif; outline:none; transition:0.2s;
        }
        .input-box input:focus {
            border-color:#3b82f6; background:#fff;
            box-shadow:0 0 0 3px rgba(59,130,246,0.08);
        }
        .input-box input::placeholder { color:#cbd5e1; }
        .sfx {
            position:absolute; right:13px; top:50%; transform:translateY(-50%);
            font-size:16px; color:#cbd5e1; pointer-events:none;
        }
        .field-note { font-size:11px; color:#94a3b8; margin-top:5px; }

        /* Tombol */
        .btn-reset {
            width:100%; padding:14px;
            background:linear-gradient(135deg,#1d4ed8,#1e40af);
            color:white; border:none; border-radius:10px;
            font-size:14px; font-weight:700; font-family:'Inter',sans-serif;
            cursor:pointer; letter-spacing:0.3px;
            position:relative; overflow:hidden; transition:0.25s;
        }
        .btn-reset::before {
            content:''; position:absolute; inset:0;
            background:linear-gradient(135deg,rgba(255,255,255,0.1),transparent);
        }
        .btn-reset:hover {
            transform:translateY(-2px);
            box-shadow:0 8px 24px rgba(29,78,216,0.3);
        }
        .btn-reset:active { transform:translateY(0); }
        .btn-reset.loading .btn-text { opacity:0; }
        .btn-reset.loading::after {
            content:''; position:absolute;
            width:18px; height:18px;
            border:2px solid rgba(255,255,255,0.3); border-top-color:white;
            border-radius:50%; top:50%; left:50%;
            transform:translate(-50%,-50%);
            animation:btnSpin 0.7s linear infinite;
        }
        @keyframes btnSpin { to { transform:translate(-50%,-50%) rotate(360deg); } }

        /* Divider */
        .or-row { display:flex; align-items:center; gap:12px; margin:20px 0; }
        .or-line { flex:1; height:1px; background:#f1f5f9; }
        .or-text  { font-size:11px; color:#cbd5e1; }

        /* Kembali ke login */
        .back-btn {
            display:flex; align-items:center; justify-content:center; gap:7px;
            width:100%; padding:12px;
            border:1.5px solid #e2e8f0; border-radius:10px;
            font-size:13px; font-weight:600; color:#64748b;
            background:white; cursor:pointer; text-decoration:none;
            transition:0.2s; font-family:'Inter',sans-serif;
        }
        .back-btn:hover { border-color:#3b82f6; color:#3b82f6; background:#f8faff; }

        .copy { text-align:center; margin-top:22px; font-size:11px; color:#e2e8f0; }

        @media(max-width:768px) {
            .left { display:none; }
            .right { padding:28px 20px; }
            .form-card { padding:28px 24px; }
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
            <img src="{{ asset('images/logo.png') }}" alt="Logo Tanah Merah Caffe">
        </div>
        <div class="brand-name">Tanah Merah Caffe</div>
        <div class="brand-sub">Point of Sale System</div>
        <div class="thin-line"></div>

        <div class="info-box">
            <div class="info-box-title">🔐 Cara reset password</div>
            <div class="info-step">
                <div class="info-num">1</div>
                <div class="info-txt">Masukkan email yang terdaftar di sistem</div>
            </div>
            <div class="info-step">
                <div class="info-num">2</div>
                <div class="info-txt">Cek inbox email kamu untuk link reset</div>
            </div>
            <div class="info-step">
                <div class="info-num">3</div>
                <div class="info-txt">Klik link dan buat password baru yang aman</div>
            </div>
        </div>

        <div class="security-note">
            <span class="security-icon">🛡️</span>
            Link reset hanya berlaku selama <strong style="color:rgba(255,255,255,0.6)">60 menit</strong> dan hanya bisa digunakan sekali
        </div>

        <div class="badge">
            <span class="badge-dot"></span>
            v2.0 · Sistem aktif & berjalan
        </div>
    </div>
</div>

{{-- Panel Kanan --}}
<div class="right">
    <div class="form-card">

        <div class="lock-icon-wrap">🔑</div>

        <div class="eyebrow"><span class="eyebrow-dot"></span>RESET PASSWORD</div>
        <div class="card-title">Lupa Password?</div>
        <div class="card-subtitle">
            Masukkan alamat email akun kamu. Kami akan mengirimkan link untuk membuat password baru.
        </div>

        {{-- Status sukses --}}
        @if (session('status'))
            <div class="alert-ok">
                <span class="alert-icon">✅</span>
                <span>{{ session('status') }} Silakan cek inbox atau folder spam email kamu.</span>
            </div>
        @endif

        {{-- Error --}}
        @if ($errors->any())
            <div class="alert-err">⚠️ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" id="resetForm">
            @csrf

            <div class="field">
                <label for="email">Alamat Email</label>
                <div class="input-box">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autofocus
                        autocomplete="email"
                    >
                    <span class="sfx">✉️</span>
                </div>
                <div class="field-note">Gunakan email yang kamu daftarkan ke sistem</div>
            </div>

            <button type="submit" class="btn-reset" id="btnReset">
                <span class="btn-text">📨 &nbsp;Kirim Link Reset</span>
            </button>
        </form>

        <div class="or-row">
            <div class="or-line"></div>
            <div class="or-text">atau</div>
            <div class="or-line"></div>
        </div>

        <a href="{{ route('login') }}" class="back-btn">
            ← Kembali ke halaman login
        </a>

        <div class="copy">© {{ date('Y') }} Tanah Merah Caffe · All rights reserved</div>
    </div>
</div>

<script>
document.getElementById('resetForm').addEventListener('submit', function () {
    const btn = document.getElementById('btnReset');
    btn.classList.add('loading');
    btn.disabled = true;
});
</script>
</body>
</html>
