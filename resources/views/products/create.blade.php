@extends('layouts.app')
@section('title','Tambah Produk')
@section('page-title','📦 Tambah Produk')

@section('content')
<div style="display:grid;grid-template-columns:1fr 340px;gap:18px;align-items:start">

    {{-- Form Utama --}}
    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 2px 8px rgba(0,0,0,.06)">

        <div style="display:flex;align-items:center;gap:14px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid #f1f5f9">
            <div style="width:48px;height:48px;border-radius:12px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:24px">📦</div>
            <div>
                <div style="font-size:17px;font-weight:800;color:#0f172a">Tambah Produk Baru</div>
                <div style="font-size:13px;color:#94a3b8;margin-top:2px">Lengkapi semua informasi produk di bawah</div>
            </div>
        </div>

        @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:20px">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Nama Produk --}}
            <div style="margin-bottom:18px">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Nama Produk <span style="color:#dc2626">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kopi Arabica, Nasi Goreng Spesial..."
                    style="width:100%;padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                    onfocus="this.style.borderColor='#1d4ed8';this.style.background='white';this.style.boxShadow='0 0 0 3px rgba(29,78,216,0.08)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';this.style.boxShadow='none'">
            </div>

            {{-- Kategori --}}
            <div style="margin-bottom:18px">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Kategori <span style="color:#dc2626">*</span></label>
                <select name="category_id" required
                    style="width:100%;padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;cursor:pointer;transition:.2s"
                    onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Harga & Stok --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px">
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Harga (Rp) <span style="color:#dc2626">*</span></label>
                    <div style="position:relative">
                        <span style="position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:600;color:#64748b">Rp</span>
                        <input type="number" name="price" value="{{ old('price') }}" min="0" required placeholder="0"
                            style="width:100%;padding:12px 12px 12px 38px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                            onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Stok Awal <span style="color:#dc2626">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock') }}" min="0" required placeholder="0"
                        style="width:100%;padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                        onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                </div>
            </div>

            {{-- Tombol --}}
            <div style="display:flex;gap:10px;margin-top:28px">
                <button type="submit"
                    style="flex:1;padding:13px;background:linear-gradient(135deg,#16a34a,#15803d);color:white;border:none;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(22,163,74,0.3)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                    💾 Simpan Produk
                </button>
                <a href="{{ route('products.index') }}"
                    style="flex:1;padding:13px;background:#f8fafc;color:#64748b;border:1.5px solid #e2e8f0;border-radius:11px;font-size:14px;font-weight:600;text-decoration:none;display:flex;align-items:center;justify-content:center">
                    ← Batal
                </a>
            </div>
        </form>
    </div>

    {{-- Panel Kanan: Upload Foto --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        {{-- Upload Foto --}}
        <div style="background:white;border-radius:16px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px">Foto Produk</div>

            {{-- Preview --}}
            <div id="previewWrap"
                onclick="document.getElementById('photoInput').click()"
                style="width:100%;height:180px;border-radius:12px;border:2px dashed #e2e8f0;background:#f8fafc;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;transition:.2s;overflow:hidden;position:relative"
                onmouseover="this.style.borderColor='#1d4ed8';this.style.background='#eff6ff'"
                onmouseout="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                <img id="previewImg" src="" style="display:none;width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                <div id="previewPlaceholder" style="text-align:center;color:#94a3b8">
                    <div style="font-size:36px;margin-bottom:8px">📷</div>
                    <div style="font-size:12px;font-weight:600">Klik untuk upload foto</div>
                    <div style="font-size:11px;margin-top:4px">JPG, PNG, WebP · Maks 2MB</div>
                </div>
            </div>

            <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none" onchange="previewFoto(event)">

            <button type="button" onclick="document.getElementById('photoInput').click()"
                style="width:100%;margin-top:10px;padding:9px;border-radius:9px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:12px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s"
                onmouseover="this.style.borderColor='#1d4ed8';this.style.color='#1d4ed8'"
                onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151'">
                📂 Pilih File
            </button>
        </div>

        {{-- Tips --}}
        <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0;border-radius:16px;padding:18px">
            <div style="font-size:13px;font-weight:700;color:#15803d;margin-bottom:10px">💡 Tips Produk Bagus</div>
            <div style="display:flex;flex-direction:column;gap:8px">
                <div style="font-size:12px;color:#166534;display:flex;gap:8px"><span>📸</span><span>Gunakan foto produk asli dengan pencahayaan bagus</span></div>
                <div style="font-size:12px;color:#166534;display:flex;gap:8px"><span>💰</span><span>Harga sudah termasuk PPN jika ada</span></div>
                <div style="font-size:12px;color:#166534;display:flex;gap:8px"><span>📦</span><span>Stok awal sesuai dengan stok fisik di tangan</span></div>
                <div style="font-size:12px;color:#166534;display:flex;gap:8px"><span>📂</span><span>Pilih kategori yang paling sesuai</span></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewFoto(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('previewImg').style.display = 'block';
        document.getElementById('previewPlaceholder').style.display = 'none';
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
