<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS') — Tanah Merah Caffe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --bg-main: #f0f2f7;
            --bg-card: #ffffff;
            --bg-soft: #f8fafc;
            --bg-hover: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: #f1f5f9;
            --border-input: #e2e8f0;
            --shadow-card: 0 2px 8px rgba(0,0,0,0.06);
        }

        [data-theme="dark"] {
            --bg-main: #0f1419;
            --bg-card: #1a2129;
            --bg-soft: #232b35;
            --bg-hover: #2a3441;
            --text-primary: #e8eaed;
            --text-secondary: #9aa5b1;
            --text-muted: #6b7785;
            --border-color: #2a3441;
            --border-input: #2f3947;
            --shadow-card: 0 2px 12px rgba(0,0,0,0.3);
        }

        body {
            font-family:'Inter',sans-serif; display:flex;
            background:var(--bg-main); min-height:100vh;
            transition: background .25s ease;
        }

        /* ══ SIDEBAR — identik dengan dashboard ══ */
        .sidebar {
            width:260px; height:100vh;
            background:linear-gradient(160deg,#1565c0 0%,#0a3880 60%,#072d6b 100%);
            position:fixed; left:0; top:0; z-index:100;
            display:flex; flex-direction:column; overflow:hidden;
        }

        /* Logo */
        .sidebar-logo {
            flex-shrink:0; text-align:center;
            padding:26px 20px 0;
        }
        .sidebar-logo::after {
            content:''; display:block; height:1px;
            background:linear-gradient(90deg,transparent,rgba(255,255,255,0.15),transparent);
            margin-top:18px;
        }

        .logo-ring {
            position:relative; width:82px; height:82px;
            margin:0 auto 14px;
        }
        .logo-ring::before {
            content:''; position:absolute; inset:-4px; border-radius:50%;
            background:conic-gradient(from 0deg,#42a5f5 0%,#1e88e5 30%,#0d47a1 60%,#42a5f5 100%);
            animation:spinRing 5s linear infinite;
        }
        .logo-ring::after {
            content:''; position:absolute; inset:-1px;
            border-radius:50%;
            background:linear-gradient(160deg,#1565c0,#072d6b);
        }
        @keyframes spinRing { to { transform:rotate(360deg); } }
        .logo-ring img {
            position:absolute; inset:0; width:100%; height:100%;
            object-fit:cover; border-radius:50%; z-index:1;
            border:2px solid rgba(255,255,255,0.85);
        }

        .sidebar-logo h2 {
            font-size:13px; font-weight:800; color:white;
            letter-spacing:1.5px; text-transform:uppercase; margin-bottom:4px;
        }
        .sidebar-logo p {
            font-size:9px; color:rgba(255,255,255,0.45);
            letter-spacing:2px; text-transform:uppercase; margin-bottom:0;
        }

        /* Menu scroll area */
        .sidebar-menu {
            flex:1; overflow-y:auto;
            padding:8px 14px 10px;
            scrollbar-width:thin;
            scrollbar-color:rgba(255,255,255,0.1) transparent;
        }
        .sidebar-menu::-webkit-scrollbar { width:3px; }
        .sidebar-menu::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.1); border-radius:3px; }

        .menu-label {
            font-size:9px; font-weight:700;
            color:rgba(255,255,255,0.35);
            text-transform:uppercase; letter-spacing:1.5px;
            padding:0 10px; margin:14px 0 6px;
        }

        .menu-link {
            display:flex; align-items:center; gap:11px;
            color:rgba(255,255,255,0.72); text-decoration:none;
            padding:10px 12px; border-radius:10px; margin-bottom:2px;
            font-size:13.5px; font-weight:500; transition:0.2s;
        }
        .menu-link:hover { background:rgba(255,255,255,0.1); color:white; }
        .menu-link.active {
            background:rgba(255,255,255,0.18); color:white; font-weight:700;
            box-shadow:inset 0 0 0 1px rgba(255,255,255,0.12);
        }

        /* Icon kotak SVG — identik dashboard */
        .menu-icon {
            width:32px; height:32px; border-radius:8px;
            background:rgba(255,255,255,0.1);
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0; transition:0.2s;
        }
        .menu-link:hover .menu-icon,
        .menu-link.active .menu-icon { background:rgba(255,255,255,0.2); }
        .menu-icon svg {
            width:16px; height:16px;
            fill:none; stroke:white;
            stroke-width:2; stroke-linecap:round; stroke-linejoin:round;
        }

        /* Footer logout */
        .sidebar-footer {
            flex-shrink:0; padding:12px 14px 16px;
            border-top:1px solid rgba(255,255,255,0.08);
        }
        .logout-btn {
            display:flex; align-items:center; gap:11px;
            width:100%; border:none;
            background:rgba(220,53,69,0.75);
            color:white; padding:11px 12px; border-radius:10px;
            cursor:pointer; font-size:13.5px; font-weight:600;
            font-family:'Inter',sans-serif; transition:0.2s; text-align:left;
        }
        .logout-btn:hover { background:#dc3545; }
        .logout-icon {
            width:32px; height:32px; border-radius:8px;
            background:rgba(255,255,255,0.15);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .logout-icon svg {
            width:16px; height:16px;
            fill:none; stroke:white;
            stroke-width:2; stroke-linecap:round; stroke-linejoin:round;
        }

        /* ══ MAIN CONTENT ══ */
        .main-content {
            margin-left:260px; width:calc(100% - 260px);
            display:flex; flex-direction:column; min-height:100vh;
        }

        /* Topbar */
        .topbar {
            background:var(--bg-card); padding:14px 28px;
            display:flex; align-items:center; gap:16px;
            box-shadow:0 1px 4px rgba(0,0,0,0.06);
            position:sticky; top:0; z-index:99; flex-shrink:0;
            transition: background .25s ease;
        }
        .topbar-title { font-size:16px; font-weight:700; color:var(--text-primary); }
        .topbar-right { display:flex; align-items:center; gap:10px; margin-left:auto; }
        .topbar-avatar {
            width:36px; height:36px; border-radius:50%;
            background:linear-gradient(135deg,#1565c0,#0a3880);
            display:flex; align-items:center; justify-content:center;
            color:white; font-weight:700; font-size:14px; border:2px solid #e0e8ff;
        }
        .topbar-name { font-size:13px; font-weight:600; color:var(--text-primary); }

        /* Theme toggle button */
        .theme-toggle {
            width:38px; height:38px; border-radius:10px; border:none;
            background:var(--bg-soft); cursor:pointer; font-size:17px;
            display:flex; align-items:center; justify-content:center;
            transition:.2s; color:var(--text-primary);
        }
        .theme-toggle:hover { background:var(--bg-hover); }

        /* Page body */
        .page-body { padding:26px 28px; flex:1; }

        /* Flash */
        .flash {
            display:flex; align-items:center; gap:8px;
            padding:12px 16px; border-radius:10px; margin-bottom:18px;
            font-size:13px; font-weight:500;
        }
        .flash-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
        .flash-error   { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
        [data-theme="dark"] .flash-success { background:rgba(34,197,94,0.1); border-color:rgba(34,197,94,0.3); color:#4ade80; }
        [data-theme="dark"] .flash-error   { background:rgba(239,68,68,0.1); border-color:rgba(239,68,68,0.3); color:#f87171; }

        /* ══ KOMPONEN BERSAMA ══ */
        .panel {
            background:var(--bg-card); border-radius:14px;
            padding:22px 24px; box-shadow:var(--shadow-card);
            transition: background .25s ease;
        }
        .tbl { width:100%; border-collapse:collapse; }
        .tbl th {
            text-align:left; font-size:11px; color:var(--text-muted);
            text-transform:uppercase; letter-spacing:0.6px; font-weight:600;
            padding:0 14px 12px; border-bottom:1.5px solid var(--border-color);
        }
        .tbl td {
            padding:13px 14px; font-size:13px;
            border-bottom:1px solid var(--border-color); color:var(--text-secondary); vertical-align:middle;
        }
        .tbl tr:last-child td { border-bottom:none; }
        .tbl tbody tr:hover td { background:var(--bg-hover); }
        .btn {
            display:inline-flex; align-items:center; gap:6px;
            padding:9px 16px; border-radius:9px; border:none;
            font-size:12px; font-weight:600; cursor:pointer;
            text-decoration:none; transition:0.2s; font-family:'Inter',sans-serif;
        }
        .btn:hover { transform:translateY(-1px); opacity:0.92; }
        .btn-primary   { background:#1d4ed8; color:white; }
        .btn-success   { background:#16a34a; color:white; }
        .btn-warning   { background:#d97706; color:white; }
        .btn-danger    { background:#dc2626; color:white; }
        .btn-secondary { background:#64748b; color:white; }
        .badge {
            display:inline-flex; align-items:center; gap:4px;
            padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600;
        }
        .badge-success { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; }
        .badge-warning { background:#fefce8; color:#854d0e; border:1px solid #fde68a; }
        .badge-danger  { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; }
        [data-theme="dark"] .badge-success { background:rgba(34,197,94,0.12); color:#4ade80; border-color:rgba(34,197,94,0.3); }
        [data-theme="dark"] .badge-warning { background:rgba(234,179,8,0.12); color:#facc15; border-color:rgba(234,179,8,0.3); }
        [data-theme="dark"] .badge-danger  { background:rgba(239,68,68,0.12); color:#f87171; border-color:rgba(239,68,68,0.3); }
        .form-group { margin-bottom:16px; }
        .form-label { display:block; font-size:12px; font-weight:600; color:var(--text-secondary); margin-bottom:7px; }
        .form-control {
            width:100%; padding:11px 14px;
            border:1.5px solid var(--border-input); border-radius:10px;
            font-size:13px; color:var(--text-primary); outline:none; transition:0.2s;
            background:var(--bg-soft); font-family:'Inter',sans-serif;
        }
        .form-control:focus { border-color:#1d4ed8; background:var(--bg-card); box-shadow:0 0 0 3px rgba(29,78,216,0.08); }
        .form-error { font-size:11px; color:#dc2626; margin-top:4px; }
    </style>
    <script>
        // Apply theme SEBELUM render untuk hindari flash putih
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    @stack('styles')
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<div class="sidebar">

    <div class="sidebar-logo">
        <div class="logo-ring">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <h2>Tanah Merah Caffe</h2>
        <p>Point of Sale</p>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Main Menu</div>

        <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            </span>
            Dashboard
        </a>

        <a href="{{ route('categories.index') }}" class="menu-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
            </span>
            Kategori
        </a>

        <a href="{{ route('products.index') }}" class="menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24"><path d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1z"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
            </span>
            Produk
        </a>

        <a href="{{ route('transactions.index') }}" class="menu-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
            </span>
            Transaksi
        </a>

        <a href="{{ route('laporan.index') }}" class="menu-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
            </span>
            Laporan
        </a>

        <div class="menu-label">Akun</div>

        <a href="{{ route('settings.index') }}" class="menu-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
            </span>
            Pengaturan
        </a>

        <a href="{{ route('profile.edit') }}" class="menu-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            </span>
            Profile
        </a>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <span class="logout-icon">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </span>
                Logout
            </button>
        </form>
    </div>
</div>

<!-- ══ MAIN CONTENT ══ -->
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title','Dashboard')</div>
        <div class="topbar-right">
            {{-- Toggle Dark/Light Mode --}}
            <button class="theme-toggle" id="themeToggleBtn" onclick="toggleTheme()" title="Ganti tema">
                <span id="themeIcon">🌙</span>
            </button>

            @php
                $uPhoto    = Auth::user()->photo ?? null;
                $uPhotoUrl = $uPhoto ? asset('uploads/profiles/'.$uPhoto).'?v='.Auth::user()->updated_at->timestamp : null;
                $uInitial  = strtoupper(substr(Auth::user()->name ?? 'A', 0, 1));
            @endphp
            <a href="{{ route('profile.edit') }}"
               style="display:flex;align-items:center;gap:10px;text-decoration:none;padding:4px 10px;border-radius:10px;transition:.2s"
               onmouseover="this.style.background='#f0f2f7'" onmouseout="this.style.background='transparent'">

                <div class="topbar-avatar" id="topbarAvatar"
                     style="{{ $uPhotoUrl ? 'padding:0;overflow:hidden;' : '' }}">
                    @if($uPhotoUrl)
                        <img src="{{ $uPhotoUrl }}"
                             style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block"
                             onerror="this.parentElement.innerHTML='<span style=\'font-size:14px;font-weight:700;color:white\'>{{ $uInitial }}</span>';this.parentElement.style.padding=''">
                    @else
                        {{ $uInitial }}
                    @endif
                </div>

                <div>
                    <div class="topbar-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div style="font-size:10px;color:#94a3b8;margin-top:1px">{{ ucfirst(Auth::user()->role ?? 'Admin') }}</div>
                </div>
            </a>

            {{-- Tombol Notifikasi --}}
            <div style="position:relative">
                <button id="notifBtn" onclick="toggleNotif()"
                    style="width:40px;height:40px;border-radius:10px;border:none;background:#f0f2f7;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;transition:.2s;position:relative"
                    onmouseover="this.style.background='#e3eafc'" onmouseout="this.style.background='#f0f2f7'">
                    🔔
                    <span id="notifBadge" style="display:none;position:absolute;top:6px;right:6px;width:9px;height:9px;background:#dc2626;border-radius:50%;border:2px solid white"></span>
                </button>

                {{-- Dropdown --}}
                <div id="notifDropdown" style="display:none;position:absolute;top:calc(100% + 8px);right:0;width:320px;background:white;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.14);z-index:999;border:1px solid #e8ecf5;overflow:hidden">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px 10px;border-bottom:1px solid #f0f2f7">
                        <span style="font-size:14px;font-weight:700;color:#1a1f36">🔔 Notifikasi</span>
                        <div style="display:flex;align-items:center;gap:8px">
                            {{-- Toggle suara --}}
                            <button id="soundToggle" onclick="toggleSound(event)"
                                title="Toggle suara notifikasi"
                                style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:7px;padding:3px 8px;font-size:12px;cursor:pointer;color:#15803d;font-weight:600">
                                🔊 Suara ON
                            </button>
                            <span id="notifCountChip" style="background:#dc3545;color:white;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px">0</span>
                        </div>
                    </div>
                    <div id="notifList" style="max-height:340px;overflow-y:auto">
                        <div style="padding:20px;text-align:center;color:#aaa;font-size:13px">Memuat...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        @if(session('success'))
            <div class="flash flash-success">{!! session('success') !!}</div>
        @endif
        @if(session('error'))
            <div class="flash flash-error">❌ {{ session('error') }}</div>
        @endif

        {{-- Notif Pesanan Lunas --}}
        @if(session('notif_lunas'))
        @php $nl = session('notif_lunas'); @endphp
        <div id="notifLunasAlert" style="
            position:relative; overflow:hidden;
            display:flex; align-items:stretch;
            border-radius:14px; margin-bottom:20px;
            box-shadow:0 4px 24px rgba(22,163,74,0.25);
            animation:slideDown .4s cubic-bezier(.34,1.56,.64,1);
            background:linear-gradient(135deg,#16a34a,#15803d);
            border:1px solid #4ade80;
        ">
            <div style="position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,0.06) 1px,transparent 1px);background-size:18px 18px;pointer-events:none"></div>

            {{-- Icon --}}
            <div style="display:flex;align-items:center;justify-content:center;padding:0 20px;font-size:40px;flex-shrink:0;position:relative;z-index:1;border-right:1px solid rgba(255,255,255,0.15)">
                ✅
            </div>

            {{-- Konten --}}
            <div style="flex:1;padding:16px 18px;position:relative;z-index:1">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                    <div style="font-size:15px;font-weight:800;color:white">Pembayaran Berhasil!</div>
                    <span style="background:rgba(255,255,255,0.2);border-radius:20px;padding:2px 10px;font-size:10px;font-weight:700;color:white;letter-spacing:.5px">LUNAS</span>
                </div>
                <div style="font-size:13px;color:rgba(255,255,255,0.9);line-height:1.6;margin-bottom:10px">
                    Transaksi <strong>{{ $nl['invoice'] }}</strong> senilai
                    <strong>Rp {{ number_format($nl['total'], 0, ',', '.') }}</strong>
                    via {{ strtoupper($nl['metode']) }} sudah lunas.
                    @if($nl['kembalian'] > 0)
                    Kembalian: <strong>Rp {{ number_format($nl['kembalian'], 0, ',', '.') }}</strong>
                    @endif
                </div>
                <div style="display:flex;gap:8px">
                    <a href="{{ route('transactions.receipt', $nl['id']) }}"
                        style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;background:white;color:#15803d;transition:.2s"
                        onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='white'">
                        🧾 Cetak Struk
                    </a>
                    <a href="{{ route('transactions.index') }}"
                        style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3)">
                        📋 Lihat Semua Transaksi
                    </a>
                </div>
            </div>

            {{-- Tutup --}}
            <div style="padding:12px 14px 0;position:relative;z-index:1;flex-shrink:0">
                <button onclick="document.getElementById('notifLunasAlert').style.animation='fadeOut .3s ease forwards';setTimeout(()=>document.getElementById('notifLunasAlert').remove(),300)"
                    style="width:26px;height:26px;border-radius:50%;border:1px solid rgba(255,255,255,0.3);background:rgba(255,255,255,0.15);cursor:pointer;font-size:14px;color:white;display:flex;align-items:center;justify-content:center;line-height:1">
                    ×
                </button>
            </div>
        </div>

        {{-- Suara lunas - melodi sukses --}}
        <script>
        window.addEventListener('load', function() {
            if (localStorage.getItem('notifSound') === 'off') return;
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                // Melodi sukses: do-mi-sol-do naik kemudian do tinggi panjang
                const notes = [
                    {f:523, t:0,    d:0.15},  // C5
                    {f:659, t:0.15, d:0.15},  // E5
                    {f:784, t:0.30, d:0.15},  // G5
                    {f:1047,t:0.45, d:0.5 },  // C6 panjang
                ];
                notes.forEach(function(n) {
                    const o = ctx.createOscillator();
                    const g = ctx.createGain();
                    o.connect(g); g.connect(ctx.destination);
                    o.type = 'sine'; o.frequency.value = n.f;
                    g.gain.setValueAtTime(0, ctx.currentTime + n.t);
                    g.gain.linearRampToValueAtTime(0.35, ctx.currentTime + n.t + 0.02);
                    g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + n.t + n.d);
                    o.start(ctx.currentTime + n.t);
                    o.stop(ctx.currentTime + n.t + n.d + 0.01);
                });
            } catch(e) {}
        });
        </script>
        @endif

        {{-- Notifikasi Stok --}}
        @if(session('notif_stok'))
        @php $ns = session('notif_stok'); @endphp

        @php
            $cfg = match($ns['type']) {
                'restock' => [
                    'bg'     => 'linear-gradient(135deg,#1d4ed8,#1e40af)',
                    'border' => '#3b82f6',
                    'clr'    => 'white',
                    'subclr' => 'rgba(255,255,255,0.75)',
                    'btnbg'  => 'rgba(255,255,255,0.2)',
                    'btnclr' => 'white',
                    'dot'    => '#60a5fa',
                ],
                'danger' => [
                    'bg'     => 'linear-gradient(135deg,#dc2626,#b91c1c)',
                    'border' => '#f87171',
                    'clr'    => 'white',
                    'subclr' => 'rgba(255,255,255,0.75)',
                    'btnbg'  => 'rgba(255,255,255,0.2)',
                    'btnclr' => 'white',
                    'dot'    => '#fca5a5',
                ],
                'warning' => [
                    'bg'     => 'linear-gradient(135deg,#d97706,#b45309)',
                    'border' => '#fbbf24',
                    'clr'    => 'white',
                    'subclr' => 'rgba(255,255,255,0.75)',
                    'btnbg'  => 'rgba(255,255,255,0.2)',
                    'btnclr' => 'white',
                    'dot'    => '#fde68a',
                ],
                'success' => [
                    'bg'     => 'linear-gradient(135deg,#16a34a,#15803d)',
                    'border' => '#4ade80',
                    'clr'    => 'white',
                    'subclr' => 'rgba(255,255,255,0.75)',
                    'btnbg'  => 'rgba(255,255,255,0.2)',
                    'btnclr' => 'white',
                    'dot'    => '#86efac',
                ],
                default => [
                    'bg'     => '#f0f2f7',
                    'border' => '#e2e8f0',
                    'clr'    => '#374151',
                    'subclr' => '#6b7280',
                    'btnbg'  => '#e2e8f0',
                    'btnclr' => '#374151',
                    'dot'    => '#9ca3af',
                ],
            };
        @endphp

        <div id="notifStokAlert" style="
            position:relative; overflow:hidden;
            display:flex; align-items:stretch; gap:0;
            border-radius:14px; margin-bottom:20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            animation: slideDown .35s cubic-bezier(.34,1.56,.64,1);
            background: {{ $cfg['bg'] }};
            border: 1px solid {{ $cfg['border'] }};
        ">
            {{-- Dots dekoratif bg --}}
            <div style="position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,0.06) 1px,transparent 1px);background-size:18px 18px;pointer-events:none"></div>

            {{-- Icon panel kiri --}}
            <div style="display:flex;align-items:center;justify-content:center;padding:0 20px;font-size:36px;flex-shrink:0;position:relative;z-index:1;border-right:1px solid rgba(255,255,255,0.15)">
                {{ $ns['icon'] }}
            </div>

            {{-- Konten --}}
            <div style="flex:1;padding:16px 18px;position:relative;z-index:1">

                {{-- Judul --}}
                <div style="font-size:15px;font-weight:800;color:{{ $cfg['clr'] }};margin-bottom:5px;display:flex;align-items:center;gap:8px">
                    {{ $ns['judul'] }}
                    @if($ns['type'] === 'restock')
                        <span style="background:rgba(255,255,255,0.2);border-radius:20px;padding:2px 10px;font-size:10px;font-weight:700;letter-spacing:.5px">RESTOCK</span>
                    @elseif($ns['type'] === 'danger')
                        <span style="background:rgba(255,255,255,0.2);border-radius:20px;padding:2px 10px;font-size:10px;font-weight:700;letter-spacing:.5px">KRITIS</span>
                    @elseif($ns['type'] === 'warning')
                        <span style="background:rgba(255,255,255,0.2);border-radius:20px;padding:2px 10px;font-size:10px;font-weight:700;letter-spacing:.5px">PERINGATAN</span>
                    @endif
                </div>

                {{-- Pesan --}}
                <div style="font-size:13px;color:{{ $cfg['clr'] }};opacity:.9;line-height:1.6">
                    {!! $ns['pesan'] !!}
                </div>

                {{-- Sub info --}}
                @if(isset($ns['sub']))
                <div style="margin-top:6px;font-size:12px;font-weight:600;color:{{ $cfg['subclr'] }};display:flex;align-items:center;gap:5px">
                    <span style="width:6px;height:6px;border-radius:50%;background:{{ $cfg['dot'] }};flex-shrink:0;display:inline-block"></span>
                    {{ $ns['sub'] }}
                </div>
                @endif

                {{-- Tombol aksi --}}
                <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
                    @if($ns['type'] === 'restock')
                    <a href="{{ route('products.index') }}"
                        style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;background:{{ $cfg['btnbg'] }};color:{{ $cfg['btnclr'] }};border:1px solid rgba(255,255,255,0.3);transition:.2s"
                        onmouseover="this.style.background='rgba(255,255,255,0.3)'"
                        onmouseout="this.style.background='{{ $cfg['btnbg'] }}'">
                        📦 Lihat Semua Produk
                    </a>
                    @elseif($ns['type'] === 'danger' || $ns['type'] === 'warning')
                    <a href="{{ route('products.index') }}"
                        style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;background:{{ $cfg['btnbg'] }};color:{{ $cfg['btnclr'] }};border:1px solid rgba(255,255,255,0.3);transition:.2s"
                        onmouseover="this.style.background='rgba(255,255,255,0.3)'"
                        onmouseout="this.style.background='{{ $cfg['btnbg'] }}'">
                        🔄 Restock Sekarang
                    </a>
                    @endif
                </div>
            </div>

            {{-- Tombol tutup --}}
            <div style="padding:12px 14px 0 0;position:relative;z-index:1;flex-shrink:0">
                <button onclick="document.getElementById('notifStokAlert').style.animation='fadeOut .3s ease forwards';setTimeout(()=>document.getElementById('notifStokAlert').remove(),300)"
                    style="width:26px;height:26px;border-radius:50%;border:1px solid rgba(255,255,255,0.3);background:rgba(255,255,255,0.15);cursor:pointer;font-size:14px;color:white;display:flex;align-items:center;justify-content:center;line-height:1;transition:.2s"
                    onmouseover="this.style.background='rgba(255,255,255,0.3)'"
                    onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                    ×
                </button>
            </div>
        </div>

        <style>
        @keyframes slideDown {
            from { opacity:0; transform:translateY(-14px) scale(.97); }
            to   { opacity:1; transform:translateY(0) scale(1); }
        }
        @keyframes fadeOut {
            from { opacity:1; transform:translateY(0); }
            to   { opacity:0; transform:translateY(-10px); }
        }
        </style>

        {{-- Suara berbeda tiap kondisi --}}
        <script>
        window.addEventListener('load', function() {
            if (localStorage.getItem('notifSound') === 'off') return;
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const type = '{{ $ns["type"] }}';
                if (type === 'restock') {
                    // 🎵 Melodi naik ceria do-mi-sol-do
                    [523,659,784,1047].forEach(function(freq,i){
                        const o=ctx.createOscillator(),g=ctx.createGain();
                        o.connect(g);g.connect(ctx.destination);
                        o.type='sine';o.frequency.value=freq;
                        const t=ctx.currentTime+i*0.12;
                        g.gain.setValueAtTime(0,t);
                        g.gain.linearRampToValueAtTime(0.3,t+0.01);
                        g.gain.exponentialRampToValueAtTime(0.001,t+0.22);
                        o.start(t);o.stop(t+0.23);
                    });
                } else if (type === 'danger') {
                    // 🚨 3x beep turun keras
                    [660,550,440].forEach(function(freq,i){
                        const o=ctx.createOscillator(),g=ctx.createGain();
                        o.connect(g);g.connect(ctx.destination);
                        o.type='square';o.frequency.value=freq;
                        const t=ctx.currentTime+i*0.2;
                        g.gain.setValueAtTime(0,t);
                        g.gain.linearRampToValueAtTime(0.35,t+0.01);
                        g.gain.exponentialRampToValueAtTime(0.001,t+0.17);
                        o.start(t);o.stop(t+0.18);
                    });
                } else if (type === 'warning') {
                    // ⚠️ 2x beep sedang turun
                    [587,494].forEach(function(freq,i){
                        const o=ctx.createOscillator(),g=ctx.createGain();
                        o.connect(g);g.connect(ctx.destination);
                        o.type='triangle';o.frequency.value=freq;
                        const t=ctx.currentTime+i*0.25;
                        g.gain.setValueAtTime(0,t);
                        g.gain.linearRampToValueAtTime(0.28,t+0.01);
                        g.gain.exponentialRampToValueAtTime(0.001,t+0.22);
                        o.start(t);o.stop(t+0.23);
                    });
                } else if (type === 'success') {
                    // ✅ 2 nada naik lembut
                    [880,1100].forEach(function(freq,i){
                        const o=ctx.createOscillator(),g=ctx.createGain();
                        o.connect(g);g.connect(ctx.destination);
                        o.type='sine';o.frequency.value=freq;
                        const t=ctx.currentTime+i*0.2;
                        g.gain.setValueAtTime(0,t);
                        g.gain.linearRampToValueAtTime(0.22,t+0.01);
                        g.gain.exponentialRampToValueAtTime(0.001,t+0.28);
                        o.start(t);o.stop(t+0.29);
                    });
                }
            } catch(e){}
        });
        </script>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')

<script>
// ── NOTIFIKASI + SUARA ──────────────────────────────────────────
let notifOpen    = false;
let notifLoaded  = false;
let soundEnabled = localStorage.getItem('notifSound') !== 'off';
let prevCount    = parseInt(localStorage.getItem('prevNotifCount') || '0');

// Update tampilan tombol suara
function updateSoundBtn() {
    const btn = document.getElementById('soundToggle');
    if (!btn) return;
    btn.textContent  = soundEnabled ? '🔊 Suara ON' : '🔇 Suara OFF';
    btn.style.background    = soundEnabled ? '#f0fdf4' : '#f8fafc';
    btn.style.borderColor   = soundEnabled ? '#bbf7d0' : '#e2e8f0';
    btn.style.color         = soundEnabled ? '#15803d' : '#94a3b8';
}

// Toggle suara
function toggleSound(e) {
    e.stopPropagation();
    soundEnabled = !soundEnabled;
    localStorage.setItem('notifSound', soundEnabled ? 'on' : 'off');
    updateSoundBtn();
    if (soundEnabled) playNotifSound(); // preview suara
}

// Buat suara notifikasi pakai Web Audio API (tanpa file)
function playNotifSound() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();

        // Nada pertama
        const o1 = ctx.createOscillator();
        const g1 = ctx.createGain();
        o1.connect(g1); g1.connect(ctx.destination);
        o1.type = 'sine'; o1.frequency.value = 880;
        g1.gain.setValueAtTime(0, ctx.currentTime);
        g1.gain.linearRampToValueAtTime(0.4, ctx.currentTime + 0.01);
        g1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.3);
        o1.start(ctx.currentTime); o1.stop(ctx.currentTime + 0.3);

        // Nada kedua (lebih tinggi)
        const o2 = ctx.createOscillator();
        const g2 = ctx.createGain();
        o2.connect(g2); g2.connect(ctx.destination);
        o2.type = 'sine'; o2.frequency.value = 1100;
        g2.gain.setValueAtTime(0, ctx.currentTime + 0.2);
        g2.gain.linearRampToValueAtTime(0.35, ctx.currentTime + 0.22);
        g2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.5);
        o2.start(ctx.currentTime + 0.2); o2.stop(ctx.currentTime + 0.5);
    } catch(e) {}
}

// Suara peringatan (stok kritis — lebih serius)
function playWarningSound() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        [440, 370, 440].forEach((freq, i) => {
            const o = ctx.createOscillator();
            const g = ctx.createGain();
            o.connect(g); g.connect(ctx.destination);
            o.type = 'square'; o.frequency.value = freq;
            const t = ctx.currentTime + i * 0.15;
            g.gain.setValueAtTime(0, t);
            g.gain.linearRampToValueAtTime(0.25, t + 0.01);
            g.gain.exponentialRampToValueAtTime(0.001, t + 0.13);
            o.start(t); o.stop(t + 0.15);
        });
    } catch(e) {}
}

// Toggle dropdown
function toggleNotif() {
    notifOpen = !notifOpen;
    const dd = document.getElementById('notifDropdown');
    dd.style.display = notifOpen ? 'block' : 'none';
    if (notifOpen && !notifLoaded) loadNotifs();
}

// Tutup saat klik di luar
document.addEventListener('click', function(e) {
    const wrap = document.getElementById('notifBtn')?.closest('div[style*="position:relative"]');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('notifDropdown').style.display = 'none';
        notifOpen = false;
    }
});

// Load notifikasi
async function loadNotifs() {
    try {
        const res  = await fetch('/notifications', { headers:{'X-Requested-With':'XMLHttpRequest'} });
        const data = await res.json();
        notifLoaded = true;
        renderNotifs(data);
    } catch(e) {
        document.getElementById('notifList').innerHTML =
            '<div style="padding:20px;text-align:center;color:#aaa;font-size:13px">Gagal memuat.</div>';
    }
}

// Render notifikasi
function renderNotifs(data) {
    const badge = document.getElementById('notifBadge');
    const chip  = document.getElementById('notifCountChip');
    const list  = document.getElementById('notifList');

    chip.textContent = data.total;
    badge.style.display = data.total > 0 ? 'block' : 'none';

    if (!data.notifs || data.notifs.length === 0) {
        list.innerHTML = '<div style="padding:28px 16px;text-align:center;color:#aaa;font-size:13px">✅ Tidak ada notifikasi.</div>';
        return;
    }

    list.innerHTML = data.notifs.map(n => `
        <a href="${n.url}" style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-bottom:1px solid #f5f7fb;text-decoration:none;color:inherit;transition:.15s"
           onmouseover="this.style.background='#f5f7fb'" onmouseout="this.style.background='white'">
            <div style="width:34px;height:34px;border-radius:9px;background:${n.warna==='orange'?'#fff3e0':'#fdecea'};display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0">${n.icon}</div>
            <div>
                <div style="font-size:12px;font-weight:700;color:#1a1f36">${escHtml(n.judul)}</div>
                <div style="font-size:12px;color:#666;margin-top:2px">${escHtml(n.pesan)}</div>
            </div>
        </a>
    `).join('');
}

// Cek badge saat load halaman + bunyikan jika ada notif baru
async function checkBadge() {
    try {
        const res  = await fetch('/notifications', { headers:{'X-Requested-With':'XMLHttpRequest'} });
        const data = await res.json();

        document.getElementById('notifBadge').style.display  = data.total > 0 ? 'block' : 'none';
        document.getElementById('notifCountChip').textContent = data.total;

        // Ada stok menipis (orange) → suara peringatan
        const adaStok = data.notifs?.some(n => n.warna === 'orange');
        // Ada notif baru (jumlah bertambah) → suara notif
        const isNewNotif = data.total > prevCount;

        if (soundEnabled && data.total > 0) {
            if (adaStok) {
                playWarningSound();
            } else if (isNewNotif) {
                playNotifSound();
            }
        }

        localStorage.setItem('prevNotifCount', data.total);
        prevCount = data.total;
    } catch(e) {}
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Jalankan saat load
updateSoundBtn();
checkBadge();

// Cek ulang setiap 60 detik
setInterval(async () => {
    notifLoaded = false; // reset agar dropdown reload saat dibuka
    await checkBadge();
}, 60000);
// ── DARK / LIGHT MODE TOGGLE ─────────────────────────────
function applyThemeIcon() {
    const theme = document.documentElement.getAttribute('data-theme') || 'light';
    document.getElementById('themeIcon').textContent = theme === 'dark' ? '☀️' : '🌙';
}

function toggleTheme() {
    const html = document.documentElement;
    const current = html.getAttribute('data-theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    applyThemeIcon();
}

applyThemeIcon();
</script>
</body>
</html>
