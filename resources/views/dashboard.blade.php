<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard POS - Tanah Merah Caffe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            background: #f0f2f7;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(160deg, #1565c0 0%, #0a3880 60%, #072d6b 100%);
            color: white;
            padding: 0;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow: hidden;
        }

        /* Area logo — tidak ikut scroll */
        .logo {
            flex-shrink: 0;
            text-align: center;
            padding: 28px 20px 22px;
            position: relative;
        }

        .logo::after {
            content: '';
            display: block;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            margin-top: 20px;
        }

        /* Cincin glow di belakang logo */
        .logo-ring {
            position: relative;
            width: 96px;
            height: 96px;
            margin: 0 auto 14px;
        }

        .logo-ring::before {
            content: '';
            position: absolute;
            inset: -5px;
            border-radius: 50%;
            background: conic-gradient(
                rgba(255,255,255,0.6) 0deg,
                rgba(255,255,255,0.05) 120deg,
                rgba(255,255,255,0.4) 240deg,
                rgba(255,255,255,0.6) 360deg
            );
            animation: spin 6s linear infinite;
        }

        .logo-ring::after {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 50%;
            background: linear-gradient(160deg, #1565c0, #072d6b);
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        .logo-ring img {
            position: relative;
            z-index: 1;
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.9);
            box-shadow: 0 6px 24px rgba(0,0,0,0.4);
            display: block;
        }

        .logo h2 {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: white;
            margin-bottom: 5px;
        }

        .logo p {
            font-size: 10px;
            opacity: 0.55;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        /* Area menu — bisa scroll */
        .menu-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 8px 16px 16px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.15) transparent;
        }

        .menu-scroll::-webkit-scrollbar { width: 4px; }
        .menu-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

        .menu-label {
            font-size: 9px;
            opacity: 0.45;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 10px;
            margin: 14px 0 6px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            color: rgba(255,255,255,0.82);
            text-decoration: none;
            padding: 11px 12px;
            margin-bottom: 2px;
            border-radius: 10px;
            transition: 0.2s;
            font-size: 13.5px;
            font-weight: 500;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .menu a.active {
            background: rgba(255,255,255,0.18);
            color: white;
            font-weight: 700;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.12);
        }

        .menu a .icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: 0.2s;
        }

        .menu a.active .icon,
        .menu a:hover .icon {
            background: rgba(255,255,255,0.2);
        }

        .menu a .icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: white;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Logout — tetap di bawah */
        .sidebar-footer {
            flex-shrink: 0;
            padding: 12px 16px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            border: none;
            background: rgba(220,53,69,0.75);
            color: white;
            padding: 11px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13.5px;
            font-weight: 600;
            transition: 0.2s;
            text-align: left;
        }

        .logout-btn:hover { background: #dc3545; }

        .logout-btn .icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .logout-btn .icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: white;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── MAIN CONTENT ── */
        .content {
            margin-left: 260px;
            width: calc(100% - 260px);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOP BAR ── */
        .topbar {
            background: white;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .search-wrap {
            flex: 1;
            max-width: 380px;
            position: relative;
        }

        .search-wrap input {
            width: 100%;
            padding: 10px 16px 10px 40px;
            border: 1.5px solid #e0e5f2;
            border-radius: 10px;
            background: #f5f7fb;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: 0.2s;
        }

        .search-wrap input:focus {
            border-color: #0d6efd;
            background: white;
        }

        .search-wrap .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9aa5be;
            font-size: 16px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-left: auto;
        }

        .datetime-box {
            text-align: right;
        }

        .datetime-box .date {
            font-size: 12px;
            color: #888;
        }

        .datetime-box .time {
            font-size: 16px;
            font-weight: 700;
            color: #0d6efd;
            letter-spacing: 0.5px;
        }

        .notif-btn {
            position: relative;
            background: #f0f2f7;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .notif-btn:hover {
            background: #e3eafc;
        }

        .notif-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 9px;
            height: 9px;
            background: #dc3545;
            border-radius: 50%;
            border: 2px solid white;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .admin-profile:hover {
            background: #f0f2f7;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0d6efd, #084298);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 15px;
            overflow: hidden;
            border: 2px solid #e0e8ff;
        }

        .admin-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .admin-info .name {
            font-size: 13px;
            font-weight: 700;
            color: #222;
        }

        .admin-info .role {
            font-size: 11px;
            color: #888;
        }

        /* ── PAGE BODY ── */
        .page-body {
            padding: 28px;
            flex: 1;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1a1f36;
        }

        .page-header p {
            font-size: 13px;
            color: #888;
            margin-top: 4px;
        }

        /* ── CARDS ── */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        @media (max-width: 1200px) {
            .cards-grid { grid-template-columns: repeat(2, 1fr); }
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 20px 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: 0.25s;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.11);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px;
            height: 100%;
        }

        .card-blue::before   { background: #0d6efd; }
        .card-green::before  { background: #198754; }
        .card-yellow::before { background: #ffc107; }
        .card-red::before    { background: #dc3545; }
        .card-cyan::before   { background: #0dcaf0; }
        .card-purple::before { background: #6f42c1; }
        .card-teal::before   { background: #20c997; }
        .card-orange::before { background: #fd7e14; }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .card-label {
            font-size: 12px;
            color: #888;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .card-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .icon-blue   { background: #e8f0fe; }
        .icon-green  { background: #e6f4ea; }
        .icon-yellow { background: #fff8e1; }
        .icon-red    { background: #fdecea; }
        .icon-cyan   { background: #e0f7fa; }
        .icon-purple { background: #ede7f6; }
        .icon-teal   { background: #e0f2f1; }
        .icon-orange { background: #fff3e0; }

        .card-value {
            font-size: 28px;
            font-weight: 800;
            color: #1a1f36;
            line-height: 1;
            margin-bottom: 6px;
        }

        .card-value.small {
            font-size: 20px;
        }

        .card-change {
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .change-up   { color: #198754; }
        .change-down { color: #dc3545; }

        /* ── BOTTOM ROW ── */
        .bottom-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .panel {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .panel-title {
            font-size: 15px;
            font-weight: 700;
            color: #1a1f36;
        }

        .panel-badge {
            background: #e8f0fe;
            color: #0d6efd;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
        }

        /* Top products table */
        .top-table {
            width: 100%;
            border-collapse: collapse;
        }

        .top-table th {
            text-align: left;
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0 0 10px;
            border-bottom: 1px solid #f0f2f7;
        }

        .top-table td {
            padding: 12px 0;
            font-size: 13px;
            border-bottom: 1px solid #f5f7fb;
            color: #333;
        }

        .top-table tr:last-child td {
            border-bottom: none;
        }

        .rank-badge {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: #e8f0fe;
            color: #0d6efd;
            font-weight: 700;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .rank-badge.gold   { background: #fff8e1; color: #f59e0b; }
        .rank-badge.silver { background: #f3f4f6; color: #6b7280; }
        .rank-badge.bronze { background: #fdf3e7; color: #d97706; }

        .progress-bar-wrap {
            height: 6px;
            background: #f0f2f7;
            border-radius: 10px;
            margin-top: 4px;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #0d6efd, #4d9fff);
        }

        /* Recent transactions */
        .tx-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f5f7fb;
        }

        .tx-item:last-child { border-bottom: none; }

        .tx-avatar {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #e8f0fe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            overflow: hidden;
            border: 1.5px solid #eef0f7;
        }

        .tx-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tx-info .tx-name {
            font-size: 13px;
            font-weight: 600;
            color: #1a1f36;
        }

        .tx-info .tx-time {
            font-size: 11px;
            color: #aaa;
        }

        .tx-amount {
            margin-left: auto;
            font-weight: 700;
            font-size: 13px;
            color: #198754;
        }

        .tx-status {
            font-size: 11px;
            padding: 3px 9px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-lunas   { background: #e6f4ea; color: #198754; }
        .status-pending { background: #fff8e1; color: #f59e0b; }

        /* ── SEARCH DROPDOWN ── */
        .search-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 100%;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.14);
            z-index: 999;
            overflow: hidden;
            border: 1px solid #e8ecf5;
        }

        .search-dropdown.open { display: block; }

        .search-group-label {
            font-size: 10px;
            font-weight: 700;
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 10px 14px 4px;
        }

        .search-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            cursor: pointer;
            transition: 0.15s;
            text-decoration: none;
            color: inherit;
        }

        .search-item:hover { background: #f5f7fb; }

        .search-item-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #f0f2f7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .search-item-text { flex: 1; min-width: 0; }

        .search-item-label {
            font-size: 13px;
            font-weight: 600;
            color: #1a1f36;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-item-sub {
            font-size: 11px;
            color: #aaa;
        }

        .search-item-value {
            font-size: 12px;
            font-weight: 700;
            color: #0d6efd;
            flex-shrink: 0;
        }

        .search-empty {
            padding: 20px;
            text-align: center;
            color: #aaa;
            font-size: 13px;
        }

        .search-loading {
            padding: 16px;
            text-align: center;
            color: #aaa;
            font-size: 13px;
        }

        /* ── NOTIFIKASI DROPDOWN ── */
        .notif-wrap {
            position: relative;
        }

        .notif-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 320px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.14);
            z-index: 999;
            border: 1px solid #e8ecf5;
            overflow: hidden;
        }

        .notif-dropdown.open { display: block; }

        .notif-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px 10px;
            border-bottom: 1px solid #f0f2f7;
        }

        .notif-header span {
            font-size: 14px;
            font-weight: 700;
            color: #1a1f36;
        }

        .notif-count-chip {
            background: #dc3545;
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .notif-list { max-height: 340px; overflow-y: auto; }

        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px;
            border-bottom: 1px solid #f5f7fb;
            text-decoration: none;
            color: inherit;
            transition: 0.15s;
        }

        .notif-item:last-child { border-bottom: none; }
        .notif-item:hover { background: #f5f7fb; }

        .notif-item-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .notif-icon-orange { background: #fff3e0; }
        .notif-icon-red    { background: #fdecea; }

        .notif-item-body { flex: 1; }

        .notif-item-title {
            font-size: 12px;
            font-weight: 700;
            color: #1a1f36;
        }

        .notif-item-pesan {
            font-size: 12px;
            color: #666;
            margin-top: 2px;
        }

        .notif-empty {
            padding: 28px 16px;
            text-align: center;
            color: #aaa;
            font-size: 13px;
        }

        .notif-loading {
            padding: 20px;
            text-align: center;
            color: #aaa;
            font-size: 13px;
        }
    </style>
</head>
<body>

<!-- ── SIDEBAR ── -->
<div class="sidebar">

    <!-- Logo (fixed, tidak scroll) -->
    <div class="logo">
        <div class="logo-ring">
            <img src="{{ asset('images/logo.png') }}" alt="Tanah Merah Caffe">
        </div>
        <h2>Tanah Merah Caffe</h2>
        <p>Sistem Point Of Sale</p>
    </div>

    <!-- Menu (bisa scroll) -->
    <div class="menu-scroll">
        <div class="menu menu-scroll-inner">
            <div class="menu-label">Main Menu</div>

            <a href="/dashboard" class="active">
                <span class="icon">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                </span>
                Dashboard
            </a>

            <a href="/categories">
                <span class="icon">
                    <svg viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
                </span>
                Kategori
            </a>

            <a href="/products">
                <span class="icon">
                    <svg viewBox="0 0 24 24"><path d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1z"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
                </span>
                Produk
            </a>

            <a href="/transactions">
                <span class="icon">
                    <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
                </span>
                Transaksi
            </a>

            <a href="/laporan">
                <span class="icon">
                    <svg viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                </span>
                Laporan
            </a>

            <div class="menu-label">Akun</div>

            <a href="/profile">
                <span class="icon">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                </span>
                Profile
            </a>
        </div>
    </div>

    <!-- Logout (fixed di bawah) -->
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <span class="icon">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </span>
                Logout
            </button>
        </form>
    </div>

</div>

<!-- ── MAIN CONTENT ── -->
<div class="content">

    <!-- TOP BAR -->
    <div class="topbar">
        <!-- Search -->
        <div class="search-wrap" id="search-wrap">
            <span class="search-icon">🔍</span>
            <input
                type="text"
                id="search-input"
                placeholder="Cari produk, transaksi, kategori..."
                autocomplete="off"
            >
            <!-- Dropdown hasil pencarian -->
            <div class="search-dropdown" id="search-dropdown">
                <div class="search-loading" id="search-loading" style="display:none">Mencari...</div>
                <div id="search-results"></div>
            </div>
        </div>

        <div class="topbar-right">
            <!-- Tanggal & Jam -->
            <div class="datetime-box">
                <div class="date" id="date-label">Selasa, 23 Juni 2026</div>
                <div class="time" id="clock-label">00:00:00</div>
            </div>

            <!-- Notifikasi -->
            <div class="notif-wrap">
                <button class="notif-btn" id="notif-btn" title="Notifikasi">
                    🔔
                    <span class="notif-badge" id="notif-badge" style="display:none"></span>
                </button>
                <!-- Dropdown Notifikasi -->
                <div class="notif-dropdown" id="notif-dropdown">
                    <div class="notif-header">
                        <span>🔔 Notifikasi</span>
                        <span class="notif-count-chip" id="notif-count">0</span>
                    </div>
                    <div class="notif-list" id="notif-list">
                        <div class="notif-loading">Memuat...</div>
                    </div>
                </div>
            </div>

            <!-- Admin Profile -->
            <a href="{{ route('profile.edit') }}" class="admin-profile" style="text-decoration:none">
                @php $dPhoto = Auth::user()->photo ?? null; @endphp
                <div class="admin-avatar" style="{{ $dPhoto ? 'padding:0;overflow:hidden;' : '' }}">
                    @if($dPhoto)
                        <img src="{{ asset('uploads/profiles/'.$dPhoto) }}"
                             style="width:100%;height:100%;object-fit:cover;border-radius:50%"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                        <span style="display:none">{{ strtoupper(substr($adminName ?? 'A', 0, 1)) }}</span>
                    @else
                        {{ strtoupper(substr($adminName ?? 'A', 0, 1)) }}
                    @endif
                </div>
                <div class="admin-info">
                    <div class="name">{{ $adminName ?? 'Admin' }}</div>
                    <div class="role">{{ ucfirst(Auth::user()->role ?? 'Administrator') }}</div>
                </div>
            </a>
        </div>
    </div>

    <!-- PAGE BODY -->
    <div class="page-body">

        <div class="page-header">
            <h1>🏠 Dashboard</h1>
            <p>Selamat datang kembali! Berikut ringkasan aktivitas hari ini.</p>
        </div>

        <!-- 8 STAT CARDS -->
        <div class="cards-grid">

            <!-- 1. Total Kategori -->
            <div class="stat-card card-blue">
                <div class="card-top">
                    <span class="card-label">Total Kategori</span>
                    <div class="card-icon icon-blue">📂</div>
                </div>
                <div class="card-value">{{ $totalKategori }}</div>
                <div class="card-change change-up">▲ 1 kategori baru bulan ini</div>
            </div>

            <!-- 2. Total Produk -->
            <div class="stat-card card-green">
                <div class="card-top">
                    <span class="card-label">Total Produk</span>
                    <div class="card-icon icon-green">📦</div>
                </div>
                <div class="card-value">{{ $totalProduk }}</div>
                <div class="card-change change-up">▲ {{ $produkBaru ?? 0 }} produk baru</div>
            </div>

            <!-- 3. Total Transaksi -->
            <div class="stat-card card-yellow">
                <div class="card-top">
                    <span class="card-label">Total Transaksi</span>
                    <div class="card-icon icon-yellow">💰</div>
                </div>
                <div class="card-value">{{ $totalTransaksi }}</div>
                <div class="card-change change-up">▲ Sepanjang waktu</div>
            </div>

            <!-- 4. Pendapatan -->
            <div class="stat-card card-red">
                <div class="card-top">
                    <span class="card-label">Total Pendapatan</span>
                    <div class="card-icon icon-red">💵</div>
                </div>
                <div class="card-value small">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
                <div class="card-change change-up">▲ Akumulasi semua transaksi</div>
            </div>

            <!-- 5. Penjualan Hari Ini -->
            <div class="stat-card card-cyan">
                <div class="card-top">
                    <span class="card-label">Penjualan Hari Ini</span>
                    <div class="card-icon icon-cyan">📅</div>
                </div>
                <div class="card-value small">Rp {{ number_format($penjualanHariIni ?? 0, 0, ',', '.') }}</div>
                <div class="card-change change-up">▲ {{ $transaksiHariIni ?? 0 }} transaksi hari ini</div>
            </div>

            <!-- 6. Penjualan Bulan Ini -->
            <div class="stat-card card-purple">
                <div class="card-top">
                    <span class="card-label">Penjualan Bulan Ini</span>
                    <div class="card-icon icon-purple">📈</div>
                </div>
                <div class="card-value small">Rp {{ number_format($penjualanBulanIni ?? 0, 0, ',', '.') }}</div>
                <div class="card-change change-up">▲ Bulan {{ date('F Y') }}</div>
            </div>

            <!-- 7. Total Pelanggan -->
            <div class="stat-card card-teal">
                <div class="card-top">
                    <span class="card-label">Total Pelanggan</span>
                    <div class="card-icon icon-teal">👥</div>
                </div>
                <div class="card-value">{{ $totalPelanggan ?? 0 }}</div>
                <div class="card-change change-up">▲ {{ $pelangganBaru ?? 0 }} pelanggan baru</div>
            </div>

            <!-- 8. Produk Terlaris -->
            <div class="stat-card card-orange">
                <div class="card-top">
                    <span class="card-label">Produk Terlaris</span>
                    <div class="card-icon icon-orange">⭐</div>
                </div>
                <div class="card-value small" style="font-size:16px; font-weight:700; color:#1a1f36; padding-top:4px;">
                    {{ $produkTerlaris ?? 'Kopi Arabica' }}
                </div>
                <div class="card-change change-up">▲ {{ $terjualTerlaris ?? 0 }} terjual bulan ini</div>
            </div>

        </div>

        <!-- BOTTOM ROW: Top Produk + Transaksi Terakhir -->
        <div class="bottom-row">

            <!-- Top 5 Produk -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">⭐ Top Produk Terlaris</span>
                    <span class="panel-badge">Bulan Ini</span>
                </div>
                <table class="top-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Terjual</th>
                            <th style="text-align:right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProduk ?? [] as $index => $produk)
                        <tr>
                            <td>
                                <span class="rank-badge {{ $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) }}">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td>{{ $produk->name }}</td>
                            <td>
                                {{ $produk->total_terjual }}x
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill" style="width: {{ min(100, $produk->persen ?? 70) }}%"></div>
                                </div>
                            </td>
                            <td style="text-align:right; font-weight:600">Rp {{ number_format($produk->pendapatan_produk, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach

                        {{-- Data dummy untuk preview tampilan --}}
                        @if(empty($topProduk) || count($topProduk) == 0)
                        <tr>
                            <td><span class="rank-badge gold">1</span></td>
                            <td>Kopi Arabica</td>
                            <td>142x<div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:100%"></div></div></td>
                            <td style="text-align:right; font-weight:600">Rp 2.840.000</td>
                        </tr>
                        <tr>
                            <td><span class="rank-badge silver">2</span></td>
                            <td>Es Teh Manis</td>
                            <td>98x<div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:69%"></div></div></td>
                            <td style="text-align:right; font-weight:600">Rp 980.000</td>
                        </tr>
                        <tr>
                            <td><span class="rank-badge bronze">3</span></td>
                            <td>Roti Bakar</td>
                            <td>75x<div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:53%"></div></div></td>
                            <td style="text-align:right; font-weight:600">Rp 1.125.000</td>
                        </tr>
                        <tr>
                            <td><span class="rank-badge">4</span></td>
                            <td>Cappuccino</td>
                            <td>60x<div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:42%"></div></div></td>
                            <td style="text-align:right; font-weight:600">Rp 1.800.000</td>
                        </tr>
                        <tr>
                            <td><span class="rank-badge">5</span></td>
                            <td>Jus Alpukat</td>
                            <td>44x<div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:31%"></div></div></td>
                            <td style="text-align:right; font-weight:600">Rp 880.000</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Transaksi Terakhir -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">💰 Transaksi Terakhir</span>
                    <a href="{{ route('transactions.index') }}" class="panel-badge" style="text-decoration:none">Lihat Semua →</a>
                </div>

                @forelse($transaksiTerakhir as $tx)
                @php
                    $firstDetail = $tx->details->first();
                    $firstProduct = $firstDetail?->product;
                    $totalItem = $tx->details->sum('qty');
                    $jumlahProduk = $tx->details->count();
                @endphp
                <a class="tx-item" href="{{ route('transactions.show', $tx->id) }}" style="text-decoration:none; color:inherit">
                    {{-- Foto produk pertama --}}
                    <div class="tx-avatar">
                        @if($firstProduct?->photo)
                            <img src="{{ asset('uploads/' . $firstProduct->photo) }}" alt="{{ $firstProduct->name }}">
                        @else
                            ☕
                        @endif
                    </div>
                    <div class="tx-info" style="flex:1; min-width:0">
                        <div class="tx-name">{{ $tx->invoice_number }}</div>
                        <div class="tx-time">
                            {{ $firstProduct?->name ?? 'Produk' }}
                            @if($jumlahProduk > 1)
                                <span style="color:#0d6efd">+{{ $jumlahProduk - 1 }} lainnya</span>
                            @endif
                            · {{ $totalItem }} item · {{ $tx->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <div style="display:flex; flex-direction:column; align-items:flex-end; gap:4px; flex-shrink:0">
                        <span class="tx-status {{ $tx->status === 'LUNAS' ? 'status-lunas' : 'status-pending' }}">
                            {{ $tx->status }}
                        </span>
                        <div class="tx-amount">+Rp {{ number_format($tx->total_price, 0, ',', '.') }}</div>
                    </div>
                </a>
                @empty
                <div style="text-align:center; padding:30px 0; color:#aaa; font-size:13px;">
                    Belum ada transaksi hari ini
                </div>
                @endforelse
            </div>

        </div>

        <!-- BARIS BAWAH: Stok Menipis -->
        @if($stokMenipis->count() > 0)
        <div style="margin-top:18px;">
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">⚠️ Stok Produk Menipis</span>
                    <span class="panel-badge" style="background:#fdecea; color:#dc3545;">Perlu Restock</span>
                </div>
                <table class="top-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th style="text-align:right">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stokMenipis as $produk)
                        <tr>
                            <td style="font-weight:600">{{ $produk->name }}</td>
                            <td style="color:#888">{{ $produk->category->name ?? '-' }}</td>
                            <td style="text-align:right">
                                <span style="background:#fdecea; color:#dc3545; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">
                                    {{ $produk->stock }} sisa
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- ══ GRAFIK SECTION ══ -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

        <!-- Baris Grafik 1: Penjualan 7 Hari + Donut Status -->
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:18px;margin-top:18px">

            <!-- Grafik 7 Hari -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">📈 Penjualan 7 Hari Terakhir</span>
                    <div style="display:flex;gap:6px">
                        <button onclick="toggleDash('bar')" id="dBtnBar"
                            style="padding:4px 11px;border-radius:7px;border:1.5px solid #0d6efd;background:#e8f0fe;color:#0d6efd;font-size:11px;font-weight:600;cursor:pointer;font-family:'Segoe UI',sans-serif">
                            Bar
                        </button>
                        <button onclick="toggleDash('line')" id="dBtnLine"
                            style="padding:4px 11px;border-radius:7px;border:1.5px solid #e0e5f2;background:white;color:#9aa5be;font-size:11px;font-weight:600;cursor:pointer;font-family:'Segoe UI',sans-serif">
                            Line
                        </button>
                    </div>
                </div>
                <canvas id="grafik7Hari" height="160"></canvas>
            </div>

            <!-- Donut Status + Metode -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">🥧 Status & Metode</span>
                    <span class="panel-badge">Total</span>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div>
                        <div style="font-size:11px;font-weight:600;color:#888;text-align:center;margin-bottom:8px">STATUS</div>
                        <canvas id="donutStatus" height="120"></canvas>
                        <div style="margin-top:8px;display:flex;flex-direction:column;gap:4px">
                            <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#333">
                                <div style="width:8px;height:8px;border-radius:2px;background:#198754;flex-shrink:0"></div>
                                Lunas ({{ $jumlahLunas }})
                            </div>
                            <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#333">
                                <div style="width:8px;height:8px;border-radius:2px;background:#ffc107;flex-shrink:0"></div>
                                Pending ({{ $jumlahBelumBayar }})
                            </div>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:600;color:#888;text-align:center;margin-bottom:8px">METODE</div>
                        <canvas id="donutMetode" height="120"></canvas>
                        <div style="margin-top:8px;display:flex;flex-direction:column;gap:4px">
                            <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#333">
                                <div style="width:8px;height:8px;border-radius:2px;background:#0d6efd;flex-shrink:0"></div>
                                Tunai ({{ $metodeTunai }})
                            </div>
                            <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#333">
                                <div style="width:8px;height:8px;border-radius:2px;background:#198754;flex-shrink:0"></div>
                                QRIS ({{ $metodeQris }})
                            </div>
                            <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#333">
                                <div style="width:8px;height:8px;border-radius:2px;background:#ffc107;flex-shrink:0"></div>
                                Transfer ({{ $metodeTransfer }})
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Grafik 2: 12 Bulan + Per Jam -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:18px">

            <!-- 12 Bulan -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">📊 Pendapatan 12 Bulan</span>
                    <span class="panel-badge">
                        {{ $growthPersen >= 0 ? '▲' : '▼' }} {{ abs($growthPersen) }}% vs bulan lalu
                    </span>
                </div>
                <canvas id="grafik12Bulan" height="160"></canvas>
            </div>

            <!-- Per Jam -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">🕐 Jam Tersibuk Hari Ini</span>
                    <span class="panel-badge">{{ now()->format('d M Y') }}</span>
                </div>
                <canvas id="grafikPerJam" height="160"></canvas>
            </div>
        </div>

    </div><!-- /page-body -->
</div><!-- /content -->

<script>
    // ── GRAFIK DASHBOARD ──
    const g7Labels = @json(collect($grafik7Hari)->pluck('label'));
    const g7Pend   = @json(collect($grafik7Hari)->pluck('pendapatan'));
    const g7Trx    = @json(collect($grafik7Hari)->pluck('transaksi'));
    const g12Labels= @json(collect($grafik12Bulan)->pluck('label'));
    const g12Pend  = @json(collect($grafik12Bulan)->pluck('pendapatan'));
    const gjLabels = @json(collect($grafikPerJam)->pluck('label'));
    const gjTrx    = @json(collect($grafikPerJam)->pluck('transaksi'));

    // Grafik 7 Hari
    let dashChartInst;
    function toggleDash(type) {
        if (dashChartInst) dashChartInst.destroy();
        dashChartInst = new Chart(document.getElementById('grafik7Hari').getContext('2d'), {
            type: type,
            data: {
                labels: g7Labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: g7Pend,
                    backgroundColor: type==='bar' ? 'rgba(13,110,253,0.15)' : 'rgba(13,110,253,0.08)',
                    borderColor: '#0d6efd',
                    borderWidth: 2,
                    borderRadius: type==='bar' ? 6 : 0,
                    fill: type==='line',
                    tension: 0.4,
                    pointBackgroundColor: '#0d6efd',
                    pointRadius: type==='line' ? 4 : 0,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display:false },
                    tooltip: { callbacks: { label: c => 'Rp '+c.raw.toLocaleString('id-ID') } }
                },
                scales: {
                    y: {
                        beginAtZero:true,
                        grid:{ color:'#f0f2f7' },
                        ticks:{ font:{family:'Segoe UI',size:11}, callback: v => v>=1000000?(v/1000000).toFixed(1)+'jt':(v/1000).toFixed(0)+'rb' }
                    },
                    x: { grid:{display:false}, ticks:{font:{family:'Segoe UI',size:11}} }
                }
            }
        });
        document.getElementById('dBtnBar').style.background  = type==='bar'?'#e8f0fe':'white';
        document.getElementById('dBtnBar').style.borderColor = type==='bar'?'#0d6efd':'#e0e5f2';
        document.getElementById('dBtnBar').style.color       = type==='bar'?'#0d6efd':'#9aa5be';
        document.getElementById('dBtnLine').style.background  = type==='line'?'#e8f0fe':'white';
        document.getElementById('dBtnLine').style.borderColor = type==='line'?'#0d6efd':'#e0e5f2';
        document.getElementById('dBtnLine').style.color       = type==='line'?'#0d6efd':'#9aa5be';
    }
    toggleDash('bar');

    // Donut Status
    new Chart(document.getElementById('donutStatus').getContext('2d'), {
        type:'doughnut',
        data:{
            labels:['Lunas','Belum Bayar'],
            datasets:[{ data:[{{ $jumlahLunas }},{{ $jumlahBelumBayar }}], backgroundColor:['#198754','#ffc107'], borderWidth:0, hoverOffset:4 }]
        },
        options:{ responsive:true, cutout:'68%', plugins:{ legend:{display:false}, tooltip:{ callbacks:{ label: c=>c.label+': '+c.raw } } } }
    });

    // Donut Metode
    new Chart(document.getElementById('donutMetode').getContext('2d'), {
        type:'doughnut',
        data:{
            labels:['Tunai','QRIS','Transfer'],
            datasets:[{ data:[{{ $metodeTunai }},{{ $metodeQris }},{{ $metodeTransfer }}], backgroundColor:['#0d6efd','#198754','#ffc107'], borderWidth:0, hoverOffset:4 }]
        },
        options:{ responsive:true, cutout:'68%', plugins:{ legend:{display:false} } }
    });

    // Grafik 12 Bulan
    new Chart(document.getElementById('grafik12Bulan').getContext('2d'), {
        type:'bar',
        data:{
            labels:g12Labels,
            datasets:[{
                label:'Pendapatan',
                data:g12Pend,
                backgroundColor:'rgba(25,135,84,0.15)',
                borderColor:'#198754',
                borderWidth:2,
                borderRadius:5,
            }]
        },
        options:{
            responsive:true,
            plugins:{ legend:{display:false}, tooltip:{ callbacks:{ label: c=>'Rp '+c.raw.toLocaleString('id-ID') } } },
            scales:{
                y:{ beginAtZero:true, grid:{color:'#f0f2f7'}, ticks:{ font:{family:'Segoe UI',size:10}, callback: v=>v>=1000000?(v/1000000).toFixed(1)+'jt':(v/1000).toFixed(0)+'rb' } },
                x:{ grid:{display:false}, ticks:{font:{family:'Segoe UI',size:10}} }
            }
        }
    });

    // Grafik Per Jam
    new Chart(document.getElementById('grafikPerJam').getContext('2d'), {
        type:'bar',
        data:{
            labels:gjLabels,
            datasets:[{
                label:'Transaksi',
                data:gjTrx,
                backgroundColor: gjTrx.map(v => v === Math.max(...gjTrx) ? 'rgba(220,53,69,0.7)' : 'rgba(13,110,253,0.15)'),
                borderColor: gjTrx.map(v => v === Math.max(...gjTrx) ? '#dc3545' : '#0d6efd'),
                borderWidth:2,
                borderRadius:5,
            }]
        },
        options:{
            responsive:true,
            plugins:{ legend:{display:false}, tooltip:{ callbacks:{ label: c=>c.raw+' transaksi' } } },
            scales:{
                y:{ beginAtZero:true, grid:{color:'#f0f2f7'}, ticks:{font:{family:'Segoe UI',size:11},stepSize:1} },
                x:{ grid:{display:false}, ticks:{font:{family:'Segoe UI',size:10}, maxRotation:45} }
            }
        }
    });
    function updateClock() {
        const now = new Date();
        const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        document.getElementById('date-label').textContent =
            `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        document.getElementById('clock-label').textContent =
            now.toLocaleTimeString('id-ID');
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ── LIVE SEARCH ──
    const searchInput    = document.getElementById('search-input');
    const searchDropdown = document.getElementById('search-dropdown');
    const searchResults  = document.getElementById('search-results');
    const searchLoading  = document.getElementById('search-loading');

    let searchTimer = null;

    searchInput.addEventListener('input', function () {
        const q = this.value.trim();

        clearTimeout(searchTimer);

        if (q.length < 2) {
            searchDropdown.classList.remove('open');
            return;
        }

        searchDropdown.classList.add('open');
        searchLoading.style.display = 'block';
        searchResults.innerHTML = '';

        searchTimer = setTimeout(() => doSearch(q), 300);
    });

    async function doSearch(q) {
        try {
            const res  = await fetch(`/search?q=${encodeURIComponent(q)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            searchLoading.style.display = 'none';
            renderSearchResults(data.results);
        } catch (e) {
            searchLoading.style.display = 'none';
            searchResults.innerHTML = '<div class="search-empty">Terjadi kesalahan.</div>';
        }
    }

    function renderSearchResults(results) {
        if (!results || results.length === 0) {
            searchResults.innerHTML = '<div class="search-empty">Tidak ditemukan hasil.</div>';
            return;
        }

        // Kelompokkan berdasar type
        const groups = {};
        results.forEach(r => {
            if (!groups[r.type]) groups[r.type] = [];
            groups[r.type].push(r);
        });

        const labelMap = { product: '📦 Produk', transaction: '🧾 Transaksi', category: '📂 Kategori' };
        let html = '';

        Object.entries(groups).forEach(([type, items]) => {
            html += `<div class="search-group-label">${labelMap[type] ?? type}</div>`;
            items.forEach(item => {
                html += `
                <a class="search-item" href="${item.url}">
                    <div class="search-item-icon">${item.icon}</div>
                    <div class="search-item-text">
                        <div class="search-item-label">${escHtml(item.label)}</div>
                        <div class="search-item-sub">${escHtml(item.sub)}</div>
                    </div>
                    ${item.value ? `<div class="search-item-value">${escHtml(item.value)}</div>` : ''}
                </a>`;
            });
        });

        searchResults.innerHTML = html;
    }

    // Tutup search saat klik di luar
    document.addEventListener('click', function (e) {
        if (!document.getElementById('search-wrap').contains(e.target)) {
            searchDropdown.classList.remove('open');
        }
    });

    // ── NOTIFIKASI ──
    const notifBtn      = document.getElementById('notif-btn');
    const notifDropdown = document.getElementById('notif-dropdown');
    const notifList     = document.getElementById('notif-list');
    const notifBadge    = document.getElementById('notif-badge');
    const notifCount    = document.getElementById('notif-count');

    let notifLoaded = false;

    notifBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = notifDropdown.classList.toggle('open');
        if (isOpen && !notifLoaded) {
            loadNotifications();
        }
    });

    // Tutup notif saat klik di luar
    document.addEventListener('click', function (e) {
        if (!notifBtn.closest('.notif-wrap').contains(e.target)) {
            notifDropdown.classList.remove('open');
        }
    });

    async function loadNotifications() {
        try {
            const res  = await fetch('/notifications', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            notifLoaded = true;
            renderNotifications(data);
        } catch (e) {
            notifList.innerHTML = '<div class="notif-empty">Gagal memuat notifikasi.</div>';
        }
    }

    function renderNotifications(data) {
        // Update badge
        notifCount.textContent = data.total;
        if (data.total > 0) {
            notifBadge.style.display = 'block';
        } else {
            notifBadge.style.display = 'none';
        }

        if (!data.notifs || data.notifs.length === 0) {
            notifList.innerHTML = '<div class="notif-empty">✅ Tidak ada notifikasi baru.</div>';
            return;
        }

        let html = '';
        data.notifs.forEach(n => {
            const iconClass = n.warna === 'orange' ? 'notif-icon-orange' : 'notif-icon-red';
            html += `
            <a class="notif-item" href="${n.url}">
                <div class="notif-item-icon ${iconClass}">${n.icon}</div>
                <div class="notif-item-body">
                    <div class="notif-item-title">${escHtml(n.judul)}</div>
                    <div class="notif-item-pesan">${escHtml(n.pesan)}</div>
                </div>
            </a>`;
        });

        notifList.innerHTML = html;
    }

    // Cek badge notif saat halaman load (tanpa buka dropdown)
    async function checkNotifBadge() {
        try {
            const res  = await fetch('/notifications', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            if (data.total > 0) {
                notifBadge.style.display = 'block';
                notifCount.textContent = data.total;
            }
        } catch (e) {}
    }
    checkNotifBadge();

    // Helper: escape HTML
    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
</script>

</body>
</html>