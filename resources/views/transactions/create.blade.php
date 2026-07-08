<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir — Tanah Merah Caffe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html, body { height:100%; font-family:'Inter',sans-serif; background:#f0f2f7; }

        /* ══ SIDEBAR — identik dashboard ══ */
        .nav-sidebar {
            width:260px; height:100vh;
            background:linear-gradient(160deg,#1565c0 0%,#0a3880 60%,#072d6b 100%);
            position:fixed; left:0; top:0; z-index:200;
            display:flex; flex-direction:column; overflow:hidden;
        }

        /* Logo dengan ring berputar */
        .nav-logo {
            flex-shrink:0; text-align:center;
            padding:26px 20px 0;
        }
        .nav-logo::after {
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
            border-radius:50%; background:linear-gradient(160deg,#1565c0,#072d6b);
        }
        @keyframes spinRing { to { transform:rotate(360deg); } }
        .logo-ring img {
            position:absolute; inset:0; width:100%; height:100%;
            object-fit:cover; border-radius:50%; z-index:1;
            border:2px solid rgba(255,255,255,0.85);
        }
        .nav-logo h2 { font-size:13px; font-weight:800; color:white; letter-spacing:1.5px; text-transform:uppercase; margin-bottom:4px; }
        .nav-logo p  { font-size:9px; color:rgba(255,255,255,0.45); letter-spacing:2px; text-transform:uppercase; }

        /* Menu scroll */
        .nav-menu { flex:1; overflow-y:auto; padding:8px 14px 10px; scrollbar-width:thin; scrollbar-color:rgba(255,255,255,0.1) transparent; }
        .nav-menu::-webkit-scrollbar { width:3px; }
        .nav-menu::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.1); border-radius:3px; }

        .nav-lbl { font-size:9px; font-weight:700; color:rgba(255,255,255,0.35); text-transform:uppercase; letter-spacing:1.5px; padding:0 10px; margin:14px 0 6px; }

        .nav-a {
            display:flex; align-items:center; gap:11px;
            color:rgba(255,255,255,0.72); text-decoration:none;
            padding:10px 12px; border-radius:10px; margin-bottom:2px;
            font-size:13.5px; font-weight:500; transition:.2s;
        }
        .nav-a:hover { background:rgba(255,255,255,0.1); color:white; }
        .nav-a.active { background:rgba(255,255,255,0.18); color:white; font-weight:700; box-shadow:inset 0 0 0 1px rgba(255,255,255,0.12); }

        /* Icon kotak SVG */
        .nav-icon {
            width:32px; height:32px; border-radius:8px;
            background:rgba(255,255,255,0.1);
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0; transition:.2s;
        }
        .nav-a:hover .nav-icon, .nav-a.active .nav-icon { background:rgba(255,255,255,0.2); }
        .nav-icon svg { width:16px; height:16px; fill:none; stroke:white; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

        /* Footer logout */
        .nav-foot { flex-shrink:0; padding:12px 14px 16px; border-top:1px solid rgba(255,255,255,0.08); }
        .nav-logout {
            display:flex; align-items:center; gap:11px;
            width:100%; border:none; background:rgba(220,53,69,0.75);
            color:white; padding:11px 12px; border-radius:10px;
            cursor:pointer; font-size:13.5px; font-weight:600;
            font-family:'Inter',sans-serif; transition:.2s; text-align:left;
        }
        .nav-logout:hover { background:#dc3545; }
        .logout-icon { width:32px; height:32px; border-radius:8px; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .logout-icon svg { width:16px; height:16px; fill:none; stroke:white; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

        /* ── KASIR LAYOUT ── */
        .kasir-wrap {
            margin-left:260px;
            height:100vh;
            display:flex;
            flex-direction:column;
            overflow:hidden;
        }

        /* Top bar kasir */
        .kasir-topbar {
            background:white;
            padding:14px 24px;
            display:flex; align-items:center; gap:16px;
            border-bottom:1px solid #e8ecf5;
            flex-shrink:0;
        }
        .kasir-topbar-title { font-size:16px; font-weight:800; color:#0f172a; }
        .kasir-topbar-inv   { font-size:12px; color:#94a3b8; background:#f1f5f9; padding:4px 11px; border-radius:20px; }

        /* Search bar */
        .search-wrap { flex:1; max-width:360px; position:relative; }
        .search-wrap input {
            width:100%; padding:10px 14px 10px 38px;
            border:1.5px solid #e2e8f0; border-radius:10px;
            font-size:13px; font-family:'Inter',sans-serif; outline:none;
            background:#f8fafc; transition:.2s;
        }
        .search-wrap input:focus { border-color:#3b82f6; background:white; }
        .search-wrap .si { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#cbd5e1; font-size:15px; }

        /* Admin info di topbar */
        .topbar-admin { display:flex; align-items:center; gap:8px; margin-left:auto; }
        .topbar-av { width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg,#1565c0,#0a3880); display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:13px; }
        .topbar-name { font-size:13px; font-weight:600; color:#374151; }

        /* ── KONTEN KASIR ── */
        .kasir-body {
            display:grid;
            grid-template-columns:1fr 340px;
            gap:0;
            flex:1;
            overflow:hidden;
        }

        /* Panel produk */
        .produk-panel {
            display:flex; flex-direction:column;
            overflow:hidden; background:#f0f2f7; padding:20px 20px 20px 24px;
        }

        /* Tab kategori */
        .tab-bar {
            display:flex; gap:8px; margin-bottom:18px;
            overflow-x:auto; flex-shrink:0;
            scrollbar-width:none; -ms-overflow-style:none;
            padding-bottom:4px;
        }
        .tab-bar::-webkit-scrollbar { display:none; }
        .tab-btn {
            display:flex; align-items:center; gap:7px;
            padding:9px 16px; border-radius:10px; border:1.5px solid #e2e8f0;
            font-size:12px; font-weight:600; cursor:pointer; white-space:nowrap;
            background:white; color:#64748b; transition:.2s; flex-shrink:0;
            font-family:'Inter',sans-serif;
        }
        .tab-btn:hover { border-color:#3b82f6; color:#3b82f6; }
        .tab-btn.active {
            background:#1d4ed8; color:white;
            border-color:#1d4ed8;
            box-shadow:0 4px 12px rgba(29,78,216,0.25);
        }
        .tab-count {
            background:rgba(255,255,255,0.25); color:inherit;
            padding:2px 7px; border-radius:20px; font-size:10px; font-weight:700;
        }
        .tab-btn:not(.active) .tab-count { background:#f1f5f9; color:#94a3b8; }

        /* Grid produk */
        .produk-grid {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(180px, 1fr));
            gap:14px;
            overflow-y:auto;
            padding-right:4px;
            scrollbar-width:thin;
            scrollbar-color:#e2e8f0 transparent;
        }

        /* Card produk */
        .produk-card {
            background:white; border-radius:14px;
            border:2px solid transparent;
            overflow:hidden; cursor:pointer;
            transition:.2s; position:relative;
            user-select:none;
        }
        .produk-card:hover { border-color:#3b82f6; transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,0,0,0.1); }
        .produk-card.selected { border-color:#1d4ed8; box-shadow:0 0 0 3px rgba(29,78,216,0.12); }
        .produk-card.habis { opacity:.5; cursor:not-allowed; }
        .produk-card.habis:hover { transform:none; border-color:transparent; box-shadow:none; }

        /* Badge HABIS */
        .habis-stamp {
            position:absolute; top:50%; left:50%;
            transform:translate(-50%,-50%) rotate(-20deg);
            background:rgba(220,53,69,0.9); color:white;
            padding:6px 16px; border-radius:6px;
            font-size:13px; font-weight:800; letter-spacing:2px;
            border:2px solid white; z-index:10;
        }

        /* Badge dipilih */
        .selected-badge {
            position:absolute; top:8px; right:8px;
            width:24px; height:24px; border-radius:50%;
            background:#1d4ed8; color:white;
            display:none; align-items:center; justify-content:center;
            font-size:13px; font-weight:700; z-index:5;
            box-shadow:0 2px 8px rgba(29,78,216,0.4);
        }
        .produk-card.selected .selected-badge { display:flex; }

        .produk-foto {
            width:100%; height:130px; object-fit:cover;
        }
        .produk-foto-ph {
            width:100%; height:130px; background:#f1f5f9;
            display:flex; align-items:center; justify-content:center;
            font-size:36px;
        }
        .produk-info { padding:11px 12px 12px; }
        .produk-kat  { font-size:10px; font-weight:600; color:#3b82f6; text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px; }
        .produk-nama { font-size:13px; font-weight:700; color:#0f172a; margin-bottom:6px; line-height:1.3; }
        .produk-harga { font-size:14px; font-weight:800; color:#16a34a; margin-bottom:8px; }
        .produk-stok {
            font-size:11px; padding:3px 9px; border-radius:20px; font-weight:600; display:inline-block;
        }
        .stok-ok  { background:#f0fdf4; color:#15803d; }
        .stok-low { background:#fefce8; color:#854d0e; }
        .stok-out { background:#fef2f2; color:#b91c1c; }

        /* Qty control */
        .qty-ctrl {
            display:flex; align-items:center; gap:6px;
            margin-top:9px;
        }
        .qty-btn {
            width:26px; height:26px; border-radius:7px;
            border:1.5px solid #e2e8f0; background:white;
            font-size:14px; font-weight:700; cursor:pointer;
            display:flex; align-items:center; justify-content:center;
            color:#374151; transition:.15s; flex-shrink:0;
        }
        .qty-btn:hover { border-color:#3b82f6; color:#3b82f6; background:#eff6ff; }
        .qty-val {
            flex:1; text-align:center; font-size:13px; font-weight:700;
            border:1.5px solid #e2e8f0; border-radius:7px; padding:4px 6px;
            font-family:'Inter',sans-serif; color:#0f172a; outline:none;
        }
        .qty-val:focus { border-color:#3b82f6; }

        /* ── PANEL KERANJANG ── */
        .cart-panel {
            background:white; display:flex; flex-direction:column;
            border-left:1px solid #e8ecf5; overflow:hidden;
        }

        /* Header keranjang — tidak scroll */
        .cart-header {
            padding:18px 20px 14px;
            border-bottom:1px solid #f1f5f9; flex-shrink:0;
        }
        .cart-title    { font-size:15px; font-weight:800; color:#0f172a; font-family:'Inter',sans-serif; margin-bottom:3px; }
        .cart-subtitle { font-size:12px; color:#94a3b8; font-family:'Inter',sans-serif; }

        /* Summary — tidak scroll */
        .cart-summary {
            display:grid; grid-template-columns:1fr 1fr;
            gap:10px; padding:14px 20px; border-bottom:1px solid #f1f5f9;
            flex-shrink:0;
        }
        .sum-box   { background:#f8fafc; border-radius:10px; padding:10px 12px; }
        .sum-label { font-size:10px; color:#94a3b8; font-weight:700; font-family:'Inter',sans-serif; text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px; }
        .sum-val   { font-size:18px; font-weight:800; color:#0f172a; font-family:'Inter',sans-serif; }

        /* Semua konten bawah (list + payment) bisa scroll dalam satu area */
        .cart-scrollable {
            flex:1; overflow-y:auto;
            scrollbar-width:thin; scrollbar-color:#e2e8f0 transparent;
        }
        .cart-scrollable::-webkit-scrollbar { width:4px; }
        .cart-scrollable::-webkit-scrollbar-thumb { background:#e2e8f0; border-radius:4px; }

        .cart-list { padding:12px 16px; }
        .cart-empty {
            display:flex; flex-direction:column; align-items:center;
            justify-content:center; padding:32px 16px; color:#cbd5e1;
            font-size:13px; font-weight:500; font-family:'Inter',sans-serif;
            text-align:center; gap:8px;
        }
        .cart-empty-icon { font-size:38px; opacity:.6; }

        .cart-item {
            display:flex; align-items:center; gap:10px;
            padding:10px 12px; border-radius:10px;
            background:#f8fafc; margin-bottom:8px;
            border:1px solid #f1f5f9;
            animation:slideIn .2s ease;
        }
        @keyframes slideIn { from { opacity:0; transform:translateX(10px); } to { opacity:1; transform:translateX(0); } }
        .ci-foto {
            width:42px; height:42px; border-radius:8px;
            object-fit:cover; flex-shrink:0; background:#e2e8f0;
        }
        .ci-info { flex:1; min-width:0; }
        .ci-name  { font-size:12px; font-weight:600; color:#0f172a; font-family:'Inter',sans-serif; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .ci-price { font-size:11px; color:#94a3b8; font-family:'Inter',sans-serif; margin-top:1px; }
        .ci-sub   { font-size:12px; font-weight:700; color:#16a34a; font-family:'Inter',sans-serif; white-space:nowrap; }
        .ci-remove { background:none; border:none; color:#fca5a5; cursor:pointer; font-size:16px; padding:2px; transition:.15s; }
        .ci-remove:hover { color:#ef4444; }

        /* Metode bayar */
        .payment-section { padding:14px 20px; border-top:1px solid #f1f5f9; }
        .pay-label { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.5px; margin-bottom:10px; }
        .pay-methods { display:grid; grid-template-columns:repeat(3,1fr); gap:7px; margin-bottom:14px; }
        .pay-btn {
            padding:8px 4px; border-radius:9px;
            border:1.5px solid #e2e8f0; background:white;
            font-size:11px; font-weight:600; color:#64748b;
            cursor:pointer; text-align:center; transition:.2s;
            font-family:'Inter',sans-serif;
        }
        .pay-btn:hover { border-color:#3b82f6; color:#3b82f6; }
        .pay-btn.active { border-color:#1d4ed8; background:#eff6ff; color:#1d4ed8; }
        .pay-icon { font-size:18px; display:block; margin-bottom:3px; }

        /* Total row */
        .total-row {
            background:linear-gradient(135deg,#f0f9ff,#e0f2fe);
            border:1px solid #bae6fd; border-radius:11px;
            padding:12px 14px; margin-bottom:12px;
            display:flex; align-items:center; justify-content:space-between;
        }
        .total-label { font-size:12px; font-weight:600; color:#0369a1; font-family:'Inter',sans-serif; }
        .total-val   { font-size:20px; font-weight:800; color:#0c4a6e; font-family:'Inter',sans-serif; }

        /* Status badge */
        .status-row { display:flex; gap:8px; margin-bottom:12px; }
        .status-badge {
            flex:1; padding:8px; border-radius:9px; text-align:center;
            font-size:11px; font-weight:700; cursor:pointer; border:none;
            transition:.2s; font-family:'Inter',sans-serif;
        }
        .badge-belum { background:#fef2f2; color:#b91c1c; border:1.5px solid #fecaca; }
        .badge-lunas { background:#f0fdf4; color:#15803d; border:1.5px solid #bbf7d0; }

        /* Tombol simpan */
        .btn-simpan {
            width:100%; padding:14px;
            background:linear-gradient(135deg,#16a34a,#15803d);
            color:white; border:none; border-radius:11px;
            font-size:14px; font-weight:700; cursor:pointer;
            font-family:'Inter',sans-serif; transition:.2s;
            position:relative; overflow:hidden;
        }
        .btn-simpan::before { content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(255,255,255,0.1),transparent); }
        .btn-simpan:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(22,163,74,0.3); }
        .btn-simpan:disabled { opacity:.5; cursor:not-allowed; transform:none; box-shadow:none; }
        .btn-simpan.loading .btn-text { opacity:0; }
        .btn-simpan.loading::after {
            content:''; position:absolute; width:18px; height:18px;
            border:2px solid rgba(255,255,255,0.3); border-top-color:white;
            border-radius:50%; top:50%; left:50%;
            transform:translate(-50%,-50%); animation:spin .7s linear infinite;
        }
        @keyframes spin { to { transform:translate(-50%,-50%) rotate(360deg); } }
    </style>
</head>
<body>

{{-- Navigasi Sidebar --}}
<div class="nav-sidebar">

    {{-- Logo ring berputar --}}
    <div class="nav-logo">
        <div class="logo-ring">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <h2>Tanah Merah Caffe</h2>
        <p>Point of Sale</p>
    </div>

    {{-- Menu --}}
    <div class="nav-menu">
        <div class="nav-lbl">Main Menu</div>

        <a href="{{ route('dashboard') }}" class="nav-a">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
            Dashboard
        </a>
        <a href="{{ route('categories.index') }}" class="nav-a">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg></span>
            Kategori
        </a>
        <a href="{{ route('products.index') }}" class="nav-a">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1z"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg></span>
            Produk
        </a>
        <a href="{{ route('transactions.index') }}" class="nav-a active">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg></span>
            Transaksi
        </a>
        <a href="{{ route('laporan.index') }}" class="nav-a">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg></span>
            Laporan
        </a>

        <div class="nav-lbl">Akun</div>
        <a href="{{ route('profile.edit') }}" class="nav-a">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg></span>
            Profile
        </a>
    </div>

    {{-- Logout --}}
    <div class="nav-foot">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-logout">
                <span class="logout-icon"><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                Logout
            </button>
        </form>
    </div>
</div>

{{-- Kasir --}}
<div class="kasir-wrap">

    {{-- Top bar --}}
    <div class="kasir-topbar">
        <div>
            <div class="kasir-topbar-title">🛒 Kasir — Buat Transaksi</div>
        </div>
        <span class="kasir-topbar-inv">INV-{{ date('YmdHis') }}</span>

        {{-- Search --}}
        <div class="search-wrap">
            <span class="si">🔍</span>
            <input type="text" id="searchInput" placeholder="Cari produk..." oninput="filterProduk()">
        </div>

        <div class="topbar-admin">
            <div class="topbar-av">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
            <span class="topbar-name">{{ Auth::user()->name ?? 'Admin' }}</span>
        </div>
    </div>

    {{-- Body: Produk + Keranjang --}}
    <div class="kasir-body">

        {{-- Panel Produk --}}
        <div class="produk-panel">

            {{-- Error --}}
            @if(session('error'))
                <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:11px 14px;border-radius:10px;font-size:13px;margin-bottom:14px;flex-shrink:0">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            {{-- Tab Kategori --}}
            <div class="tab-bar" id="tabBar">
                <button class="tab-btn active" data-kat="semua" onclick="filterTab(this)">
                    🍽️ Semua
                    <span class="tab-count">{{ $products->count() }}</span>
                </button>

                @foreach($categories as $kat)
                <button class="tab-btn" data-kat="{{ $kat->id }}" onclick="filterTab(this)">
                    @if(str_contains(strtolower($kat->name), 'makan'))🍱
                    @elseif(str_contains(strtolower($kat->name), 'minum') || str_contains(strtolower($kat->name), 'kopi') || str_contains(strtolower($kat->name), 'drink'))☕
                    @elseif(str_contains(strtolower($kat->name), 'snack') || str_contains(strtolower($kat->name), 'cemil'))🍿
                    @elseif(str_contains(strtolower($kat->name), 'dessert') || str_contains(strtolower($kat->name), 'kue'))🍰
                    @else🏷️
                    @endif
                    {{ $kat->name }}
                    <span class="tab-count">{{ $kat->products->count() }}</span>
                </button>
                @endforeach
            </div>

            {{-- Grid Produk --}}
            <div class="produk-grid" id="produkGrid">
                @foreach($products as $product)
                <div class="produk-card {{ $product->stock <= 0 ? 'habis' : '' }}"
                     id="card-{{ $product->id }}"
                     data-id="{{ $product->id }}"
                     data-kat="{{ $product->category_id }}"
                     data-nama="{{ strtolower($product->name) }}"
                     data-harga="{{ $product->price }}"
                     data-stok="{{ $product->stock }}"
                     data-nama-display="{{ $product->name }}"
                     data-foto="{{ $product->photo ? asset('uploads/'.$product->photo) : '' }}"
                     onclick="toggleProduk({{ $product->id }})">

                    @if($product->stock <= 0)
                        <div class="habis-stamp">HABIS</div>
                    @endif

                    <div class="selected-badge">✓</div>

                    @if($product->photo)
                        <img src="{{ asset('uploads/'.$product->photo) }}" class="produk-foto" alt="{{ $product->name }}">
                    @else
                        <div class="produk-foto-ph">
                            @if(str_contains(strtolower($product->category->name ?? ''), 'makan'))🍱
                            @elseif(str_contains(strtolower($product->category->name ?? ''), 'minum'))☕
                            @elseif(str_contains(strtolower($product->category->name ?? ''), 'snack'))🍿
                            @else📦
                            @endif
                        </div>
                    @endif

                    <div class="produk-info">
                        <div class="produk-kat">{{ $product->category->name ?? '-' }}</div>
                        <div class="produk-nama">{{ $product->name }}</div>
                        <div class="produk-harga">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                        @if($product->stock <= 0)
                            <span class="produk-stok stok-out">Stok Habis</span>
                        @elseif($product->stock <= 5)
                            <span class="produk-stok stok-low">Stok: {{ $product->stock }}</span>
                        @else
                            <span class="produk-stok stok-ok">Stok: {{ $product->stock }}</span>
                        @endif

                        @if($product->stock > 0)
                        <div class="qty-ctrl" onclick="event.stopPropagation()">
                            <button class="qty-btn" onclick="changeQty({{ $product->id }}, -1)">−</button>
                            <input class="qty-val" id="qty-{{ $product->id }}" type="number"
                                min="1" max="{{ $product->stock }}" value="1"
                                oninput="updateQty({{ $product->id }})">
                            <button class="qty-btn" onclick="changeQty({{ $product->id }}, 1)">+</button>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Panel Keranjang --}}
        <div class="cart-panel">

            <div class="cart-header">
                <div class="cart-title">🛒 Keranjang</div>
                <div class="cart-subtitle">Item yang dipilih akan muncul di sini</div>
            </div>

            <div class="cart-summary">
                <div class="sum-box">
                    <div class="sum-label">Item</div>
                    <div class="sum-val" id="totalItem">0</div>
                </div>
                <div class="sum-box">
                    <div class="sum-label">Produk</div>
                    <div class="sum-val" id="totalProduk">0 jenis</div>
                </div>
            </div>

            <div class="cart-scrollable">

            <div class="cart-list" id="cartList">
                <div class="cart-empty">
                    <div class="cart-empty-icon">🛒</div>
                    <div>Belum ada produk<br>Klik produk untuk menambahkan</div>
                </div>
            </div>

            {{-- Pembayaran --}}
            <div class="payment-section">
                <div class="pay-label">Metode Pembayaran</div>
                <div class="pay-methods">
                    <button type="button" class="pay-btn active" onclick="setMetode(this,'tunai')">
                        <span class="pay-icon">💵</span>Tunai
                    </button>
                    <button type="button" class="pay-btn" onclick="setMetode(this,'qris')">
                        <span class="pay-icon">📱</span>QRIS
                    </button>
                    <button type="button" class="pay-btn" onclick="setMetode(this,'transfer')">
                        <span class="pay-icon">🏦</span>Transfer
                    </button>
                </div>

                {{-- Status --}}
                <div class="pay-label">Status</div>
                <div class="status-row" style="margin-bottom:12px">
                    <button type="button" class="status-badge badge-belum active" id="sBelum" onclick="setStatus('BELUM BAYAR')">
                        ⏳ Belum Bayar
                    </button>
                    <button type="button" class="status-badge badge-lunas" id="sLunas" onclick="setStatus('LUNAS')">
                        ✅ Lunas
                    </button>
                </div>

                {{-- DISKON --}}
                <div style="margin-bottom:12px;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:11px;padding:12px">
                    <div style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;align-items:center;justify-content:space-between">
                        <span>🏷️ Diskon</span>
                        {{-- Toggle % / Rp --}}
                        <div style="display:flex;background:#e2e8f0;border-radius:8px;padding:2px;gap:2px">
                            <button type="button" id="discTypePct" onclick="setDiscType('pct')"
                                style="padding:3px 10px;border-radius:6px;border:none;background:#1d4ed8;color:white;font-size:10px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s">
                                %
                            </button>
                            <button type="button" id="discTypeNom" onclick="setDiscType('nom')"
                                style="padding:3px 10px;border-radius:6px;border:none;background:transparent;color:#94a3b8;font-size:10px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s">
                                Rp
                            </button>
                        </div>
                    </div>

                    {{-- Input diskon bebas + display hasil --}}
                    <div style="display:grid;grid-template-columns:1fr auto;gap:8px;align-items:center;margin-bottom:8px">
                        <div style="position:relative">
                            <span id="discPrefix" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:700;color:#1d4ed8">%</span>
                            <input type="number" id="discInput" min="0" value="" placeholder="Ketik bebas..."
                                oninput="hitungDiskon()"
                                style="width:100%;padding:10px 10px 10px 28px;border:1.5px solid #bfdbfe;border-radius:9px;font-size:15px;font-weight:800;font-family:'Inter',sans-serif;outline:none;transition:.2s;color:#1d4ed8;background:white"
                                onfocus="this.style.borderColor='#1d4ed8';this.style.boxShadow='0 0 0 3px rgba(29,78,216,0.1)'"
                                onblur="this.style.borderColor='#bfdbfe';this.style.boxShadow='none'">
                        </div>
                        <button type="button" onclick="setDisc(0)"
                            style="padding:10px 12px;border-radius:9px;border:1.5px solid #fecaca;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;white-space:nowrap;transition:.2s"
                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">
                            Hapus
                        </button>
                    </div>

                    {{-- Shortcut cepat --}}
                    <div id="discShortcuts" style="display:flex;gap:4px;margin-bottom:8px">
                        @foreach([5,10,15,20,25,50] as $d)
                        <button type="button" onclick="setDisc({{ $d }})" id="discBtn{{ $d }}"
                            style="flex:1;padding:5px 2px;border-radius:7px;border:1.5px solid #e2e8f0;background:white;font-size:10px;font-weight:700;cursor:pointer;color:#374151;font-family:'Inter',sans-serif;transition:.15s"
                            onmouseover="this.style.borderColor='#1d4ed8';this.style.color='#1d4ed8';this.style.background='#eff6ff'"
                            onmouseout="resetDiscBtn(this,'{{ $d }}')">
                            {{ $d }}%
                        </button>
                        @endforeach
                    </div>

                    {{-- Info hemat --}}
                    <div id="discInfo" style="display:none;background:linear-gradient(135deg,#eff6ff,#dbeafe);border:1px solid #93c5fd;border-radius:9px;padding:9px 12px">
                        <div style="display:flex;justify-content:space-between;align-items:center">
                            <div>
                                <div style="font-size:10px;color:#1d4ed8;font-weight:600;text-transform:uppercase;letter-spacing:.5px">💰 Hemat</div>
                                <div style="font-size:16px;font-weight:800;color:#1d4ed8;margin-top:2px" id="discAmount">Rp 0</div>
                            </div>
                            <div style="text-align:right">
                                <div style="font-size:10px;color:#64748b;font-weight:600">Dari</div>
                                <div style="font-size:12px;font-weight:700;color:#94a3b8;text-decoration:line-through" id="discBefore">Rp 0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="total-row">
                    <div class="total-label">Total Pembayaran</div>
                    <div class="total-val" id="grandTotal">Rp 0</div>
                </div>

                {{-- Panel uang diterima — muncul saat LUNAS --}}
                <div id="panelLunas" style="display:none; margin-bottom:12px">

                    {{-- Nominal cepat --}}
                    <div style="margin-bottom:8px">
                        <div style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Nominal Cepat</div>
                        <div id="quickBtns" style="display:flex;flex-wrap:wrap;gap:5px"></div>
                    </div>

                    {{-- Input uang --}}
                    <div style="margin-bottom:8px">
                        <div style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Uang Diterima</div>
                        <div style="position:relative">
                            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:600;color:#64748b">Rp</span>
                            <input type="number" id="uangInput"
                                style="width:100%;padding:10px 10px 10px 34px;border:1.5px solid #e2e8f0;border-radius:9px;font-size:15px;font-weight:700;font-family:'Inter',sans-serif;outline:none;transition:.2s"
                                placeholder="0"
                                oninput="hitungKembalian()"
                                onfocus="this.style.borderColor='#3b82f6'"
                                onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                    </div>

                    {{-- Kembalian --}}
                    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:10px 12px">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                            <span style="font-size:11px;color:#0369a1">Total Tagihan</span>
                            <span style="font-size:12px;font-weight:700;color:#0c4a6e" id="dispTotal">Rp 0</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                            <span style="font-size:11px;color:#0369a1">Dibayar</span>
                            <span style="font-size:12px;font-weight:700;color:#0c4a6e" id="dispPaid">Rp 0</span>
                        </div>
                        <div style="height:1px;background:#bae6fd;margin-bottom:5px"></div>
                        <div style="display:flex;justify-content:space-between;align-items:center">
                            <span style="font-size:12px;font-weight:700;color:#0369a1">Kembalian</span>
                            <span style="font-size:16px;font-weight:800;color:#0c4a6e" id="dispKembalian">Rp 0</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST" id="trxForm">
                    @csrf
                    <div id="hiddenFields"></div>
                    <input type="hidden" name="metode_bayar" id="metodeBayar" value="tunai">
                    <input type="hidden" name="status_bayar" id="statusBayar" value="BELUM BAYAR">
                    <input type="hidden" name="paid_amount" id="paidAmount" value="0">
                    <input type="hidden" name="diskon_persen" id="diskonPersen" value="0">
                    <input type="hidden" name="diskon_nominal" id="diskonNominal" value="0">

                    <button type="submit" class="btn-simpan" id="btnSimpan" disabled>
                        <span class="btn-text">💾 &nbsp;Simpan Transaksi</span>
                    </button>
                </form>
            </div>{{-- end payment-section --}}

            </div>{{-- end cart-scrollable --}}

        </div>{{-- end cart-panel --}}
    </div>{{-- end kasir-body --}}
</div>{{-- end kasir-wrap --}}

<script>
// State
const cart = {}; // { productId: { harga, qty, nama, foto } }

// Toggle pilih produk
function toggleProduk(id) {
    const card = document.getElementById('card-' + id);
    if (card.classList.contains('habis')) return;

    if (cart[id]) {
        delete cart[id];
        card.classList.remove('selected');
    } else {
        const qty    = parseInt(document.getElementById('qty-' + id)?.value || 1);
        const harga  = parseInt(card.dataset.harga);
        const stok   = parseInt(card.dataset.stok);
        const nama   = card.dataset.namaDisplay;
        const foto   = card.dataset.foto;
        cart[id] = { harga, qty: Math.min(qty, stok), nama, foto, stok };
        card.classList.add('selected');
    }
    renderCart();
}

// Ubah qty dari tombol ± di card
function changeQty(id, delta) {
    const input = document.getElementById('qty-' + id);
    if (!input) return;
    const card  = document.getElementById('card-' + id);
    const stok  = parseInt(card.dataset.stok);
    let val = parseInt(input.value) + delta;
    val = Math.max(1, Math.min(stok, val));
    input.value = val;
    if (cart[id]) { cart[id].qty = val; renderCart(); }
}

// Update qty dari input langsung
function updateQty(id) {
    const input = document.getElementById('qty-' + id);
    const card  = document.getElementById('card-' + id);
    const stok  = parseInt(card.dataset.stok);
    let val = parseInt(input.value) || 1;
    val = Math.max(1, Math.min(stok, val));
    input.value = val;
    if (cart[id]) { cart[id].qty = val; renderCart(); }
}

// Hapus dari keranjang
function hapusItem(id) {
    delete cart[id];
    document.getElementById('card-' + id)?.classList.remove('selected');
    renderCart();
}

// Render keranjang
function renderCart() {
    const ids    = Object.keys(cart);
    const list   = document.getElementById('cartList');
    const fHid   = document.getElementById('hiddenFields');
    const btnS   = document.getElementById('btnSimpan');

    if (ids.length === 0) {
        list.innerHTML = `<div class="cart-empty"><div class="cart-empty-icon">🛒</div><div>Belum ada produk<br>Klik produk untuk menambahkan</div></div>`;
        document.getElementById('totalItem').textContent = '0';
        document.getElementById('totalProduk').textContent = '0 jenis';
        document.getElementById('grandTotal').textContent = 'Rp 0';
        fHid.innerHTML = '';
        btnS.disabled = true;
        return;
    }

    let totalItem = 0, total = 0, html = '', hidden = '';

    ids.forEach(id => {
        const item = cart[id];
        const sub  = item.harga * item.qty;
        totalItem += item.qty;
        total     += sub;

        const fotoEl = item.foto
            ? `<img src="${item.foto}" class="ci-foto" onerror="this.src=''">`
            : `<div class="ci-foto" style="display:flex;align-items:center;justify-content:center;font-size:18px">📦</div>`;

        html += `
        <div class="cart-item">
            ${fotoEl}
            <div class="ci-info">
                <div class="ci-name">${item.nama}</div>
                <div class="ci-price">${item.qty} × Rp ${item.harga.toLocaleString('id-ID')}</div>
            </div>
            <div class="ci-sub">Rp ${sub.toLocaleString('id-ID')}</div>
            <button class="ci-remove" onclick="hapusItem(${id})">×</button>
        </div>`;

        hidden += `<input type="hidden" name="product_id[]" value="${id}">`;
        hidden += `<input type="hidden" name="qty[${id}]" value="${item.qty}">`;
    });

    list.innerHTML = html;
    fHid.innerHTML = hidden;
    document.getElementById('totalItem').textContent   = totalItem;
    document.getElementById('totalProduk').textContent = ids.length + ' jenis';

    // Simpan total sebelum diskon lalu hitung diskon
    totalSebelumDiskon = total;
    hitungDiskon();
    btnS.disabled = false;

    // Rebuild quick buttons & update kembalian jika panel lunas terbuka
    if (statusAktif === 'LUNAS') {
        buildQuickBtns();
        document.getElementById('dispTotal').textContent = 'Rp ' + getTotal().toLocaleString('id-ID');
        hitungKembalian();
    }
}

// Filter tab kategori
function filterTab(el) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    const kat = el.dataset.kat;
    document.querySelectorAll('.produk-card').forEach(card => {
        const match = kat === 'semua' || card.dataset.kat === kat;
        card.style.display = match ? '' : 'none';
    });
}

// Filter search
function filterProduk() {
    const kw  = document.getElementById('searchInput').value.toLowerCase();
    const kat = document.querySelector('.tab-btn.active')?.dataset.kat ?? 'semua';
    document.querySelectorAll('.produk-card').forEach(card => {
        const namaMatch = card.dataset.nama.includes(kw);
        const katMatch  = kat === 'semua' || card.dataset.kat === kat;
        card.style.display = (namaMatch && katMatch) ? '' : 'none';
    });
}

// ── DISKON ──────────────────────────────────────────────
let discType = 'pct';
let totalSebelumDiskon = 0;

function resetDiscBtn(btn, val) {
    const active = document.getElementById('discInput').value == val && val > 0;
    btn.style.borderColor = active ? '#1d4ed8' : '#e2e8f0';
    btn.style.color       = active ? '#1d4ed8' : '#374151';
    btn.style.background  = active ? '#eff6ff' : 'white';
}

function setDiscType(type) {
    discType = type;
    const pBtn = document.getElementById('discTypePct');
    const nBtn = document.getElementById('discTypeNom');
    pBtn.style.background = type==='pct' ? '#1d4ed8' : 'transparent';
    pBtn.style.color      = type==='pct' ? 'white'   : '#94a3b8';
    nBtn.style.background = type==='nom' ? '#1d4ed8' : 'transparent';
    nBtn.style.color      = type==='nom' ? 'white'   : '#94a3b8';
    document.getElementById('discPrefix').textContent  = type==='pct' ? '%' : 'Rp';
    document.getElementById('discShortcuts').style.display = type==='pct' ? 'flex' : 'none';
    document.getElementById('discInput').value = '';
    hitungDiskon();
}

function setDisc(val) {
    document.getElementById('discInput').value = val;
    hitungDiskon();
    // Highlight tombol shortcut aktif
    [5,10,15,20,25,50].forEach(d => {
        const btn = document.getElementById('discBtn'+d);
        if (!btn) return;
        const active = d === val;
        btn.style.borderColor = active ? '#1d4ed8' : '#e2e8f0';
        btn.style.color       = active ? '#1d4ed8' : '#374151';
        btn.style.background  = active ? '#eff6ff' : 'white';
    });
}

function hitungDiskon() {
    const discVal = parseFloat(document.getElementById('discInput').value) || 0;
    let diskonNominal = 0;
    let diskonPersen  = 0;

    if (discType === 'pct') {
        diskonPersen  = Math.max(0, Math.min(discVal, 100));
        diskonNominal = Math.round(totalSebelumDiskon * diskonPersen / 100);
    } else {
        diskonNominal = Math.max(0, Math.min(discVal, totalSebelumDiskon));
        diskonPersen  = totalSebelumDiskon > 0 ? Math.round((diskonNominal/totalSebelumDiskon)*100*10)/10 : 0;
    }

    const totalAkhir = Math.max(0, totalSebelumDiskon - diskonNominal);

    // Update display total
    const gTotal = document.getElementById('grandTotal');
    gTotal.textContent = 'Rp ' + totalAkhir.toLocaleString('id-ID');
    gTotal.style.color = diskonNominal > 0 ? '#dc2626' : '#0c4a6e';

    // Info diskon
    const discInfo = document.getElementById('discInfo');
    if (diskonNominal > 0) {
        discInfo.style.display = 'block';
        document.getElementById('discAmount').textContent = 'Rp ' + diskonNominal.toLocaleString('id-ID');
        document.getElementById('discBefore').textContent = 'Rp ' + totalSebelumDiskon.toLocaleString('id-ID');
    } else {
        discInfo.style.display = 'none';
    }

    // Update hidden inputs
    document.getElementById('diskonPersen').value  = diskonPersen;
    document.getElementById('diskonNominal').value = diskonNominal;

    // Update panel lunas
    if (statusAktif === 'LUNAS') {
        document.getElementById('dispTotal').textContent = 'Rp ' + totalAkhir.toLocaleString('id-ID');
        buildQuickBtns();
        hitungKembalian();
    }
}

function getTotal() {
    const txt = document.getElementById('grandTotal').textContent;
    return parseInt(txt.replace(/[^0-9]/g,'')) || 0;
}
function setMetode(el, val) {
    document.querySelectorAll('.pay-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('metodeBayar').value = val;
    // QRIS & Transfer: langsung set paid = total
    if (val !== 'tunai' && statusAktif === 'LUNAS') {
        const total = getTotal();
        document.getElementById('uangInput').value = total;
        hitungKembalian();
    }
}

// Status bayar
let statusAktif = 'BELUM BAYAR';
function setStatus(val) {
    statusAktif = val;
    document.getElementById('statusBayar').value = val;
    const bB = document.getElementById('sBelum');
    const bL = document.getElementById('sLunas');
    const panel = document.getElementById('panelLunas');

    if (val === 'LUNAS') {
        bL.style.opacity = '1'; bB.style.opacity = '.5';
        panel.style.display = 'block';
        buildQuickBtns();
        // Jika metode bukan tunai, isi otomatis
        const metode = document.getElementById('metodeBayar').value;
        if (metode !== 'tunai') {
            document.getElementById('uangInput').value = getTotal();
            hitungKembalian();
        }
    } else {
        bB.style.opacity = '1'; bL.style.opacity = '.5';
        panel.style.display = 'none';
        document.getElementById('paidAmount').value = 0;
    }
}

// Ambil total saat ini
function getTotal() {
    const txt = document.getElementById('grandTotal').textContent;
    return parseInt(txt.replace(/[^0-9]/g,'')) || 0;
}

// Generate nominal cepat
function buildQuickBtns() {
    const total = getTotal();
    if (!total) return;
    const raw = [total, Math.ceil(total/10000)*10000, Math.ceil(total/50000)*50000, 50000, 100000, 200000];
    const nominals = [...new Set(raw)].filter(n => n >= total).sort((a,b)=>a-b).slice(0,5);
    const wrap = document.getElementById('quickBtns');
    wrap.innerHTML = '';
    nominals.forEach(n => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = 'Rp ' + n.toLocaleString('id-ID');
        btn.style.cssText = 'padding:5px 10px;border-radius:7px;border:1.5px solid #e2e8f0;background:white;font-size:11px;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;color:#374151;transition:.15s';
        btn.onmouseover = () => { btn.style.borderColor='#3b82f6'; btn.style.color='#1d4ed8'; };
        btn.onmouseout  = () => { btn.style.borderColor='#e2e8f0'; btn.style.color='#374151'; };
        btn.onclick = () => {
            document.getElementById('uangInput').value = n;
            hitungKembalian();
        };
        wrap.appendChild(btn);
    });
}

// Hitung kembalian
function hitungKembalian() {
    const total    = getTotal();
    const paid     = parseInt(document.getElementById('uangInput').value) || 0;
    const kembalian = paid - total;
    document.getElementById('dispTotal').textContent      = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('dispPaid').textContent       = 'Rp ' + paid.toLocaleString('id-ID');
    document.getElementById('dispKembalian').textContent  = kembalian >= 0 ? 'Rp ' + kembalian.toLocaleString('id-ID') : '⚠️ Kurang';
    document.getElementById('dispKembalian').style.color  = kembalian >= 0 ? '#0c4a6e' : '#dc2626';
    document.getElementById('paidAmount').value = paid;
}

// Loading saat simpan
document.getElementById('trxForm').addEventListener('submit', function() {
    document.getElementById('btnSimpan').classList.add('loading');
});
</script>
</body>
</html>