<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $transaction->invoice_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family:'Inter',sans-serif;
            background:#f0f2f7;
            min-height:100vh;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:flex-start;
            padding:30px 20px;
        }

        /* ── Tombol Aksi (hilang saat print) ── */
        .action-bar {
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            margin-bottom:24px;
            padding:8px;
            background:white;
            border-radius:16px;
            box-shadow:0 4px 20px rgba(15,23,42,.06), 0 1px 2px rgba(15,23,42,.04);
            border:1px solid #f1f5f9;
        }
        .action-group {
            display:flex; align-items:center; gap:6px;
        }
        .action-divider {
            width:1px; height:26px; background:#e5e9f0; margin:0 4px;
        }
        .btn {
            display:inline-flex; align-items:center; justify-content:center; gap:6px;
            height:38px; padding:0 16px; border-radius:10px; border:none;
            font-size:12.5px; font-weight:600; letter-spacing:.1px; cursor:pointer;
            font-family:'Inter',sans-serif; text-decoration:none; white-space:nowrap;
            transition:transform .15s ease, box-shadow .15s ease, background .15s ease;
        }
        .btn:active { transform:translateY(0) scale(.98); }
        .btn:hover  { transform:translateY(-1px); }
        .btn-icon   { font-size:14px; line-height:1; }

        .btn-back {
            background:#f8fafc; color:#475569; border:1px solid #e5e9f0;
        }
        .btn-back:hover { background:#eff6ff; border-color:#bfdbfe; color:#1d4ed8; }

        .btn-print {
            background:linear-gradient(135deg,#16a34a,#15803d); color:white;
            box-shadow:0 3px 10px rgba(22,163,74,.28);
        }
        .btn-print:hover { box-shadow:0 6px 16px rgba(22,163,74,.35); }

        .btn-download {
            background:linear-gradient(135deg,#7c3aed,#6d28d9); color:white;
            box-shadow:0 3px 10px rgba(124,58,237,.28);
        }
        .btn-download:hover { box-shadow:0 6px 16px rgba(124,58,237,.35); }

        .btn-wa {
            background:linear-gradient(135deg,#25d366,#128c7e); color:white;
            box-shadow:0 3px 10px rgba(37,211,102,.28);
        }
        .btn-wa:hover { box-shadow:0 6px 16px rgba(37,211,102,.35); }

        .btn:disabled { opacity:.65; cursor:not-allowed; transform:none; }

        @media (max-width:480px) {
            .action-bar { flex-wrap:wrap; border-radius:14px; }
            .action-divider { display:none; }
            .btn { flex:1 1 auto; }
        }

        /* ── Wrapper Struk ── */
        .struk-wrap {
            width:100%; max-width:420px;
        }

        /* ── Struk Utama ── */
        .struk {
            background:white;
            border-radius:16px;
            box-shadow:0 8px 32px rgba(0,0,0,.12);
            overflow:hidden;
            position:relative;
        }

        /* Header gradient */
        .struk-header {
            background:linear-gradient(135deg,#1565c0,#0a3880);
            padding:24px 24px 20px;
            text-align:center;
            position:relative;
            overflow:hidden;
        }
        .struk-header::before {
            content:'';
            position:absolute; inset:0;
            background-image:radial-gradient(rgba(255,255,255,.06) 1px,transparent 1px);
            background-size:18px 18px;
        }
        .struk-logo {
            position:relative; z-index:1;
            width:60px; height:60px; border-radius:50%;
            border:2px solid rgba(255,255,255,.8);
            margin:0 auto 12px;
            overflow:hidden; background:#0a3880;
        }
        .struk-logo img { width:100%; height:100%; object-fit:cover; }
        .struk-cafe-name {
            position:relative; z-index:1;
            font-size:18px; font-weight:800; color:white;
            letter-spacing:1px; text-transform:uppercase;
        }
        .struk-tagline {
            position:relative; z-index:1;
            font-size:11px; color:rgba(255,255,255,.6);
            letter-spacing:1.5px; text-transform:uppercase;
            margin-top:4px;
        }

        /* Status badge */
        .status-badge {
            position:relative; z-index:1;
            display:inline-flex; align-items:center; gap:5px;
            margin-top:14px; padding:5px 16px;
            border-radius:20px; font-size:12px; font-weight:700;
        }
        .status-lunas   { background:rgba(34,197,94,.2); color:#4ade80; border:1px solid rgba(34,197,94,.3); }
        .status-pending { background:rgba(251,191,36,.2); color:#fbbf24; border:1px solid rgba(251,191,36,.3); }

        /* Body */
        .struk-body { padding:20px 22px; }

        /* Info row */
        .info-row {
            display:flex; justify-content:space-between; align-items:center;
            padding:7px 0; border-bottom:1px solid #f8fafc;
            font-size:12px;
        }
        .info-row:last-child { border-bottom:none; }
        .info-label { color:#94a3b8; font-weight:500; }
        .info-val   { color:#0f172a; font-weight:600; text-align:right; }

        /* Divider dashed */
        .dash { border:none; border-top:1.5px dashed #e2e8f0; margin:16px 0; }

        /* Section title */
        .sec-title {
            font-size:10px; font-weight:700; color:#94a3b8;
            text-transform:uppercase; letter-spacing:1px;
            text-align:center; margin-bottom:12px;
        }

        /* Item */
        .item { padding:10px 0; border-bottom:1px solid #f8fafc; }
        .item:last-child { border-bottom:none; }
        .item-top { display:flex; align-items:flex-start; gap:10px; }
        .item-foto {
            width:36px; height:36px; border-radius:8px;
            object-fit:cover; flex-shrink:0; background:#f1f5f9;
            display:flex; align-items:center; justify-content:center;
            font-size:16px;
        }
        .item-foto img { width:36px; height:36px; border-radius:8px; object-fit:cover; }
        .item-nama { font-size:13px; font-weight:600; color:#0f172a; }
        .item-kat  { font-size:10px; color:#94a3b8; margin-top:1px; }
        .item-calc {
            display:flex; justify-content:space-between;
            font-size:12px; color:#64748b; margin-top:5px;
        }
        .item-sub { font-weight:700; color:#0f172a; }

        /* Total box */
        .total-box {
            background:linear-gradient(135deg,#f0f9ff,#e0f2fe);
            border:1px solid #bae6fd; border-radius:12px;
            padding:14px 16px; margin-top:16px;
        }
        .total-row { display:flex; justify-content:space-between; font-size:13px; margin-bottom:8px; }
        .total-row:last-child { margin-bottom:0; }
        .total-label { color:#0369a1; }
        .total-val   { font-weight:700; color:#0c4a6e; }
        .grand-row   { padding-top:8px; border-top:1px solid #bae6fd; margin-top:8px; }
        .grand-label { font-size:14px; font-weight:700; color:#0369a1; }
        .grand-val   { font-size:20px; font-weight:800; color:#0c4a6e; }

        /* Metode badge */
        .metode-badge {
            display:inline-flex; align-items:center; gap:5px;
            background:#f1f5f9; border:1px solid #e2e8f0;
            border-radius:20px; padding:4px 12px;
            font-size:11px; font-weight:600; color:#475569;
        }

        /* Kembalian highlight */
        .kembalian-box {
            background:#f0fdf4; border:1px solid #bbf7d0;
            border-radius:10px; padding:12px 14px; margin-top:10px;
            display:flex; justify-content:space-between; align-items:center;
        }
        .kembalian-label { font-size:13px; font-weight:700; color:#15803d; }
        .kembalian-val   { font-size:18px; font-weight:800; color:#15803d; }

        /* Footer */
        .struk-footer {
            background:#f8fafc; border-top:1.5px dashed #e2e8f0;
            padding:18px 22px; text-align:center;
        }
        .footer-msg   { font-size:13px; color:#374151; font-weight:600; margin-bottom:4px; }
        .footer-quote { font-size:11px; color:#94a3b8; font-style:italic; line-height:1.5; }
        .footer-thx   { font-size:14px; font-weight:800; color:#1565c0; margin-top:12px; letter-spacing:1px; }

        /* QR code placeholder */
        .qr-wrap {
            margin-top:14px;
            display:flex; flex-direction:column; align-items:center; gap:6px;
        }
        .qr-box {
            width:72px; height:72px; border:2px solid #e2e8f0;
            border-radius:10px; display:flex; align-items:center;
            justify-content:center; font-size:36px; background:white;
        }
        .qr-label { font-size:10px; color:#94a3b8; }

        /* ── PRINT STYLES ── */
        @media print {
            body { background:white; padding:0; }
            .action-bar { display:none !important; }
            .struk { box-shadow:none; border-radius:0; }
            .struk-header { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .total-box { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .kembalian-box { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
        }
    </style>
</head>
<body>

{{-- Tombol Aksi --}}
<div class="action-bar">
    <div class="action-group">
        <a href="{{ route('transactions.index') }}" class="btn btn-back">
            <span class="btn-icon">←</span> Kembali
        </a>
        <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-back">
            <span class="btn-icon">📄</span> Detail
        </a>
    </div>

    <div class="action-divider"></div>

    <div class="action-group">
        <button onclick="window.print()" class="btn btn-print">
            <span class="btn-icon">🖨️</span> Cetak Struk
        </button>
        <button onclick="downloadStrukGambar()" class="btn btn-download" id="btnDownload">
            <span class="btn-icon">🖼️</span> Unduh Gambar
        </button>
        <button onclick="kirimWAGambar()" class="btn btn-wa" id="btnWA">
            <span class="btn-icon">📱</span> Kirim WA
        </button>
    </div>
</div>

<div class="struk-wrap">
<div class="struk" id="strukCapture">

    {{-- Header --}}
    <div class="struk-header">
        <div class="struk-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo"
                 onerror="this.parentElement.innerHTML='☕'">
        </div>
        <div class="struk-cafe-name">Tanah Merah Caffe</div>
        <div class="struk-tagline">Point of Sale System</div>

        <div>
            @if($transaction->status === 'LUNAS')
                <span class="status-badge status-lunas">✅ LUNAS</span>
            @else
                <span class="status-badge status-pending">⏳ BELUM BAYAR</span>
            @endif
        </div>
    </div>

    {{-- Info Transaksi --}}
    <div class="struk-body">
        <div style="margin-bottom:14px">
            <div class="info-row">
                <span class="info-label">No. Invoice</span>
                <span class="info-val" style="font-size:11px">{{ $transaction->invoice_number }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-val">{{ \Carbon\Carbon::parse($transaction->date)->isoFormat('D MMM YYYY') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Waktu</span>
                <span class="info-val">{{ $transaction->created_at->format('H:i') }} WIB</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kasir</span>
                <span class="info-val">{{ $transaction->user->name ?? 'Admin' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Metode</span>
                <span class="info-val">
                    @php $m = $transaction->metode_bayar ?? 'tunai'; @endphp
                    <span class="metode-badge">
                        {{ $m === 'qris' ? '📱 QRIS' : ($m === 'transfer' ? '🏦 Transfer Bank' : '💵 Tunai') }}
                    </span>
                </span>
            </div>
        </div>

        <hr class="dash">
        <div class="sec-title">🛍️ Detail Pesanan</div>

        {{-- Item --}}
        @foreach($transaction->details as $detail)
        <div class="item">
            <div class="item-top">
                @if($detail->product?->photo)
                    <img src="{{ asset('uploads/'.$detail->product->photo) }}"
                         style="width:36px;height:36px;border-radius:8px;object-fit:cover;flex-shrink:0"
                         onerror="this.style.display='none'">
                @else
                    <div class="item-foto">📦</div>
                @endif
                <div style="flex:1">
                    <div class="item-nama">{{ $detail->product->name ?? 'Produk' }}</div>
                    <div class="item-kat">{{ $detail->product->category->name ?? '' }}</div>
                </div>
            </div>
            <div class="item-calc">
                <span>{{ $detail->qty }} × Rp {{ number_format($detail->product->price ?? 0, 0, ',', '.') }}</span>
                <span class="item-sub">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach

        {{-- Total --}}
        <div class="total-box">
            <div class="total-row">
                <span class="total-label">Subtotal ({{ $transaction->details->count() }} item)</span>
                <span class="total-val">Rp {{ number_format($transaction->total_sebelum_diskon ?? $transaction->total_price, 0, ',', '.') }}</span>
            </div>
            @if(($transaction->diskon_nominal ?? 0) > 0)
            <div class="total-row">
                <span class="total-label">
                    Diskon
                    @if(($transaction->diskon_persen ?? 0) > 0)
                        ({{ $transaction->diskon_persen }}%)
                    @endif
                </span>
                <span class="total-val" style="color:#dc2626">− Rp {{ number_format($transaction->diskon_nominal, 0, ',', '.') }}</span>
            </div>
            @else
            <div class="total-row">
                <span class="total-label">Diskon</span>
                <span class="total-val">Rp 0</span>
            </div>
            @endif
            <div class="total-row grand-row">
                <span class="grand-label">TOTAL</span>
                <span class="grand-val">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Pembayaran --}}
        @if($transaction->paid_amount > 0)
        <div style="margin-top:10px">
            <div class="total-row" style="margin-bottom:0">
                <span style="font-size:12px;color:#64748b">Dibayar</span>
                <span style="font-size:13px;font-weight:700;color:#0f172a">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
        </div>
        <div class="kembalian-box">
            <span class="kembalian-label">💚 Kembalian</span>
            <span class="kembalian-val">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
        @endif

        {{-- QR --}}
        <div class="qr-wrap">
            <div class="qr-box">🔲</div>
            <div class="qr-label">Scan untuk verifikasi</div>
        </div>

    </div>

    {{-- Footer --}}
    <div class="struk-footer">
        <div class="footer-msg">Terima kasih telah mengunjungi kami!</div>
        <div class="footer-quote">
            "Secangkir kopi buat relasi yang menumbuhkan rasa cinta"
        </div>
        <div class="footer-thx">— TANAH MERAH CAFFE —</div>
        <div style="font-size:10px;color:#cbd5e1;margin-top:8px">
            {{ now()->isoFormat('D MMM YYYY, H:mm') }} WIB
        </div>
    </div>

</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
// Auto print jika dari parameter URL
@if(request()->get('print') === '1')
    window.onload = () => setTimeout(() => window.print(), 500);
@endif

// Generate gambar struk pakai html2canvas
async function generateStrukImage() {
    const el = document.getElementById('strukCapture');
    const canvas = await html2canvas(el, {
        scale: 3, // resolusi tinggi (retina quality)
        backgroundColor: '#ffffff',
        useCORS: true,
        logging: false,
    });
    return canvas;
}

// Unduh struk sebagai gambar PNG
async function downloadStrukGambar() {
    const btn = document.getElementById('btnDownload');
    const orig = btn.innerHTML;
    btn.innerHTML = '⏳ Memproses...';
    btn.disabled = true;

    try {
        const canvas = await generateStrukImage();
        const link = document.createElement('a');
        link.download = 'Struk-{{ $transaction->invoice_number }}.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    } catch (e) {
        alert('Gagal membuat gambar struk.');
    } finally {
        btn.innerHTML = orig;
        btn.disabled = false;
    }
}

// Kirim struk sebagai gambar ke WhatsApp
async function kirimWAGambar() {
    const btn = document.getElementById('btnWA');
    const orig = btn.innerHTML;
    btn.innerHTML = '⏳ Membuat gambar...';
    btn.disabled = true;

    try {
        const canvas = await generateStrukImage();

        // Convert canvas ke blob lalu ke File agar bisa di-share
        canvas.toBlob(async function (blob) {
            const file = new File([blob], 'Struk-{{ $transaction->invoice_number }}.png', { type: 'image/png' });
            const waNumber = '';
            const caption  = 'Struk pembelian {{ $transaction->invoice_number }} — Tanah Merah Caffe ☕';

            // Coba pakai Web Share API (mobile/browser modern) — bisa langsung kirim gambar
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                try {
                    await navigator.share({
                        files: [file],
                        title: 'Struk {{ $transaction->invoice_number }}',
                        text: caption,
                    });
                    btn.innerHTML = orig;
                    btn.disabled = false;
                    return;
                } catch (shareErr) {
                    // User cancel share — lanjut ke fallback
                }
            }

            // Fallback: download gambar lalu buka WA dengan pesan teks singkat
            const link = document.createElement('a');
            link.download = 'Struk-{{ $transaction->invoice_number }}.png';
            link.href = URL.createObjectURL(blob);
            link.click();

            setTimeout(() => {
                const pesan = `${caption}\n\n📎 Gambar struk sudah terunduh, silakan lampirkan manual di chat WhatsApp ya!`;
                const url = waNumber
                    ? `https://wa.me/${waNumber}?text=${encodeURIComponent(pesan)}`
                    : `https://wa.me/?text=${encodeURIComponent(pesan)}`;
                window.open(url, '_blank');
                btn.innerHTML = orig;
                btn.disabled = false;
            }, 600);

        }, 'image/png');

    } catch (e) {
        alert('Gagal membuat gambar struk. Coba lagi.');
        btn.innerHTML = orig;
        btn.disabled = false;
    }
}
</script>
</body>
</html>