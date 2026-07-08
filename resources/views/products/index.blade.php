@extends('layouts.app')
@section('title','Produk')
@section('page-title','📦 Manajemen Produk')

@section('content')

{{-- Stats row --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px">
    @php
        $totalStok   = $products->sum('stock');
        $stokHabis   = $products->where('stock',0)->count();
        $stokMenipis = $products->where('stock','>',0)->where('stock','<=',10)->count();
        $nilaiStok   = $products->sum(fn($p)=>$p->price*$p->stock);
    @endphp
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #1d4ed8">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Total Produk</div>
        <div style="font-size:26px;font-weight:800;color:#0f172a">{{ $products->count() }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:3px">{{ $products->groupBy('category_id')->count() }} kategori</div>
    </div>
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #16a34a">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Total Stok</div>
        <div style="font-size:26px;font-weight:800;color:#0f172a">{{ number_format($totalStok) }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:3px">unit tersedia</div>
    </div>
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #dc2626">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Stok Kritis</div>
        <div style="font-size:26px;font-weight:800;color:#dc2626">{{ $stokHabis + $stokMenipis }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:3px">{{ $stokHabis }} habis · {{ $stokMenipis }} menipis</div>
    </div>
    <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #d97706">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Nilai Stok</div>
        <div style="font-size:18px;font-weight:800;color:#0f172a">Rp {{ number_format($nilaiStok,0,',','.') }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:3px">estimasi total</div>
    </div>
</div>

{{-- Panel Utama --}}
<div style="background:white;border-radius:16px;box-shadow:0 2px 8px rgba(0,0,0,.06);overflow:hidden">

    {{-- Toolbar --}}
    <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:12px;flex-wrap:wrap">

        {{-- Search --}}
        <div style="position:relative;flex:1;min-width:200px;max-width:300px">
            <span style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#cbd5e1;font-size:14px">🔍</span>
            <input type="text" id="searchProduk" placeholder="Cari produk..." oninput="filterProduk()"
                style="width:100%;padding:9px 14px 9px 34px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;outline:none;background:#f8fafc"
                onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
        </div>

        {{-- Filter kategori --}}
        <select id="filterKat" onchange="filterProduk()"
            style="padding:9px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;color:#374151;outline:none;background:#f8fafc;cursor:pointer">
            <option value="">Semua Kategori</option>
            @foreach($products->pluck('category.name','category_id')->filter()->unique() as $catId => $catName)
            <option value="{{ strtolower($catName) }}">{{ $catName }}</option>
            @endforeach
        </select>

        {{-- Filter stok --}}
        <select id="filterStok" onchange="filterProduk()"
            style="padding:9px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;color:#374151;outline:none;background:#f8fafc;cursor:pointer">
            <option value="">Semua Stok</option>
            <option value="habis">Stok Habis</option>
            <option value="menipis">Stok Menipis (≤10)</option>
            <option value="aman">Stok Aman (>10)</option>
        </select>

        {{-- View toggle --}}
        <div style="display:flex;gap:4px;margin-left:auto">
            <button onclick="setView('grid')" id="btnGrid"
                style="width:34px;height:34px;border-radius:8px;border:1.5px solid #1d4ed8;background:#eff6ff;color:#1d4ed8;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center">⊞</button>
            <button onclick="setView('list')" id="btnList"
                style="width:34px;height:34px;border-radius:8px;border:1.5px solid #e2e8f0;background:white;color:#94a3b8;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center">☰</button>
        </div>

        <a href="{{ route('products.create') }}"
            style="display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:linear-gradient(135deg,#16a34a,#15803d);color:white;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;box-shadow:0 4px 12px rgba(22,163,74,0.25);transition:.2s;white-space:nowrap"
            onmouseover="this.style.transform='translateY(-1px)'"
            onmouseout="this.style.transform='none'">
            ＋ Tambah Produk
        </a>
    </div>

    {{-- Grid View --}}
    <div id="viewGrid" style="padding:20px 24px">
        @if($products->count() === 0)
        <div style="text-align:center;padding:60px 20px;color:#94a3b8">
            <div style="font-size:48px;margin-bottom:12px">📦</div>
            <div style="font-size:15px;font-weight:600;margin-bottom:6px">Belum ada produk</div>
            <a href="{{ route('products.create') }}" style="display:inline-flex;align-items:center;gap:6px;padding:10px 20px;background:#16a34a;color:white;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;margin-top:10px">＋ Tambah Produk</a>
        </div>
        @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px" id="produkGrid">
            @foreach($products as $product)
            @php $stokStatus = $product->stock <= 0 ? 'habis' : ($product->stock <= 10 ? 'menipis' : 'aman'); @endphp
            <div class="produk-card-item"
                data-nama="{{ strtolower($product->name) }}"
                data-kat="{{ strtolower($product->category->name ?? '') }}"
                data-stok="{{ $stokStatus }}"
                style="background:white;border-radius:14px;border:1.5px solid #f1f5f9;overflow:hidden;transition:.2s;position:relative"
                onmouseover="this.style.borderColor='#1d4ed8';this.style.boxShadow='0 6px 20px rgba(0,0,0,.1)';this.style.transform='translateY(-3px)'"
                onmouseout="this.style.borderColor='#f1f5f9';this.style.boxShadow='none';this.style.transform='none'">

                {{-- Badge stok --}}
                <div style="position:absolute;top:8px;left:8px;z-index:2">
                    @if($product->stock <= 0)
                        <span style="background:#dc2626;color:white;padding:3px 8px;border-radius:6px;font-size:10px;font-weight:700">HABIS</span>
                    @elseif($product->stock <= 10)
                        <span style="background:#d97706;color:white;padding:3px 8px;border-radius:6px;font-size:10px;font-weight:700">MENIPIS</span>
                    @endif
                </div>

                {{-- Foto --}}
                @if($product->photo)
                    <img src="{{ asset('uploads/'.$product->photo) }}" style="width:100%;height:140px;object-fit:cover">
                @else
                    <div style="width:100%;height:140px;background:linear-gradient(135deg,#f1f5f9,#e2e8f0);display:flex;align-items:center;justify-content:center;font-size:40px">📦</div>
                @endif

                <div style="padding:12px">
                    {{-- Kategori --}}
                    <div style="font-size:10px;font-weight:700;color:#3b82f6;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">
                        {{ $product->category->name ?? '—' }}
                    </div>
                    {{-- Nama --}}
                    <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:6px;line-height:1.3;min-height:36px">{{ $product->name }}</div>
                    {{-- Harga --}}
                    <div style="font-size:15px;font-weight:800;color:#16a34a;margin-bottom:10px">
                        Rp {{ number_format($product->price,0,',','.') }}
                    </div>
                    {{-- Stok bar --}}
                    <div style="margin-bottom:10px">
                        <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                            <span style="font-size:10px;color:#94a3b8;font-weight:600">STOK</span>
                            <span style="font-size:10px;font-weight:700;color:{{ $product->stock<=0 ? '#dc2626' : ($product->stock<=10 ? '#d97706' : '#16a34a') }}">{{ $product->stock }} unit</span>
                        </div>
                        <div style="height:3px;background:#f1f5f9;border-radius:3px">
                            <div style="height:100%;width:{{ min(100, ($product->stock/max(50,1))*100) }}%;background:{{ $product->stock<=0 ? '#dc2626' : ($product->stock<=10 ? '#d97706' : '#16a34a') }};border-radius:3px;transition:.4s"></div>
                        </div>
                    </div>
                    {{-- Aksi --}}
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('products.edit',$product->id) }}"
                            style="flex:1;padding:7px;border-radius:8px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:11px;font-weight:600;text-decoration:none;text-align:center;transition:.15s"
                            onmouseover="this.style.borderColor='#d97706';this.style.color='#d97706';this.style.background='#fefce8'"
                            onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151';this.style.background='white'">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('products.destroy',$product->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus produk {{ $product->name }}?')"
                                style="padding:7px 10px;border-radius:8px;border:1.5px solid #fee2e2;background:white;color:#dc2626;font-size:11px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;transition:.15s"
                                onmouseover="this.style.background='#fef2f2'"
                                onmouseout="this.style.background='white'">
                                🗑
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- List View (tersembunyi default) --}}
    <div id="viewList" style="display:none">
        <table style="width:100%;border-collapse:collapse" id="produkTable">
            <thead>
                <tr style="background:#f8fafc">
                    <th style="padding:12px 24px;text-align:left;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:600;border-bottom:1px solid #f1f5f9">Produk</th>
                    <th style="padding:12px 14px;text-align:left;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:600;border-bottom:1px solid #f1f5f9">Kategori</th>
                    <th style="padding:12px 14px;text-align:right;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:600;border-bottom:1px solid #f1f5f9">Harga</th>
                    <th style="padding:12px 14px;text-align:center;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:600;border-bottom:1px solid #f1f5f9">Stok</th>
                    <th style="padding:12px 24px;text-align:right;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;font-weight:600;border-bottom:1px solid #f1f5f9">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="produk-list-item"
                    data-nama="{{ strtolower($product->name) }}"
                    data-kat="{{ strtolower($product->category->name ?? '') }}"
                    data-stok="{{ $product->stock<=0 ? 'habis' : ($product->stock<=10 ? 'menipis' : 'aman') }}"
                    style="border-bottom:1px solid #f8fafc;transition:.15s"
                    onmouseover="this.style.background='#fafbff'"
                    onmouseout="this.style.background='white'">
                    <td style="padding:14px 24px">
                        <div style="display:flex;align-items:center;gap:12px">
                            @if($product->photo)
                                <img src="{{ asset('uploads/'.$product->photo) }}" style="width:44px;height:44px;border-radius:10px;object-fit:cover;border:1px solid #f1f5f9">
                            @else
                                <div style="width:44px;height:44px;border-radius:10px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:18px">📦</div>
                            @endif
                            <div style="font-size:13px;font-weight:600;color:#0f172a">{{ $product->name }}</div>
                        </div>
                    </td>
                    <td style="padding:14px"><span style="background:#eff6ff;color:#1d4ed8;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600">{{ $product->category->name ?? '—' }}</span></td>
                    <td style="padding:14px;text-align:right;font-weight:700;color:#16a34a;font-size:13px">Rp {{ number_format($product->price,0,',','.') }}</td>
                    <td style="padding:14px;text-align:center">
                        @if($product->stock<=0)
                            <span style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700">Habis</span>
                        @elseif($product->stock<=10)
                            <span style="background:#fefce8;color:#854d0e;border:1px solid #fde68a;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700">{{ $product->stock }}</span>
                        @else
                            <span style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700">{{ $product->stock }}</span>
                        @endif
                    </td>
                    <td style="padding:14px 24px">
                        <div style="display:flex;justify-content:flex-end;gap:6px">
                            <a href="{{ route('products.edit',$product->id) }}" style="padding:6px 12px;border-radius:8px;border:1.5px solid #fde68a;background:#fefce8;color:#854d0e;font-size:11px;font-weight:600;text-decoration:none">✏️ Edit</a>
                            <form action="{{ route('products.destroy',$product->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus?')" style="padding:6px 10px;border-radius:8px;border:1.5px solid #fecaca;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentView = 'grid';

function setView(v) {
    currentView = v;
    document.getElementById('viewGrid').style.display = v === 'grid' ? 'block' : 'none';
    document.getElementById('viewList').style.display = v === 'list' ? 'block' : 'none';
    document.getElementById('btnGrid').style.background = v==='grid' ? '#eff6ff' : 'white';
    document.getElementById('btnGrid').style.borderColor = v==='grid' ? '#1d4ed8' : '#e2e8f0';
    document.getElementById('btnGrid').style.color = v==='grid' ? '#1d4ed8' : '#94a3b8';
    document.getElementById('btnList').style.background = v==='list' ? '#eff6ff' : 'white';
    document.getElementById('btnList').style.borderColor = v==='list' ? '#1d4ed8' : '#e2e8f0';
    document.getElementById('btnList').style.color = v==='list' ? '#1d4ed8' : '#94a3b8';
}

function filterProduk() {
    const kw   = document.getElementById('searchProduk').value.toLowerCase();
    const kat  = document.getElementById('filterKat').value.toLowerCase();
    const stok = document.getElementById('filterStok').value;

    // Filter grid
    document.querySelectorAll('.produk-card-item').forEach(el => {
        const nm = el.dataset.nama || '';
        const k  = el.dataset.kat  || '';
        const s  = el.dataset.stok || '';
        const show = nm.includes(kw) && (kat===''||k.includes(kat)) && (stok===''||s===stok);
        el.style.display = show ? '' : 'none';
    });

    // Filter list
    document.querySelectorAll('.produk-list-item').forEach(el => {
        const nm = el.dataset.nama || '';
        const k  = el.dataset.kat  || '';
        const s  = el.dataset.stok || '';
        const show = nm.includes(kw) && (kat===''||k.includes(kat)) && (stok===''||s===stok);
        el.style.display = show ? '' : 'none';
    });
}
</script>
@endpush
