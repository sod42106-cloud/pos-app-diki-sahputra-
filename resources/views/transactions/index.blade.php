@extends('layouts.app')
@section('title','Transaksi')
@section('page-title','💰 Data Transaksi')

@section('content')

{{-- Summary Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px">
    <div class="panel" style="padding:16px 20px;border-left:4px solid #1d4ed8">
        <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-bottom:4px">Total Transaksi</div>
        <div style="font-size:26px;font-weight:800;color:#0f172a">{{ $transactions->count() }}</div>
    </div>
    <div class="panel" style="padding:16px 20px;border-left:4px solid #16a34a">
        <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-bottom:4px">Total Lunas</div>
        <div style="font-size:26px;font-weight:800;color:#0f172a">{{ $transactions->where('status','LUNAS')->count() }}</div>
    </div>
    <div class="panel" style="padding:16px 20px;border-left:4px solid #dc2626">
        <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-bottom:4px">Belum Bayar</div>
        <div style="font-size:26px;font-weight:800;color:#0f172a">{{ $transactions->where('status','BELUM BAYAR')->count() }}</div>
    </div>
    <div class="panel" style="padding:16px 20px;border-left:4px solid #0891b2">
        <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-bottom:4px">Total Pendapatan</div>
        <div style="font-size:18px;font-weight:800;color:#0f172a">Rp {{ number_format($transactions->where('status','LUNAS')->sum('total_price'),0,',','.') }}</div>
    </div>
</div>

<div class="panel">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;gap:12px">

        {{-- Search --}}
        <div style="position:relative;max-width:300px;flex:1">
            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#cbd5e1">🔍</span>
            <input type="text" id="searchInput" placeholder="Cari invoice..."
                style="width:100%;padding:10px 14px 10px 36px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;outline:none;background:#f8fafc"
                oninput="filterTable()">
        </div>

        {{-- Filter status --}}
        <div style="display:flex;gap:7px">
            <button class="filter-btn active" data-status="semua" onclick="filterStatus(this)" style="padding:8px 14px;border-radius:9px;border:1.5px solid #e2e8f0;background:white;font-size:12px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;color:#64748b">Semua</button>
            <button class="filter-btn" data-status="LUNAS" onclick="filterStatus(this)" style="padding:8px 14px;border-radius:9px;border:1.5px solid #e2e8f0;background:white;font-size:12px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;color:#64748b">✅ Lunas</button>
            <button class="filter-btn" data-status="BELUM BAYAR" onclick="filterStatus(this)" style="padding:8px 14px;border-radius:9px;border:1.5px solid #e2e8f0;background:white;font-size:12px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;color:#64748b">⏳ Belum Bayar</button>
        </div>

        <a href="{{ route('transactions.create') }}" class="btn btn-success" style="white-space:nowrap">➕ Transaksi Baru</a>
    </div>

    <table class="tbl" id="trxTable">
        <thead>
            <tr>
                <th style="width:50px">No</th>
                <th>Invoice</th>
                <th>Kasir</th>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Status</th>
                <th style="text-align:right">Total</th>
                <th style="text-align:right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr data-status="{{ $trx->status }}" data-inv="{{ strtolower($trx->invoice_number) }}">
                <td style="color:#cbd5e1;font-size:12px">{{ $loop->iteration }}</td>
                <td>
                    <div style="font-weight:700;color:#0f172a;font-size:13px">{{ $trx->invoice_number }}</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:2px">{{ $trx->details->count() }} item</div>
                </td>
                <td style="font-size:13px;color:#374151">{{ $trx->user->name ?? 'Admin' }}</td>
                <td>
                    <div style="font-size:13px;color:#374151">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</div>
                    <div style="font-size:11px;color:#94a3b8">{{ $trx->created_at->format('H:i') }}</div>
                </td>
                <td>
                    @php $m = $trx->metode_bayar ?? 'tunai'; @endphp
                    <span style="font-size:12px;padding:3px 10px;border-radius:20px;font-weight:600;background:#f1f5f9;color:#475569">
                        {{ $m === 'qris' ? '📱 QRIS' : ($m === 'transfer' ? '🏦 Transfer' : '💵 Tunai') }}
                    </span>
                </td>
                <td>
                    @if($trx->status === 'LUNAS')
                        <span class="badge badge-success">✅ Lunas</span>
                    @else
                        <span class="badge badge-warning">⏳ Belum Bayar</span>
                    @endif
                </td>
                <td style="text-align:right;font-weight:800;font-size:14px;color:#16a34a">
                    Rp {{ number_format($trx->total_price,0,',','.') }}
                </td>
                <td>
                    <div style="display:flex;justify-content:flex-end;gap:6px">
                        <a href="{{ route('transactions.show',$trx->id) }}" class="btn btn-primary" style="padding:6px 12px;font-size:11px">📄 Detail</a>
                        <a href="{{ route('transactions.receipt',$trx->id) }}" class="btn btn-success" style="padding:6px 12px;font-size:11px">🖨 Struk</a>
                        @if($trx->status === 'BELUM BAYAR')
                        <a href="{{ route('transactions.payment',$trx->id) }}" class="btn btn-warning" style="padding:6px 12px;font-size:11px">💳 Bayar</a>
                        @endif
                        <form action="{{ route('transactions.destroy',$trx->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" style="padding:6px 12px;font-size:11px" onclick="return confirm('Hapus transaksi {{ $trx->invoice_number }}?')">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:40px;color:#94a3b8">Belum ada transaksi. <a href="{{ route('transactions.create') }}" style="color:#3b82f6">Buat sekarang →</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
let filterSt = 'semua';

function filterTable() {
    const kw = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#trxTable tbody tr[data-inv]').forEach(row => {
        const invMatch = row.dataset.inv.includes(kw);
        const stMatch  = filterSt === 'semua' || row.dataset.status === filterSt;
        row.style.display = invMatch && stMatch ? '' : 'none';
    });
}

function filterStatus(el) {
    document.querySelectorAll('.filter-btn').forEach(b => {
        b.style.background = 'white'; b.style.color = '#64748b'; b.style.borderColor = '#e2e8f0';
    });
    el.style.background = '#1d4ed8'; el.style.color = 'white'; el.style.borderColor = '#1d4ed8';
    filterSt = el.dataset.status;
    filterTable();
}
</script>
@endpush
