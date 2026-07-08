<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Tanah Merah Caffe</title>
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

        /* ══ PANEL KIRI — fixed, tidak scroll ══ */
        .left {
            width:420px;
            flex-shrink:0;
            background:#0a1628;
            position:sticky;
            top:0;
            height:100vh;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            padding:52px 44px;
            overflow:hidden;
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

        /* Logo berputar */
        .logo-wrap { position:relative; width:96px; height:96px; margin:0 auto 22px; }
        .logo-wrap::before {
            content:''; position:absolute; inset:-5px; border-radius:50%;
            background:conic-gradient(from 0deg,#1e88e5 0%,#42a5f5 30%,#0d47a1 60%,#1e88e5 100%);
            animation:spin 5s linear infinite;
        }
        .logo-wrap::after {
            content:''; position:absolute; inset:-2px;
            border-radius:50%; background:#0a1628;
        }
        @keyframes spin { to { transform:rotate(360deg); } }
        .logo-wrap img {
            position:absolute; inset:0; width:100%; height:100%;
            object-fit:cover; border-radius:50%; z-index:1;
        }

        .brand-name { font-size:17px; font-weight:800; color:#fff; letter-spacing:2px; text-transform:uppercase; margin-bottom:4px; }
        .brand-sub  { font-size:10px; color:rgba(255,255,255,0.38); letter-spacing:3px; text-transform:uppercase; margin-bottom:34px; }

        /* Garis tipis */
        .thin-line { height:1px; background:linear-gradient(90deg,transparent,rgba(255,255,255,0.12),transparent); margin-bottom:28px; }

        /* Langkah */
        .steps { list-style:none; text-align:left; }
        .steps li {
            display:flex; align-items:flex-start; gap:12px;
            padding:11px 0; border-bottom:1px solid rgba(255,255,255,0.05);
        }
        .steps li:last-child { border-bottom:none; }
        .step-num {
            width:26px; height:26px; border-radius:7px; flex-shrink:0;
            background:rgba(59,130,246,0.18); border:1px solid rgba(59,130,246,0.28);
            display:flex; align-items:center; justify-content:center;
            font-size:11px; font-weight:700; color:#60a5fa;
        }
        .step-title { font-size:12px; font-weight:600; color:rgba(255,255,255,0.78); margin-bottom:2px; }
        .step-desc  { font-size:11px; color:rgba(255,255,255,0.32); line-height:1.5; }

        .badge {
            margin-top:30px;
            display:inline-flex; align-items:center; gap:6px;
            background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.07);
            border-radius:20px; padding:5px 13px;
            font-size:10px; color:rgba(255,255,255,0.32);
        }
        .badge-dot { width:6px; height:6px; border-radius:50%; background:#22c55e; animation:pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

        /* ══ PANEL KANAN — bisa scroll ══ */
        .right {
            flex:1;
            overflow-y:auto;
            display:flex;
            align-items:flex-start;
            justify-content:center;
            padding:52px 48px;
            background:#f8fafc;
        }

        .form-card {
            width:100%;
            max-width:480px;
            background:white;
            border-radius:20px;
            padding:40px 44px;
            box-shadow:0 4px 24px rgba(0,0,0,0.06), 0 1px 4px rgba(0,0,0,0.04);
            border:1px solid rgba(0,0,0,0.05);
        }

        /* Eyebrow badge */
        .eyebrow {
            display:inline-flex; align-items:center; gap:6px;
            background:#f0fdf4; border:1px solid #bbf7d0;
            border-radius:20px; padding:4px 12px;
            font-size:10px; font-weight:700; color:#16a34a;
            letter-spacing:0.6px; text-transform:uppercase;
            margin-bottom:16px;
        }
        .eyebrow-dot { width:6px; height:6px; border-radius:50%; background:#22c55e; }

        .card-title    { font-size:22px; font-weight:800; color:#0f172a; margin-bottom:4px; }
        .card-subtitle { font-size:13px; color:#94a3b8; margin-bottom:22px; }

        /* Progress */
        .prog-wrap { display:flex; gap:5px; margin-bottom:26px; }
        .prog-bar { flex:1; height:3px; border-radius:3px; background:#e2e8f0; transition:0.4s; }
        .prog-bar.active { background:#3b82f6; }
        .prog-bar.done   { background:#22c55e; }

        /* Alert */
        .alert { display:flex; align-items:center; gap:8px; padding:11px 14px; border-radius:10px; margin-bottom:18px; font-size:12px; }
        .alert-err { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }

        /* Separator section */
        .section-sep {
            font-size:10px; font-weight:700; color:#cbd5e1;
            text-transform:uppercase; letter-spacing:1px;
            margin:20px 0 14px;
            display:flex; align-items:center; gap:10px;
        }
        .section-sep::before, .section-sep::after {
            content:''; flex:1; height:1px; background:#f1f5f9;
        }

        /* Field */
        .field { margin-bottom:14px; }
        .field label { display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:6px; }
        .input-box { position:relative; }
        .input-box input {
            width:100%; padding:12px 42px 12px 14px;
            border:1.5px solid #e2e8f0; border-radius:10px;
            font-size:13px; color:#0f172a; background:#f8fafc;
            font-family:'Inter',sans-serif; outline:none; transition:0.2s;
        }
        .input-box input:focus {
            border-color:#3b82f6; background:#fff;
            box-shadow:0 0 0 3px rgba(59,130,246,0.08);
        }
        .input-box input::placeholder { color:#cbd5e1; font-size:13px; }
        .sfx {
            position:absolute; right:12px; top:50%; transform:translateY(-50%);
            font-size:14px; cursor:pointer; color:#cbd5e1;
            user-select:none; transition:color 0.2s; line-height:1;
        }
        .sfx:hover { color:#3b82f6; }
        .field-note { font-size:11px; color:#94a3b8; margin-top:4px; }
        .field-err  { font-size:11px; color:#ef4444; margin-top:4px; }

        /* 2 col */
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; }

        /* Strength */
        .strength-wrap { margin-top:6px; }
        .sbars { display:flex; gap:3px; margin-bottom:3px; }
        .sbar  { height:3px; flex:1; border-radius:3px; background:#e2e8f0; transition:0.3s; }
        .strength-text { font-size:11px; color:#94a3b8; }

        /* Match */
        .match-msg { font-size:11px; margin-top:4px; min-height:16px; }

        /* Terms */
        .terms-box {
            background:#f8fafc; border:1px solid #e2e8f0;
            border-radius:10px; padding:13px 14px;
            margin:18px 0 20px;
        }
        .terms-check {
            display:flex; align-items:flex-start; gap:9px;
            font-size:12px; color:#64748b; line-height:1.6; cursor:pointer;
        }
        .terms-check input { margin-top:3px; accent-color:#3b82f6; width:15px; height:15px; flex-shrink:0; }
        .terms-check strong { color:#0f172a; }

        /* Tombol daftar */
        .btn-register {
            width:100%; padding:14px;
            background:linear-gradient(135deg, #16a34a, #15803d);
            color:white; border:none; border-radius:10px;
            font-size:14px; font-weight:700; font-family:'Inter',sans-serif;
            cursor:pointer; letter-spacing:0.3px;
            position:relative; overflow:hidden; transition:0.25s;
        }
        .btn-register::before {
            content:''; position:absolute; inset:0;
            background:linear-gradient(135deg,rgba(255,255,255,0.12),transparent);
        }
        .btn-register:hover:not(:disabled) {
            transform:translateY(-2px);
            box-shadow:0 8px 24px rgba(22,163,74,0.3);
        }
        .btn-register:disabled { opacity:0.55; cursor:not-allowed; }
        .btn-register.loading .btn-text { opacity:0; }
        .btn-register.loading::after {
            content:''; position:absolute;
            width:18px; height:18px;
            border:2px solid rgba(255,255,255,0.3); border-top-color:white;
            border-radius:50%; top:50%; left:50%;
            transform:translate(-50%,-50%);
            animation:btnSpin 0.7s linear infinite;
        }
        @keyframes btnSpin { to { transform:translate(-50%,-50%) rotate(360deg); } }

        .foot { text-align:center; margin-top:18px; font-size:13px; color:#94a3b8; }
        .foot a { color:#3b82f6; font-weight:600; text-decoration:none; }
        .foot a:hover { text-decoration:underline; }
        .copy { text-align:center; margin-top:14px; font-size:11px; color:#e2e8f0; }

        @media(max-width:768px) {
            .left { display:none; }
            .right { padding:28px 20px; }
            .form-card { padding:28px 24px; }
            .grid-2 { grid-template-columns:1fr; }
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
        <ul class="steps">
            <li>
                <div class="step-num">1</div>
                <div>
                    <div class="step-title">Buat akun kasir</div>
                    <div class="step-desc">Isi nama, email, dan password yang aman</div>
                </div>
            </li>
            <li>
                <div class="step-num">2</div>
                <div>
                    <div class="step-title">Masuk ke sistem</div>
                    <div class="step-desc">Login menggunakan akun yang baru dibuat</div>
                </div>
            </li>
            <li>
                <div class="step-num">3</div>
                <div>
                    <div class="step-title">Mulai beroperasi</div>
                    <div class="step-desc">Akses dashboard, produk, dan transaksi</div>
                </div>
            </li>
        </ul>
        <div class="badge">
            <span class="badge-dot"></span>
            v2.0 · Sistem aktif & berjalan
        </div>
    </div>
</div>

{{-- Panel Kanan (scrollable) --}}
<div class="right">
    <div class="form-card">

        <div class="eyebrow"><span class="eyebrow-dot"></span>BUAT AKUN BARU</div>
        <div class="card-title">Daftar sebagai Kasir</div>
        <div class="card-subtitle">Lengkapi formulir di bawah untuk membuat akun</div>

        {{-- Progress bar --}}
        <div class="prog-wrap">
            <div class="prog-bar active" id="prog1"></div>
            <div class="prog-bar" id="prog2"></div>
            <div class="prog-bar" id="prog3"></div>
        </div>

        @if($errors->any())
            <div class="alert alert-err">⚠️ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="regForm" novalidate>
            @csrf

            {{-- ── Informasi Akun ── --}}
            <div class="section-sep">Informasi Akun</div>

            {{-- Nama --}}
            <div class="field">
                <label for="name">Nama Lengkap</label>
                <div class="input-box">
                    <input type="text" id="name" name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Budi Santoso"
                        required autocomplete="name"
                        oninput="updateProgress()">
                    <span class="sfx" id="name-sfx">👤</span>
                </div>
            </div>

            {{-- Email --}}
            <div class="field">
                <label for="email">Alamat Email</label>
                <div class="input-box">
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required autocomplete="email"
                        oninput="updateProgress()">
                    <span class="sfx">✉️</span>
                </div>
            </div>

            {{-- ── Keamanan ── --}}
            <div class="section-sep">Keamanan</div>

            <div class="grid-2">
                {{-- Password --}}
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-box">
                        <input type="password" id="password" name="password"
                            placeholder="Min. 8 karakter"
                            required autocomplete="new-password"
                            oninput="checkStrength(this.value)">
                        <span class="sfx" onclick="togglePwd('password','eye1')" id="eye1">👁</span>
                    </div>
                    <div class="strength-wrap">
                        <div class="sbars">
                            <div class="sbar" id="sb1"></div>
                            <div class="sbar" id="sb2"></div>
                            <div class="sbar" id="sb3"></div>
                            <div class="sbar" id="sb4"></div>
                        </div>
                        <div class="strength-text" id="str-text">Masukkan password</div>
                    </div>
                </div>

                {{-- Konfirmasi --}}
                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-box">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password"
                            required autocomplete="new-password"
                            oninput="checkMatch()">
                        <span class="sfx" onclick="togglePwd('password_confirmation','eye2')" id="eye2">👁</span>
                    </div>
                    <div class="match-msg" id="match-msg"></div>
                </div>
            </div>

            {{-- Terms --}}
            <div class="terms-box">
                <label class="terms-check">
                    <input type="checkbox" id="agreeCheck" onchange="toggleBtn()">
                    <span>Saya menyetujui bahwa akun ini digunakan untuk keperluan operasional <strong>Tanah Merah Caffe</strong> dan tunduk pada kebijakan sistem.</span>
                </label>
            </div>

            <button type="submit" class="btn-register" id="btnReg" disabled>
                <span class="btn-text">✦ &nbsp;Buat Akun Sekarang</span>
            </button>
        </form>

        <div class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
        <div class="copy">© {{ date('Y') }} Tanah Merah Caffe · All rights reserved</div>

    </div>
</div>

<script>
function togglePwd(id, eyeId) {
    const f = document.getElementById(id);
    const e = document.getElementById(eyeId);
    f.type = f.type === 'password' ? 'text' : 'password';
    e.textContent = f.type === 'password' ? '👁' : '🙈';
}

function checkStrength(val) {
    const bars  = ['sb1','sb2','sb3','sb4'].map(id => document.getElementById(id));
    const label = document.getElementById('str-text');
    bars.forEach(b => b.style.background = '#e2e8f0');

    let score = 0;
    if (val.length >= 8)            score++;
    if (/[A-Z]/.test(val))          score++;
    if (/[0-9]/.test(val))          score++;
    if (/[^A-Za-z0-9]/.test(val))   score++;

    const clr = ['#ef4444','#f97316','#eab308','#22c55e'];
    const lbl = ['Lemah','Cukup','Kuat','Sangat Kuat'];
    if (val.length > 0) {
        for (let i = 0; i < score; i++) bars[i].style.background = clr[score-1];
        label.textContent = lbl[score-1];
        label.style.color = clr[score-1];
    } else {
        label.textContent = 'Masukkan password';
        label.style.color = '#94a3b8';
    }
    checkMatch();
    updateProgress();
}

function checkMatch() {
    const p1  = document.getElementById('password').value;
    const p2  = document.getElementById('password_confirmation').value;
    const msg = document.getElementById('match-msg');
    if (!p2) { msg.textContent = ''; return; }
    if (p1 === p2) {
        msg.textContent = '✓ Password cocok';
        msg.style.color = '#22c55e';
    } else {
        msg.textContent = '✗ Tidak cocok';
        msg.style.color = '#ef4444';
    }
}

function updateProgress() {
    const name  = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const pwd   = document.getElementById('password').value;
    const agree = document.getElementById('agreeCheck').checked;

    const p1 = document.getElementById('prog1');
    const p2 = document.getElementById('prog2');
    const p3 = document.getElementById('prog3');

    p1.className = 'prog-bar ' + (name && email ? 'done' : 'active');
    p2.className = 'prog-bar ' + (pwd.length >= 8 ? 'done' : pwd ? 'active' : '');
    p3.className = 'prog-bar ' + (agree ? 'done' : '');
}

function toggleBtn() {
    document.getElementById('btnReg').disabled = !document.getElementById('agreeCheck').checked;
    updateProgress();
}

document.getElementById('regForm').addEventListener('submit', function(e) {
    const p1 = document.getElementById('password').value;
    const p2 = document.getElementById('password_confirmation').value;
    if (p1 !== p2) { e.preventDefault(); return; }
    document.getElementById('btnReg').classList.add('loading');
});
</script>
</body>
</html>
