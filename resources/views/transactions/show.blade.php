@extends('layouts.app')
@section('title','Detail Transaksi')
@section('page-title','📄 Detail Transaksi')

@section('content')

<div style="display:grid;grid-template-columns:1fr 320px;gap:18px;align-items:start">

    {{-- Kiri: Detail item --}}
    <div>
        {{-- Header transaksi --}}
        <div class="panel" style="margin-bottom:18px">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:14px">
                <div>
                    <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Nomor Invoice</div>
                    <div style="font-size:22px;font-weight:800;color:#0f172a">{{ $transaction->invoice_number }}</div>
                    <div style="font-size:13px;color:#94a3b8;margin-top:4px">
                        {{ \Carbon\Carbon::parse($transaction->date)->isoFormat('dddd, D MMMM Y') }}
                        · {{ $transaction->created_at->format('H:i') }} WIB
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px">
                    @if($transaction->status === 'LUNAS')
                        <span style="background:#f0fdf4;border:1.5px solid #bbf7d0;color:#15803d;padding:7px 16px;border-radius:20px;font-size:13px;font-weight:700">✅ LUNAS</span>
                    @else
                        <span style="background:#fef2f2;border:1.5px solid #fecaca;color:#b91c1c;padding:7px 16px;border-radius:20px;font-size:13px;font-weight:700">⏳ BELUM BAYAR</span>
                    @endif
                    <a href="{{ route('transactions.receipt',$transaction->id) }}" class="btn btn-success" style="font-size:12px;padding:8px 14px">🖨 Cetak Struk</a>
                    @if($transaction->status === 'BELUM BAYAR')
                    <a href="{{ route('transactions.payment',$transaction->id) }}" class="btn btn-warning" style="font-size:12px;padding:8px 14px">💳 Proses Bayar</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tabel item --}}
        <div class="panel">
            <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:16px">🛍️ Item Pesanan</div>
            <table class="tbl">
                <thead>
                    <tr>
                        <th style="width:60px">Foto</th>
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
                                <img src="{{ asset('uploads/'.$detail->product->photo) }}" style="width:44px;height:44px;object-fit:cover;border-radius:9px;border:1px solid #f1f5f9">
                            @else
                                <div style="width:44px;height:44px;border-radius:9px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:18px">📦</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight:600;color:#0f172a;font-size:13px">{{ $detail->product->name ?? 'Produk dihapus' }}</div>
                            <div style="font-size:11px;color:#94a3b8;margin-top:2px">{{ $detail->product->category->name ?? '-' }}</div>
                        </td>
                        <td style="text-align:center">
                            <span style="background:#f1f5f9;color:#374151;padding:4px 12px;border-radius:20px;font-size:13px;font-weight:700">{{ $detail->qty }}x</span>
                        </td>
                        <td style="text-align:right;font-size:13px;color:#374151">
                            Rp {{ number_format($detail->product->price ?? 0,0,',','.') }}
                        </td>
                        <td style="text-align:right;font-weight:800;font-size:14px;color:#16a34a">
                            Rp {{ number_format($detail->subtotal,0,',','.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align:right;font-size:13px;font-weight:700;color:#64748b;padding:14px">TOTAL</td>
                        <td style="text-align:right;font-size:18px;font-weight:800;color:#0f172a;padding:14px">
                            Rp {{ number_format($transaction->total_price,0,',','.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Kanan: Info pembayaran --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        {{-- Info kasir --}}
        <div class="panel">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px">Info Transaksi</div>
            <div style="display:flex;flex-direction:column;gap:11px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Kasir</span>
                    <span style="font-size:13px;font-weight:600;color:#0f172a">{{ $transaction->user->name ?? 'Admin' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Tanggal</span>
                    <span style="font-size:13px;font-weight:600;color:#0f172a">{{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Metode</span>
                    <span style="font-size:13px;font-weight:600;color:#0f172a">
                        @php $m = $transaction->metode_bayar ?? 'tunai'; @endphp
                        {{ $m === 'qris' ? '📱 QRIS' : ($m === 'transfer' ? '🏦 Transfer' : '💵 Tunai') }}
                    </span>
                </div>
                <div style="height:1px;background:#f1f5f9"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <span style="font-size:12px;color:#64748b">Subtotal</span>
                    <span style="font-size:13px;font-weight:700;color:#0f172a">Rp {{ number_format($transaction->total_sebelum_diskon ?? $transaction->total_price,0,',','.') }}</span>
                </div>
                @if(($transaction->diskon_nominal ?? 0) > 0)
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <span style="font-size:12px;color:#64748b">Diskon {{ ($transaction->diskon_persen ?? 0) > 0 ? '('.$transaction->diskon_persen.'%)' : '' }}</span>
                    <span style="font-size:13px;font-weight:700;color:#dc2626">− Rp {{ number_format($transaction->diskon_nominal,0,',','.') }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Total</span>
                    <span style="font-size:16px;font-weight:800;color:#0f172a">Rp {{ number_format($transaction->total_price,0,',','.') }}</span>
                </div>
                @if($transaction->paid_amount > 0)
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Dibayar</span>
                    <span style="font-size:14px;font-weight:700;color:#15803d">Rp {{ number_format($transaction->paid_amount,0,',','.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Kembalian</span>
                    <span style="font-size:14px;font-weight:700;color:#0369a1">Rp {{ number_format($transaction->change_amount,0,',','.') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Aksi --}}
        <div class="panel" style="display:flex;flex-direction:column;gap:9px">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Aksi</div>
            <a href="{{ route('transactions.receipt',$transaction->id) }}" class="btn btn-success" style="text-align:center">🖨 Cetak Struk</a>
            @if($transaction->status === 'BELUM BAYAR')
            <a href="{{ route('transactions.payment',$transaction->id) }}" class="btn btn-warning" style="text-align:center">💳 Proses Pembayaran</a>
            @endif
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary" style="text-align:center">← Kembali</a>
            <form action="{{ route('transactions.destroy',$transaction->id) }}" method="POST" style="margin-top:4px">
                @csrf @method('DELETE')
                <button class="btn btn-danger" style="width:100%;text-align:center" onclick="return confirm('Yakin hapus transaksi ini?')">🗑 Hapus Transaksi</button>
            </form>
        </div>
    </div>
</div>
@endsection
