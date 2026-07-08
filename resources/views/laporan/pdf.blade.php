<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan — Tanah Merah Caffe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f0f2f7; padding:24px; }

        .action-bar {
            display:flex; gap:10px; margin-bottom:20px;
            justify-content:center; flex-wrap:wrap;
        }
        .btn {
            display:inline-flex; align-items:center; gap:7px;
            padding:10px 22px; border-radius:10px; border:none;
            font-size:13px; font-weight:700; cursor:pointer;
            font-family:'Inter',sans-serif; text-decoration:none; transition:.2s;
        }
        .btn:hover { transform:translateY(-1px); }
        .btn-pdf  { background:linear-gradient(135deg,#dc2626,#b91c1c); color:white; box-shadow:0 4px 12px rgba(220,38,38,.3); }
        .btn-back { background:white; color:#374151; border:1.5px solid #e2e8f0; }
        .btn-back:hover { border-color:#1d4ed8; color:#1d4ed8; }

        .doc { max-width:800px; margin:0 auto; background:white; border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,.1); overflow:hidden; }

        /* Header */
        .doc-header {
            background:linear-gradient(135deg,#1565c0,#0a3880);
            padding:28px 32px; display:flex; align-items:center; gap:18px;
            position:relative; overflow:hidden;
        }
        .doc-header::before {
            content:''; position:absolute; inset:0;
            background-image:radial-gradient(rgba(255,255,255,.05) 1px,transparent 1px);
            background-size:20px 20px;
        }
        .doc-logo { width:56px; height:56px; border-radius:50%; border:2px solid rgba(255,255,255,.8); overflow:hidden; flex-shrink:0; position:relative; z-index:1; }
        .doc-logo img { width:100%; height:100%; object-fit:cover; }
        .doc-header-text { position:relative; z-index:1; }
        .doc-title  { font-size:20px; font-weight:800; color:white; letter-spacing:.5px; }
        .doc-sub    { font-size:12px; color:rgba(255,255,255,.65); margin-top:4px; }
        .doc-period { margin-left:auto; position:relative; z-index:1; text-align:right; }
        .doc-period .p1 { font-size:11px; color:rgba(255,255,255,.6); text-transform:uppercase; letter-spacing:.5px; }
        .doc-period .p2 { font-size:14px; font-weight:700; color:white; margin-top:3px; }

        /* Stats */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:0; border-bottom:1px solid #f1f5f9; }
        .stat-item { padding:16px 20px; border-right:1px solid #f1f5f9; }
        .stat-item:last-child { border-right:none; }
        .stat-label { font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:.5px; margin-bottom:5px; }
        .stat-val   { font-size:18px; font-weight:800; color:#0f172a; }
        .stat-sub   { font-size:11px; color:#94a3b8; margin-top:2px; }

        /* Section */
        .section { padding:20px 24px; border-bottom:1px solid #f1f5f9; }
        .section-title { font-size:13px; font-weight:700; color:#0f172a; margin-bottom:14px; display:flex; align-items:center; gap:8px; }

        /* Top produk */
        .prod-item { display:flex; align-items:center; gap:10px; padding:8px 0; border-bottom:1px solid #f8fafc; }
        .prod-item:last-child { border-bottom:none; }
        .prod-rank { width:22px; height:22px; border-radius:6px; font-size:11px; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .prod-name { flex:1; font-size:12px; font-weight:600; color:#0f172a; }
        .prod-bar-wrap { width:120px; }
        .prod-bar-bg { height:4px; background:#f1f5f9; border-radius:4px; }
        .prod-bar-fill { height:100%; border-radius:4px; background:linear-gradient(90deg,#1d4ed8,#60a5fa); }
        .prod-terjual { font-size:11px; font-weight:700; color:#16a34a; width:40px; text-align:right; }
        .prod-pendapatan { font-size:11px; font-weight:700; color:#0f172a; width:90px; text-align:right; }

        /* Tabel */
        .tbl { width:100%; border-collapse:collapse; }
        .tbl th { font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:.5px; padding:8px 12px; border-bottom:1.5px solid #f1f5f9; text-align:left; }
        .tbl td { font-size:12px; padding:10px 12px; border-bottom:1px solid #f8fafc; color:#374151; vertical-align:middle; }
        .tbl tr:last-child td { border-bottom:none; }
        .tbl tr:hover td { background:#fafbff; }

        /* Footer doc */
        .doc-footer { padding:16px 24px; background:#f8fafc; display:flex; justify-content:space-between; align-items:center; }
        .doc-footer-left { font-size:11px; color:#94a3b8; }
        .doc-footer-right { font-size:11px; color:#94a3b8; }

        @media print {
            body { background:white; padding:0; }
            .action-bar { display:none !important; }
            .doc { box-shadow:none; border-radius:0; max-width:100%; }
            .doc-header { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
        }
    </style>
</head>
<body>

<div class="action-bar">
    <a href="{{ route('laporan.index') }}" class="btn btn-back">← Kembali ke Laporan</a>
    <button onclick="window.print()" class="btn btn-pdf">📄 Export / Cetak PDF</button>
</div>

<div class="doc">

    {{-- Header --}}
    <div class="doc-header">
        <div class="doc-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.parentElement.innerHTML='☕'">
        </div>
        <div class="doc-header-text">
            <div class="doc-title">Laporan Penjualan</div>
            <div class="doc-sub">Tanah Merah Caffe · Sistem Point of Sale</div>
        </div>
        <div class="doc-period">
            <div class="p1">Periode Laporan</div>
            <div class="p2">{{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMM') }} — {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMM YYYY') }}</div>
            <div style="font-size:10px;color:rgba(255,255,255,.5);margin-top:4px">Dicetak: {{ now()->isoFormat('D MMM YYYY, H:mm') }}</div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-val" style="font-size:15px">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
            <div class="stat-sub">dari {{ $transaksiLunas }} transaksi lunas</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-val">{{ $totalTransaksi }}</div>
            <div class="stat-sub">dalam periode ini</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Rata-rata/Transaksi</div>
            <div class="stat-val" style="font-size:15px">Rp {{ number_format($rataRata,0,',','.') }}</div>
            <div class="stat-sub">per transaksi lunas</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Belum Bayar</div>
            <div class="stat-val" style="color:#d97706">{{ $transaksiPending }}</div>
            <div class="stat-sub">menunggu pembayaran</div>
        </div>
    </div>

    {{-- Metode Bayar --}}
    <div class="section">
        <div class="section-title">💳 Pendapatan per Metode Bayar</div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">
            @php $totalM = array_sum(array_values($perMetode)) ?: 1; @endphp
            @foreach(['tunai'=>['💵','#1d4ed8','Tunai'],'qris'=>['📱','#16a34a','QRIS'],'transfer'=>['🏦','#d97706','Transfer']] as $key=>$info)
            <div style="background:#f8fafc;border-radius:10px;padding:14px;border:1px solid #f1f5f9">
                <div style="font-size:18px;margin-bottom:6px">{{ $info[0] }}</div>
                <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.4px">{{ $info[2] }}</div>
                <div style="font-size:15px;font-weight:800;color:#0f172a;margin-top:3px">Rp {{ number_format($perMetode[$key],0,',','.') }}</div>
                <div style="height:3px;background:#e2e8f0;border-radius:3px;margin-top:8px">
                    <div style="height:100%;width:{{ round(($perMetode[$key]/$totalM)*100) }}%;background:{{ $info[1] }};border-radius:3px"></div>
                </div>
                <div style="font-size:10px;color:#94a3b8;margin-top:4px">{{ round(($perMetode[$key]/$totalM)*100) }}% dari total</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Top Produk --}}
    @if($topProduk->count() > 0)
    <div class="section">
        <div class="section-title">⭐ Top {{ $topProduk->count() }} Produk Terlaris</div>
        @php $maxTrj = $topProduk->max('total_terjual') ?: 1; @endphp
        @foreach($topProduk as $i => $produk)
        <div class="prod-item">
            <div class="prod-rank" style="background:{{ ['#fef9c3','#f3f4f6','#fdf3e7','#eff6ff','#f0fdf4','#fdf4ff','#fff1f2','#f0fdfa','#fff7ed','#fefce8'][$i] }};color:{{ ['#ca8a04','#6b7280','#d97706','#1d4ed8','#16a34a','#9333ea','#e11d48','#0d9488','#ea580c','#ca8a04'][$i] }}">{{ $i+1 }}</div>
            <div class="prod-name">{{ $produk->name }}</div>
            <div class="prod-bar-wrap">
                <div class="prod-bar-bg">
                    <div class="prod-bar-fill" style="width:{{ round(($produk->total_terjual/$maxTrj)*100) }}%"></div>
                </div>
            </div>
            <div class="prod-terjual">{{ $produk->total_terjual }}x</div>
            <div class="prod-pendapatan">Rp {{ number_format($produk->total_pendapatan,0,',','.') }}</div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Tabel Transaksi --}}
    <div class="section">
        <div class="section-title">🧾 Rincian Transaksi ({{ $transactions->count() }} transaksi)</div>
        <table class="tbl">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $i => $trx)
                <tr>
                    <td style="color:#94a3b8;font-size:11px">{{ $i+1 }}</td>
                    <td style="font-weight:700;font-size:11px">{{ $trx->invoice_number }}</td>
                    <td style="font-size:11px">{{ \Carbon\Carbon::parse($trx->date)->format('d/m/Y') }}<br><span style="color:#94a3b8">{{ $trx->created_at->format('H:i') }}</span></td>
                    <td style="font-size:11px">{{ $trx->user->name ?? 'Admin' }}</td>
                    <td style="font-size:11px">
                        @php $m = $trx->metode_bayar ?? 'tunai'; @endphp
                        {{ $m==='qris'?'📱 QRIS':($m==='transfer'?'🏦 TF':'💵 Tunai') }}
                    </td>
                    <td>
                        @if($trx->status==='LUNAS')
                            <span style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:700">✅ Lunas</span>
                        @else
                            <span style="background:#fefce8;color:#854d0e;border:1px solid #fde68a;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:700">⏳ Pending</span>
                        @endif
                    </td>
                    <td style="text-align:right;font-weight:800;color:#16a34a;font-size:12px">Rp {{ number_format($trx->total_price,0,',','.') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:20px;color:#94a3b8">Tidak ada transaksi</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:#f8fafc">
                    <td colspan="6" style="font-weight:800;color:#0f172a;padding:10px 12px;font-size:13px">TOTAL PENDAPATAN (Lunas)</td>
                    <td style="text-align:right;font-weight:800;font-size:14px;color:#1d4ed8;padding:10px 12px">Rp {{ number_format($totalPendapatan,0,',','.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Footer --}}
    <div class="doc-footer">
        <div class="doc-footer-left">Tanah Merah Caffe · Sistem Point of Sale v2.0</div>
        <div class="doc-footer-right">Dicetak oleh: {{ Auth::user()->name ?? 'Admin' }} · {{ now()->isoFormat('D MMM YYYY') }}</div>
    </div>

</div>
</body>
</html>
