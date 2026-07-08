@extends('layouts.app')
@section('title','Laporan')
@section('page-title','📊 Laporan Penjualan')

@push('styles')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
@endpush

@section('content')

{{-- Filter Bar --}}
<div style="background:white;border-radius:14px;padding:18px 22px;box-shadow:0 2px 8px rgba(0,0,0,.06);margin-bottom:20px">
    <form method="GET" action="{{ route('laporan.index') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">

        <div style="display:flex;align-items:center;gap:8px">
            <label style="font-size:12px;font-weight:700;color:#64748b;white-space:nowrap">Dari</label>
            <input type="date" name="start" value="{{ $startDate }}"
                style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:9px;font-size:13px;font-family:'Inter',sans-serif;outline:none;color:#0f172a"
                onfocus="this.style.borderColor='#1d4ed8'" onblur="this.style.borderColor='#e2e8f0'">
        </div>

        <div style="display:flex;align-items:center;gap:8px">
            <label style="font-size:12px;font-weight:700;color:#64748b;white-space:nowrap">Sampai</label>
            <input type="date" name="end" value="{{ $endDate }}"
                style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:9px;font-size:13px;font-family:'Inter',sans-serif;outline:none;color:#0f172a"
                onfocus="this.style.borderColor='#1d4ed8'" onblur="this.style.borderColor='#e2e8f0'">
        </div>

        <select name="status"
            style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:9px;font-size:13px;font-family:'Inter',sans-serif;outline:none;color:#374151;background:white;cursor:pointer">
            <option value="">Semua Status</option>
            <option value="LUNAS" {{ $status=='LUNAS'?'selected':'' }}>✅ Lunas</option>
            <option value="BELUM BAYAR" {{ $status=='BELUM BAYAR'?'selected':'' }}>⏳ Belum Bayar</option>
        </select>

        <select name="metode"
            style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:9px;font-size:13px;font-family:'Inter',sans-serif;outline:none;color:#374151;background:white;cursor:pointer">
            <option value="">Semua Metode</option>
            <option value="tunai" {{ $metode=='tunai'?'selected':'' }}>💵 Tunai</option>
            <option value="qris" {{ $metode=='qris'?'selected':'' }}>📱 QRIS</option>
            <option value="transfer" {{ $metode=='transfer'?'selected':'' }}>🏦 Transfer</option>
        </select>

        {{-- Shortcut tanggal --}}
        <div style="display:flex;gap:6px;margin-left:4px">
            @php
                $today   = now()->toDateString();
                $w_start = now()->startOfWeek()->toDateString();
                $m_start = now()->startOfMonth()->toDateString();
                $m3_start= now()->subMonths(3)->toDateString();
            @endphp
            <a href="{{ route('laporan.index',['start'=>$today,'end'=>$today]) }}"
               style="padding:7px 12px;border-radius:8px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:11px;font-weight:600;text-decoration:none;transition:.15s"
               onmouseover="this.style.borderColor='#1d4ed8';this.style.color='#1d4ed8'"
               onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151'">Hari ini</a>
            <a href="{{ route('laporan.index',['start'=>$w_start,'end'=>$today]) }}"
               style="padding:7px 12px;border-radius:8px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:11px;font-weight:600;text-decoration:none;transition:.15s"
               onmouseover="this.style.borderColor='#1d4ed8';this.style.color='#1d4ed8'"
               onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151'">Minggu ini</a>
            <a href="{{ route('laporan.index',['start'=>$m_start,'end'=>$today]) }}"
               style="padding:7px 12px;border-radius:8px;border:1.5px solid #1d4ed8;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:600;text-decoration:none">Bulan ini</a>
            <a href="{{ route('laporan.index',['start'=>$m3_start,'end'=>$today]) }}"
               style="padding:7px 12px;border-radius:8px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:11px;font-weight:600;text-decoration:none;transition:.15s"
               onmouseover="this.style.borderColor='#1d4ed8';this.style.color='#1d4ed8'"
               onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151'">3 Bulan</a>
        </div>

        <button type="submit"
            style="padding:8px 20px;background:linear-gradient(135deg,#1d4ed8,#1e40af);color:white;border:none;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;margin-left:auto;transition:.2s"
            onmouseover="this.style.transform='translateY(-1px)'"
            onmouseout="this.style.transform='none'">
            🔍 Filter
        </button>

        <a href="{{ route('laporan.index') }}"
            style="padding:8px 14px;border:1.5px solid #e2e8f0;border-radius:9px;font-size:13px;font-weight:600;color:#64748b;text-decoration:none;transition:.2s"
            onmouseover="this.style.borderColor='#94a3b8'"
            onmouseout="this.style.borderColor='#e2e8f0'">Reset</a>

        {{-- Tombol Export PDF --}}
        <a href="{{ route('laporan.pdf', ['start'=>$startDate,'end'=>$endDate,'status'=>$status,'metode'=>$metode]) }}"
            target="_blank"
            style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;background:linear-gradient(135deg,#dc2626,#b91c1c);color:white;border-radius:9px;font-size:13px;font-weight:700;text-decoration:none;transition:.2s;box-shadow:0 4px 12px rgba(220,38,38,.25)"
            onmouseover="this.style.transform='translateY(-1px)'"
            onmouseout="this.style.transform='none'">
            📄 Export PDF
        </a>
    </form>
</div>

{{-- Kartu Statistik --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:20px">
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #1d4ed8">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">Total Pendapatan</div>
        <div style="font-size:17px;font-weight:800;color:#0f172a">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
        <div style="font-size:11px;color:#16a34a;margin-top:4px">dari {{ $transaksiLunas }} transaksi lunas</div>
    </div>
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #16a34a">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">Total Transaksi</div>
        <div style="font-size:26px;font-weight:800;color:#0f172a">{{ $totalTransaksi }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px">dalam periode ini</div>
    </div>
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #22c55e">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">Lunas</div>
        <div style="font-size:26px;font-weight:800;color:#16a34a">{{ $transaksiLunas }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px">transaksi selesai</div>
    </div>
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #f59e0b">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">Belum Bayar</div>
        <div style="font-size:26px;font-weight:800;color:#d97706">{{ $transaksiPending }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px">menunggu pembayaran</div>
    </div>
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #8b5cf6">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">Rata-rata/Transaksi</div>
        <div style="font-size:17px;font-weight:800;color:#0f172a">Rp {{ number_format($rataRata,0,',','.') }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px">per transaksi lunas</div>
    </div>
</div>

{{-- Grafik Baris 1: Penjualan Harian + Metode Bayar --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px">

    {{-- Grafik Penjualan --}}
    <div style="background:white;border-radius:14px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px">
            <div>
                <div style="font-size:14px;font-weight:700;color:#0f172a">📈 Grafik Penjualan</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px">{{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMM') }} – {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMM YYYY') }}</div>
            </div>
            <div style="display:flex;gap:8px">
                <button onclick="toggleGrafikLaporan('bar')" id="btnBar"
                    style="padding:5px 12px;border-radius:7px;border:1.5px solid #1d4ed8;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif">
                    Bar
                </button>
                <button onclick="toggleGrafikLaporan('line')" id="btnLine"
                    style="padding:5px 12px;border-radius:7px;border:1.5px solid #e2e8f0;background:white;color:#94a3b8;font-size:11px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif">
                    Line
                </button>
            </div>
        </div>
        <canvas id="grafikLaporan" height="200"></canvas>
    </div>

    {{-- Metode Bayar --}}
    <div style="background:white;border-radius:14px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px">💳 Metode Pembayaran</div>
        <div style="font-size:12px;color:#94a3b8;margin-bottom:18px">Distribusi metode bayar</div>
        <canvas id="grafikMetode" height="180"></canvas>
        <div style="margin-top:14px;display:flex;flex-direction:column;gap:8px">
            @php $totalMetode = array_sum(array_values($perMetode)) ?: 1; @endphp
            @foreach(['tunai'=>['💵','#1d4ed8'],'qris'=>['📱','#16a34a'],'transfer'=>['🏦','#d97706']] as $key=>$info)
            <div style="display:flex;align-items:center;justify-content:space-between">
                <div style="display:flex;align-items:center;gap:7px">
                    <div style="width:10px;height:10px;border-radius:3px;background:{{ $info[1] }}"></div>
                    <span style="font-size:12px;color:#374151">{{ $info[0] }} {{ ucfirst($key) }}</span>
                </div>
                <div style="text-align:right">
                    <span style="font-size:12px;font-weight:700;color:#0f172a">Rp {{ number_format($perMetode[$key],0,',','.') }}</span>
                    <span style="font-size:10px;color:#94a3b8;margin-left:4px">({{ round(($perMetode[$key]/$totalMetode)*100) }}%)</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Baris 2: Top Produk + Tabel Transaksi --}}
<div style="display:grid;grid-template-columns:1fr 2fr;gap:16px;margin-bottom:16px">

    {{-- Top Produk --}}
    <div style="background:white;border-radius:14px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px">⭐ Top Produk</div>
        <div style="font-size:12px;color:#94a3b8;margin-bottom:16px">Terlaris dalam periode</div>
        @forelse($topProduk as $i => $produk)
        @php $pct = $topProduk->max('total_terjual') > 0 ? round(($produk->total_terjual/$topProduk->max('total_terjual'))*100) : 0; @endphp
        <div style="margin-bottom:14px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px">
                <div style="display:flex;align-items:center;gap:8px">
                    <div style="width:22px;height:22px;border-radius:6px;background:{{ ['#fef9c3','#f3f4f6','#fdf3e7','#eff6ff','#f0fdf4'][$i] }};color:{{ ['#ca8a04','#6b7280','#d97706','#1d4ed8','#16a34a'][$i] }};font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center">{{ $i+1 }}</div>
                    <span style="font-size:12px;font-weight:600;color:#0f172a">{{ Str::limit($produk->name,20) }}</span>
                </div>
                <span style="font-size:11px;font-weight:700;color:#16a34a">{{ $produk->total_terjual }}x</span>
            </div>
            <div style="height:5px;background:#f1f5f9;border-radius:5px">
                <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,#1d4ed8,#60a5fa);border-radius:5px;transition:.4s"></div>
            </div>
            <div style="font-size:10px;color:#94a3b8;margin-top:3px">Rp {{ number_format($produk->total_pendapatan,0,',','.') }}</div>
        </div>
        @empty
        <div style="text-align:center;padding:30px 0;color:#94a3b8;font-size:13px">Tidak ada data</div>
        @endforelse
    </div>

    {{-- Tabel Transaksi --}}
    <div style="background:white;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,.06);overflow:hidden">
        <div style="padding:18px 22px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:14px;font-weight:700;color:#0f172a">🧾 Detail Transaksi</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px">{{ $transactions->count() }} transaksi ditemukan</div>
            </div>
            <div style="display:flex;gap:8px">
                <div style="position:relative">
                    <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#cbd5e1;font-size:13px">🔍</span>
                    <input type="text" id="searchTrx" placeholder="Cari invoice..." oninput="filterTrx()"
                        style="padding:7px 12px 7px 30px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:12px;font-family:'Inter',sans-serif;outline:none;width:180px"
                        onfocus="this.style.borderColor='#1d4ed8'" onblur="this.style.borderColor='#e2e8f0'">
                </div>
            </div>
        </div>
        <div style="overflow-x:auto;max-height:380px;overflow-y:auto">
            <table style="width:100%;border-collapse:collapse" id="trxTable">
                <thead style="position:sticky;top:0;z-index:1">
                    <tr style="background:#f8fafc">
                        <th style="padding:10px 16px;text-align:left;font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:700;white-space:nowrap;border-bottom:1px solid #f1f5f9">Invoice</th>
                        <th style="padding:10px 12px;text-align:left;font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:700;border-bottom:1px solid #f1f5f9">Tanggal</th>
                        <th style="padding:10px 12px;text-align:center;font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:700;border-bottom:1px solid #f1f5f9">Metode</th>
                        <th style="padding:10px 12px;text-align:center;font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:700;border-bottom:1px solid #f1f5f9">Status</th>
                        <th style="padding:10px 16px;text-align:right;font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:700;border-bottom:1px solid #f1f5f9">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr class="trx-row" data-inv="{{ strtolower($trx->invoice_number) }}"
                        style="border-bottom:1px solid #f8fafc;transition:.15s;cursor:pointer"
                        onclick="window.location='{{ route('transactions.show',$trx->id) }}'"
                        onmouseover="this.style.background='#f8faff'" onmouseout="this.style.background='white'">
                        <td style="padding:11px 16px">
                            <div style="font-size:12px;font-weight:700;color:#0f172a">{{ $trx->invoice_number }}</div>
                            <div style="font-size:10px;color:#94a3b8;margin-top:1px">{{ $trx->details->count() }} item</div>
                        </td>
                        <td style="padding:11px 12px">
                            <div style="font-size:12px;color:#374151">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</div>
                            <div style="font-size:10px;color:#94a3b8">{{ $trx->created_at->format('H:i') }}</div>
                        </td>
                        <td style="padding:11px 12px;text-align:center">
                            @php $m = $trx->metode_bayar ?? 'tunai'; @endphp
                            <span style="font-size:11px;padding:3px 9px;border-radius:20px;font-weight:600;background:#f1f5f9;color:#475569">
                                {{ $m==='qris'?'📱 QRIS':($m==='transfer'?'🏦 TF':'💵 Tunai') }}
                            </span>
                        </td>
                        <td style="padding:11px 12px;text-align:center">
                            @if($trx->status==='LUNAS')
                                <span style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:700">✅ Lunas</span>
                            @else
                                <span style="background:#fefce8;color:#854d0e;border:1px solid #fde68a;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:700">⏳ Pending</span>
                            @endif
                        </td>
                        <td style="padding:11px 16px;text-align:right;font-weight:800;font-size:13px;color:#16a34a">
                            Rp {{ number_format($trx->total_price,0,',','.') }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:40px;color:#94a3b8;font-size:13px">Tidak ada transaksi dalam periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Data dari PHP
const grafikLabels = @json(collect($grafikHarian)->pluck('label'));
const grafikPend   = @json(collect($grafikHarian)->pluck('pendapatan'));
const grafikTrx    = @json(collect($grafikHarian)->pluck('transaksi'));
const metodeData   = @json(array_values($perMetode));

// ── Grafik Penjualan ──
let grafikType = 'bar';
const ctxL = document.getElementById('grafikLaporan').getContext('2d');
let grafikChart = buildGrafik(grafikType);

function buildGrafik(type) {
    if (window.grafikChartInst) window.grafikChartInst.destroy();
    window.grafikChartInst = new Chart(ctxL, {
        type: type,
        data: {
            labels: grafikLabels,
            datasets: [{
                label: 'Pendapatan',
                data: grafikPend,
                backgroundColor: type === 'bar'
                    ? 'rgba(29,78,216,0.15)'
                    : 'rgba(29,78,216,0.1)',
                borderColor: '#1d4ed8',
                borderWidth: 2,
                borderRadius: type === 'bar' ? 6 : 0,
                fill: type === 'line',
                tension: 0.4,
                pointBackgroundColor: '#1d4ed8',
                pointRadius: type === 'line' ? 4 : 0,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        font: { family:'Inter', size:11 },
                        callback: v => 'Rp ' + (v >= 1000000
                            ? (v/1000000).toFixed(1)+'jt'
                            : (v/1000).toFixed(0)+'rb')
                    }
                },
                x: { grid: { display:false }, ticks: { font:{ family:'Inter', size:11 } } }
            }
        }
    });
}

function toggleGrafikLaporan(type) {
    grafikType = type;
    buildGrafik(type);
    document.getElementById('btnBar').style.background  = type==='bar' ? '#eff6ff' : 'white';
    document.getElementById('btnBar').style.borderColor = type==='bar' ? '#1d4ed8' : '#e2e8f0';
    document.getElementById('btnBar').style.color       = type==='bar' ? '#1d4ed8' : '#94a3b8';
    document.getElementById('btnLine').style.background  = type==='line' ? '#eff6ff' : 'white';
    document.getElementById('btnLine').style.borderColor = type==='line' ? '#1d4ed8' : '#e2e8f0';
    document.getElementById('btnLine').style.color       = type==='line' ? '#1d4ed8' : '#94a3b8';
}

// ── Grafik Metode ──
new Chart(document.getElementById('grafikMetode').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Tunai','QRIS','Transfer'],
        datasets: [{
            data: metodeData,
            backgroundColor: ['#1d4ed8','#16a34a','#d97706'],
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ctx.label + ': Rp ' + ctx.raw.toLocaleString('id-ID')
                }
            }
        }
    }
});

// ── Filter tabel ──
function filterTrx() {
    const kw = document.getElementById('searchTrx').value.toLowerCase();
    document.querySelectorAll('.trx-row').forEach(r => {
        r.style.display = r.dataset.inv.includes(kw) ? '' : 'none';
    });
}
</script>
@endpush
