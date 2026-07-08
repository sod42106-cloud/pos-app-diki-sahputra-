@extends('layouts.app')
@section('title','Proses Pembayaran')
@section('page-title','💳 Proses Pembayaran')

@section('content')

<div style="display:grid;grid-template-columns:1fr 360px;gap:18px;align-items:start">

    {{-- Kiri: Ringkasan order --}}
    <div class="panel">
        <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px">🧾 Ringkasan Pesanan</div>
        <div style="font-size:12px;color:#94a3b8;margin-bottom:18px">{{ $transaction->invoice_number }}</div>

        <table class="tbl">
            <thead>
                <tr>
                    <th style="width:50px">Foto</th>
                    <th>Produk</th>
                    <th style="text-align:center">Qty</th>
                    <th style="text-align:right">Harga</th>
                    <th style="text-align:right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td>
                        @if($detail->product?->photo)
                            <img src="{{ asset('uploads/'.$detail->product->photo) }}"
                                style="width:42px;height:42px;object-fit:cover;border-radius:9px;border:1px solid #f1f5f9">
                        @else
                            <div style="width:42px;height:42px;border-radius:9px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:18px">📦</div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;color:#0f172a;font-size:13px">{{ $detail->product->name ?? '-' }}</div>
                        <div style="font-size:11px;color:#94a3b8">{{ $detail->product->category->name ?? '' }}</div>
                    </td>
                    <td style="text-align:center">
                        <span style="background:#f1f5f9;padding:3px 11px;border-radius:20px;font-size:13px;font-weight:700;color:#374151">{{ $detail->qty }}x</span>
                    </td>
                    <td style="text-align:right;font-size:13px;color:#64748b">Rp {{ number_format($detail->product->price ?? 0,0,',','.') }}</td>
                    <td style="text-align:right;font-weight:800;font-size:14px;color:#16a34a">Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align:right;font-weight:700;color:#64748b;padding:14px;font-size:13px">TOTAL TAGIHAN</td>
                    <td style="text-align:right;font-weight:800;font-size:20px;color:#0f172a;padding:14px">
                        Rp {{ number_format($transaction->total_price,0,',','.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Kanan: Form bayar --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        {{-- Total Box --}}
        <div style="background:linear-gradient(135deg,#1d4ed8,#1e40af);border-radius:16px;padding:24px;color:white;text-align:center">
            <div style="font-size:12px;opacity:.7;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px">Total Yang Harus Dibayar</div>
            <div style="font-size:32px;font-weight:800;letter-spacing:-.5px">
                Rp {{ number_format($transaction->total_price,0,',','.') }}
            </div>
            <div style="font-size:12px;opacity:.6;margin-top:6px">{{ $transaction->invoice_number }}</div>
        </div>

        {{-- Form pembayaran --}}
        <div class="panel">
            <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:16px">💳 Detail Pembayaran</div>

            @if(session('error'))
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:11px 14px;border-radius:10px;font-size:13px;margin-bottom:14px">
                ⚠️ {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('transactions.processPayment',$transaction->id) }}" method="POST" id="payForm">
                @csrf

                {{-- Metode --}}
                <div style="margin-bottom:16px">
                    <div style="font-size:12px;font-weight:600;color:#374151;margin-bottom:8px">Metode Pembayaran</div>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
                        <label style="cursor:pointer">
                            <input type="radio" name="metode_bayar" value="tunai" checked style="display:none" onchange="setMetode('tunai')">
                            <div class="pay-opt active" id="opt-tunai" style="padding:10px;border-radius:10px;border:2px solid #1d4ed8;background:#eff6ff;text-align:center;transition:.2s">
                                <div style="font-size:20px;margin-bottom:3px">💵</div>
                                <div style="font-size:11px;font-weight:700;color:#1d4ed8">Tunai</div>
                            </div>
                        </label>
                        <label style="cursor:pointer">
                            <input type="radio" name="metode_bayar" value="qris" style="display:none" onchange="setMetode('qris')">
                            <div class="pay-opt" id="opt-qris" style="padding:10px;border-radius:10px;border:2px solid #e2e8f0;background:#f8fafc;text-align:center;transition:.2s">
                                <div style="font-size:20px;margin-bottom:3px">📱</div>
                                <div style="font-size:11px;font-weight:700;color:#64748b">QRIS</div>
                            </div>
                        </label>
                        <label style="cursor:pointer">
                            <input type="radio" name="metode_bayar" value="transfer" style="display:none" onchange="setMetode('transfer')">
                            <div class="pay-opt" id="opt-transfer" style="padding:10px;border-radius:10px;border:2px solid #e2e8f0;background:#f8fafc;text-align:center;transition:.2s">
                                <div style="font-size:20px;margin-bottom:3px">🏦</div>
                                <div style="font-size:11px;font-weight:700;color:#64748b">Transfer</div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Uang diterima --}}
                <div style="margin-bottom:14px">
                    <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:7px">Jumlah Uang Diterima</label>
                    <div style="position:relative">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:13px;font-weight:600;color:#64748b">Rp</span>
                        <input type="number" name="paid_amount" id="paidInput"
                            min="{{ $transaction->total_price }}"
                            placeholder="{{ number_format($transaction->total_price,0,',','.') }}"
                            oninput="hitungKembalian()"
                            style="width:100%;padding:13px 14px 13px 42px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:16px;font-weight:700;font-family:'Inter',sans-serif;outline:none;transition:.2s"
                            onfocus="this.style.borderColor='#3b82f6'"
                            onblur="this.style.borderColor='#e2e8f0'"
                            required>
                    </div>
                </div>

                {{-- Nominal cepat --}}
                <div style="margin-bottom:16px">
                    <div style="font-size:11px;font-weight:600;color:#94a3b8;margin-bottom:8px">Nominal Cepat</div>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px" id="quickAmounts"></div>
                </div>

                {{-- Kembalian --}}
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:11px;padding:14px;margin-bottom:16px">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                        <span style="font-size:12px;color:#64748b">Total tagihan</span>
                        <span style="font-size:13px;font-weight:700;color:#0f172a">Rp {{ number_format($transaction->total_price,0,',','.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                        <span style="font-size:12px;color:#64748b">Dibayar</span>
                        <span style="font-size:13px;font-weight:700;color:#0f172a" id="dispPaid">Rp 0</span>
                    </div>
                    <div style="height:1px;background:#e2e8f0;margin-bottom:8px"></div>
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <span style="font-size:13px;font-weight:700;color:#64748b">Kembalian</span>
                        <span style="font-size:18px;font-weight:800;color:#0369a1" id="dispKembalian">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-success" style="width:100%;padding:14px;font-size:15px;text-align:center" id="btnBayar" disabled>
                    ✅ Konfirmasi Pembayaran
                </button>
            </form>
        </div>

        <a href="{{ route('transactions.show',$transaction->id) }}" class="btn btn-secondary" style="text-align:center">← Kembali ke Detail</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
const total = {{ $transaction->total_price }};

// Generate nominal cepat
const nominals = [
    total,
    Math.ceil(total/10000)*10000,
    Math.ceil(total/50000)*50000,
    100000, 150000, 200000
];
const unique = [...new Set(nominals)].filter(n => n >= total).sort((a,b)=>a-b).slice(0,6);
const wrap = document.getElementById('quickAmounts');
unique.forEach(n => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = 'Rp ' + n.toLocaleString('id-ID');
    btn.style.cssText = 'padding:7px 4px;border-radius:8px;border:1.5px solid #e2e8f0;background:white;font-size:11px;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;color:#374151;transition:.15s';
    btn.onmouseover = () => { btn.style.borderColor='#3b82f6'; btn.style.color='#1d4ed8'; };
    btn.onmouseout  = () => { btn.style.borderColor='#e2e8f0'; btn.style.color='#374151'; };
    btn.onclick = () => {
        document.getElementById('paidInput').value = n;
        hitungKembalian();
    };
    wrap.appendChild(btn);
});

function hitungKembalian() {
    const paid = parseInt(document.getElementById('paidInput').value) || 0;
    const kembalian = paid - total;
    document.getElementById('dispPaid').textContent = 'Rp ' + paid.toLocaleString('id-ID');
    document.getElementById('dispKembalian').textContent = kembalian >= 0
        ? 'Rp ' + kembalian.toLocaleString('id-ID')
        : '⚠️ Kurang';
    document.getElementById('dispKembalian').style.color = kembalian >= 0 ? '#0369a1' : '#dc2626';
    document.getElementById('btnBayar').disabled = paid < total;
}

function setMetode(val) {
    ['tunai','qris','transfer'].forEach(m => {
        const el = document.getElementById('opt-'+m);
        if (m === val) {
            el.style.borderColor = '#1d4ed8';
            el.style.background  = '#eff6ff';
            el.querySelector('div:last-child').style.color = '#1d4ed8';
        } else {
            el.style.borderColor = '#e2e8f0';
            el.style.background  = '#f8fafc';
            el.querySelector('div:last-child').style.color = '#64748b';
        }
    });
    // QRIS & Transfer: langsung set nominal = total
    if (val !== 'tunai') {
        document.getElementById('paidInput').value = total;
        hitungKembalian();
    }
}
</script>
@endpush
