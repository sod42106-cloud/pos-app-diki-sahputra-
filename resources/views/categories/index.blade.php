@extends('layouts.app')
@section('title','Kategori')
@section('page-title','📂 Manajemen Kategori')

@section('content')

{{-- Header stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px">

    <div style="background:white;border-radius:14px;padding:20px 22px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #1d4ed8;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">📂</div>
        <div>
            <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Total Kategori</div>
            <div style="font-size:28px;font-weight:800;color:#0f172a;line-height:1">{{ $categories->count() }}</div>
        </div>
    </div>

    <div style="background:white;border-radius:14px;padding:20px 22px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #16a34a;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">📦</div>
        <div>
            <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Total Produk</div>
            <div style="font-size:28px;font-weight:800;color:#0f172a;line-height:1">{{ $categories->sum(fn($c) => $c->products_count) }}</div>
        </div>
    </div>

    <div style="background:white;border-radius:14px;padding:20px 22px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid #d97706;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">⭐</div>
        <div>
            <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Rata-rata Produk</div>
            <div style="font-size:28px;font-weight:800;color:#0f172a;line-height:1">
                {{ $categories->count() > 0 ? round($categories->sum(fn($c) => $c->products_count) / $categories->count(), 1) : 0 }}
            </div>
        </div>
    </div>

</div>

{{-- Table Panel --}}
<div style="background:white;border-radius:16px;box-shadow:0 2px 8px rgba(0,0,0,.06);overflow:hidden">

    {{-- Panel Header --}}
    <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;gap:14px">
        <div>
            <div style="font-size:15px;font-weight:700;color:#0f172a">Daftar Kategori</div>
            <div style="font-size:12px;color:#94a3b8;margin-top:2px">Kelola semua kategori produk kamu</div>
        </div>
        <div style="display:flex;gap:10px;align-items:center">
            {{-- Search --}}
            <div style="position:relative">
                <span style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#cbd5e1;font-size:14px">🔍</span>
                <input type="text" id="searchKat" placeholder="Cari kategori..."
                    oninput="filterKat()"
                    style="padding:9px 14px 9px 34px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;outline:none;background:#f8fafc;width:220px;transition:.2s"
                    onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
            </div>
            <a href="{{ route('categories.create') }}"
               style="display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:linear-gradient(135deg,#1d4ed8,#1e40af);color:white;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;transition:.2s;box-shadow:0 4px 12px rgba(29,78,216,0.25)"
               onmouseover="this.style.transform='translateY(-1px)'"
               onmouseout="this.style.transform='none'">
                ＋ Tambah Kategori
            </a>
        </div>
    </div>

    {{-- Grid Kategori --}}
    <div style="padding:20px 24px">
        @if($categories->count() === 0)
        <div style="text-align:center;padding:60px 20px;color:#94a3b8">
            <div style="font-size:48px;margin-bottom:12px">📂</div>
            <div style="font-size:15px;font-weight:600;margin-bottom:6px">Belum ada kategori</div>
            <div style="font-size:13px;margin-bottom:20px">Mulai dengan menambahkan kategori pertama</div>
            <a href="{{ route('categories.create') }}" style="display:inline-flex;align-items:center;gap:6px;padding:10px 20px;background:#1d4ed8;color:white;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none">
                ＋ Tambah Sekarang
            </a>
        </div>
        @else
        <div id="katGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px">
            @foreach($categories as $i => $category)
            @php
                $nm = strtolower($category->name);

                // Deteksi emoji & warna berdasarkan nama kategori
                if (str_contains($nm,'kopi') || str_contains($nm,'coffee') || str_contains($nm,'espresso') || str_contains($nm,'latte') || str_contains($nm,'cappuccino')) {
                    $emoji='☕'; $bg='#fef3c7'; $border='#fde68a'; $icon='#d97706';
                } elseif (str_contains($nm,'minum') || str_contains($nm,'drink') || str_contains($nm,'beverage') || str_contains($nm,'minuman')) {
                    $emoji='🥤'; $bg='#eff6ff'; $border='#bfdbfe'; $icon='#1d4ed8';
                } elseif (str_contains($nm,'jus') || str_contains($nm,'juice') || str_contains($nm,'sari')) {
                    $emoji='🧃'; $bg='#f0fdf4'; $border='#bbf7d0'; $icon='#16a34a';
                } elseif (str_contains($nm,'teh') || str_contains($nm,'tea')) {
                    $emoji='🍵'; $bg='#f0fdfa'; $border='#99f6e4'; $icon='#0d9488';
                } elseif (str_contains($nm,'susu') || str_contains($nm,'milk') || str_contains($nm,'milkshake') || str_contains($nm,'shake')) {
                    $emoji='🥛'; $bg='#f8fafc'; $border='#e2e8f0'; $icon='#475569';
                } elseif (str_contains($nm,'makan') || str_contains($nm,'food') || str_contains($nm,'nasi') || str_contains($nm,'rice') || str_contains($nm,'meal')) {
                    $emoji='🍱'; $bg='#fff7ed'; $border='#fed7aa'; $icon='#ea580c';
                } elseif (str_contains($nm,'mie') || str_contains($nm,'mi ') || str_contains($nm,'noodle') || str_contains($nm,'pasta') || str_contains($nm,'spaghetti')) {
                    $emoji='🍜'; $bg='#fef9c3'; $border='#fef08a'; $icon='#ca8a04';
                } elseif (str_contains($nm,'snack') || str_contains($nm,'cemil') || str_contains($nm,'camilan') || str_contains($nm,'keripik') || str_contains($nm,'chips')) {
                    $emoji='🍿'; $bg='#fdf4ff'; $border='#e9d5ff'; $icon='#9333ea';
                } elseif (str_contains($nm,'kue') || str_contains($nm,'cake') || str_contains($nm,'dessert') || str_contains($nm,'manis') || str_contains($nm,'sweet') || str_contains($nm,'pastry')) {
                    $emoji='🍰'; $bg='#fff1f2'; $border='#fecdd3'; $icon='#e11d48';
                } elseif (str_contains($nm,'roti') || str_contains($nm,'bread') || str_contains($nm,'toast') || str_contains($nm,'bakar')) {
                    $emoji='🍞'; $bg='#fef3c7'; $border='#fde68a'; $icon='#b45309';
                } elseif (str_contains($nm,'ayam') || str_contains($nm,'chicken') || str_contains($nm,'goreng')) {
                    $emoji='🍗'; $bg='#fff7ed'; $border='#fed7aa'; $icon='#c2410c';
                } elseif (str_contains($nm,'seafood') || str_contains($nm,'ikan') || str_contains($nm,'laut') || str_contains($nm,'udang')) {
                    $emoji='🦐'; $bg='#fff1f2'; $border='#fecdd3'; $icon='#be123c';
                } elseif (str_contains($nm,'buah') || str_contains($nm,'fruit') || str_contains($nm,'salad')) {
                    $emoji='🍓'; $bg='#fff1f2'; $border='#fecdd3'; $icon='#e11d48';
                } elseif (str_contains($nm,'cafe') || str_contains($nm,'café') || str_contains($nm,'resto') || str_contains($nm,'bar')) {
                    $emoji='🏪'; $bg='#eff6ff'; $border='#bfdbfe'; $icon='#1d4ed8';
                } elseif (str_contains($nm,'promo') || str_contains($nm,'diskon') || str_contains($nm,'paket') || str_contains($nm,'bundle')) {
                    $emoji='🏷️'; $bg='#f0fdf4'; $border='#bbf7d0'; $icon='#15803d';
                } else {
                    // Fallback: warna berputar berdasarkan index tapi emoji lebih netral
                    $palettes = [
                        ['emoji'=>'🗂️','bg'=>'#eff6ff','border'=>'#bfdbfe','icon'=>'#1d4ed8'],
                        ['emoji'=>'📋','bg'=>'#f0fdf4','border'=>'#bbf7d0','icon'=>'#16a34a'],
                        ['emoji'=>'🏷️','bg'=>'#fefce8','border'=>'#fde68a','icon'=>'#d97706'],
                        ['emoji'=>'📌','bg'=>'#fdf4ff','border'=>'#e9d5ff','icon'=>'#9333ea'],
                        ['emoji'=>'📦','bg'=>'#fff1f2','border'=>'#fecdd3','icon'=>'#e11d48'],
                        ['emoji'=>'⭐','bg'=>'#f0fdfa','border'=>'#99f6e4','icon'=>'#0d9488'],
                    ];
                    $p = $palettes[$i % count($palettes)];
                    $emoji=$p['emoji']; $bg=$p['bg']; $border=$p['border']; $icon=$p['icon'];
                }

                $c = ['bg'=>$bg, 'border'=>$border, 'icon'=>$icon, 'emoji'=>$emoji];
                $produkCount = $category->products_count;
            @endphp
            <div class="kat-card" data-nama="{{ strtolower($category->name) }}"
                style="background:white;border-radius:14px;border:1.5px solid #f1f5f9;padding:18px 20px;transition:.2s;position:relative;overflow:hidden"
                onmouseover="this.style.borderColor='#1d4ed8';this.style.boxShadow='0 6px 20px rgba(29,78,216,0.1)';this.style.transform='translateY(-2px)'"
                onmouseout="this.style.borderColor='#f1f5f9';this.style.boxShadow='none';this.style.transform='none'">

                {{-- Background dekoratif --}}
                <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;border-radius:50%;background:{{ $c['bg'] }};opacity:.6"></div>

                <div style="display:flex;align-items:flex-start;justify-content:space-between;position:relative">
                    <div style="display:flex;align-items:center;gap:12px">
                        {{-- Icon --}}
                        <div style="width:46px;height:46px;border-radius:12px;background:{{ $c['bg'] }};border:1.5px solid {{ $c['border'] }};display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">
                            {{ $c['emoji'] }}
                        </div>
                        <div>
                            <div style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:3px">{{ $category->name }}</div>
                            <div style="font-size:12px;color:#94a3b8">
                                {{ $produkCount }} {{ $produkCount == 1 ? 'produk' : 'produk' }}
                            </div>
                        </div>
                    </div>

                    {{-- Badge jumlah produk --}}
                    <div style="background:{{ $c['bg'] }};color:{{ $c['icon'] }};border:1px solid {{ $c['border'] }};padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;flex-shrink:0">
                        {{ $produkCount }}
                    </div>
                </div>

                {{-- Progress bar produk --}}
                @php $maxProduk = max($categories->max('products_count'), 1); @endphp
                <div style="margin-top:14px;margin-bottom:14px">
                    <div style="height:4px;background:#f1f5f9;border-radius:4px;overflow:hidden">
                        <div style="height:100%;width:{{ min(100, ($produkCount / $maxProduk) * 100) }}%;background:{{ $c['icon'] }};border-radius:4px;transition:.4s"></div>
                    </div>
                </div>

                {{-- Aksi --}}
                <div style="display:flex;gap:8px">
                    <a href="{{ route('categories.edit', $category->id) }}"
                       style="flex:1;display:flex;align-items:center;justify-content:center;gap:5px;padding:8px;border-radius:9px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:12px;font-weight:600;text-decoration:none;transition:.2s"
                       onmouseover="this.style.borderColor='#1d4ed8';this.style.color='#1d4ed8';this.style.background='#eff6ff'"
                       onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151';this.style.background='white'">
                        ✏️ Edit
                    </a>
                    <a href="{{ route('products.index') }}?category={{ $category->id }}"
                       style="flex:1;display:flex;align-items:center;justify-content:center;gap:5px;padding:8px;border-radius:9px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:12px;font-weight:600;text-decoration:none;transition:.2s"
                       onmouseover="this.style.borderColor='#16a34a';this.style.color='#16a34a';this.style.background='#f0fdf4'"
                       onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151';this.style.background='white'">
                        📦 Produk
                    </a>
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit"
                            onclick="return confirm('Hapus kategori {{ $category->name }}?')"
                            style="padding:8px 12px;border-radius:9px;border:1.5px solid #fee2e2;background:white;color:#dc2626;font-size:12px;font-weight:600;cursor:pointer;transition:.2s;font-family:'Inter',sans-serif"
                            onmouseover="this.style.background='#fef2f2'"
                            onmouseout="this.style.background='white'">
                            🗑
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
function filterKat() {
    const kw = document.getElementById('searchKat').value.toLowerCase();
    document.querySelectorAll('.kat-card').forEach(card => {
        card.style.display = card.dataset.nama.includes(kw) ? '' : 'none';
    });
}
</script>
@endpush
