@extends('layouts.app')
@section('title','Edit Produk')
@section('page-title','✏️ Edit Produk')

@section('content')
<div style="display:grid;grid-template-columns:1fr 340px;gap:18px;align-items:start">

    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 2px 8px rgba(0,0,0,.06)">

        <div style="display:flex;align-items:center;gap:14px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid #f1f5f9">
            <div style="width:48px;height:48px;border-radius:12px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:24px">✏️</div>
            <div>
                <div style="font-size:17px;font-weight:800;color:#0f172a">Edit Produk</div>
                <div style="font-size:13px;color:#94a3b8;margin-top:2px">Perbarui informasi <strong>{{ $product->name }}</strong></div>
            </div>
        </div>

        @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:20px">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="margin-bottom:18px">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name',$product->name) }}" required
                    style="width:100%;padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                    onfocus="this.style.borderColor='#d97706';this.style.background='white'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
            </div>

            <div style="margin-bottom:18px">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Kategori *</label>
                <select name="category_id" required
                    style="width:100%;padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;cursor:pointer">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id',$product->category_id)==$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px">
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Harga (Rp) *</label>
                    <div style="position:relative">
                        <span style="position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:600;color:#64748b">Rp</span>
                        <input type="number" name="price" value="{{ old('price',$product->price) }}" min="0" required
                            style="width:100%;padding:12px 12px 12px 38px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                            onfocus="this.style.borderColor='#d97706';this.style.background='white'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Stok *</label>
                    <input type="number" name="stock" value="{{ old('stock',$product->stock) }}" min="0" required
                        style="width:100%;padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                        onfocus="this.style.borderColor='#d97706';this.style.background='white'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:28px">
                <button type="submit"
                    style="flex:1;padding:13px;background:linear-gradient(135deg,#d97706,#b45309);color:white;border:none;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(217,119,6,0.3)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                    💾 Perbarui Produk
                </button>
                <a href="{{ route('products.index') }}"
                    style="flex:1;padding:13px;background:#f8fafc;color:#64748b;border:1.5px solid #e2e8f0;border-radius:11px;font-size:14px;font-weight:600;text-decoration:none;display:flex;align-items:center;justify-content:center">
                    ← Batal
                </a>
            </div>
        </form>
    </div>

    {{-- Panel Kanan --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        {{-- Foto --}}
        <div style="background:white;border-radius:16px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px">Foto Produk</div>

            <div id="previewWrap" onclick="document.getElementById('photoInput').click()"
                style="width:100%;height:180px;border-radius:12px;border:2px dashed #e2e8f0;background:#f8fafc;cursor:pointer;transition:.2s;overflow:hidden;position:relative;display:flex;align-items:center;justify-content:center"
                onmouseover="this.style.borderColor='#d97706'" onmouseout="this.style.borderColor='#e2e8f0'">
                @if($product->photo)
                    <img id="previewImg" src="{{ asset('uploads/'.$product->photo) }}" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                    <div id="previewPlaceholder" style="display:none;text-align:center;color:#94a3b8;position:relative;z-index:1">
                @else
                    <img id="previewImg" src="" style="display:none;width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                    <div id="previewPlaceholder" style="text-align:center;color:#94a3b8">
                @endif
                        <div style="font-size:32px;margin-bottom:6px">📷</div>
                        <div style="font-size:11px;font-weight:600">Klik untuk ganti foto</div>
                    </div>
            </div>

            <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none" onchange="previewFoto(event)">
            <button type="button" onclick="document.getElementById('photoInput').click()"
                style="width:100%;margin-top:10px;padding:9px;border-radius:9px;border:1.5px solid #e2e8f0;background:white;color:#374151;font-size:12px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s"
                onmouseover="this.style.borderColor='#d97706';this.style.color='#d97706'"
                onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151'">
                📂 Ganti Foto
            </button>
        </div>

        {{-- Info produk --}}
        <div style="background:white;border-radius:16px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">Info Produk</div>
            <div style="display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">ID Produk</span>
                    <span style="font-size:12px;font-weight:700;color:#0f172a">#{{ $product->id }}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">Stok saat ini</span>
                    <span style="font-size:12px;font-weight:700;color:{{ $product->stock<=0 ? '#dc2626' : ($product->stock<=10 ? '#d97706' : '#16a34a') }}">{{ $product->stock }} unit</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">Harga saat ini</span>
                    <span style="font-size:12px;font-weight:700;color:#0f172a">Rp {{ number_format($product->price,0,',','.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">Nilai stok</span>
                    <span style="font-size:12px;font-weight:700;color:#0f172a">Rp {{ number_format($product->price*$product->stock,0,',','.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">Dibuat</span>
                    <span style="font-size:12px;font-weight:700;color:#0f172a">{{ $product->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Danger zone --}}
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:16px;padding:18px">
            <div style="font-size:12px;font-weight:700;color:#b91c1c;margin-bottom:10px">⚠️ Danger Zone</div>
            <div style="font-size:12px;color:#991b1b;margin-bottom:12px;line-height:1.6">Menghapus produk akan menghilangkan data secara permanen dan tidak bisa dipulihkan.</div>
            <form action="{{ route('products.destroy',$product->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus produk {{ $product->name }}? Tindakan ini tidak bisa dibatalkan.')"
                    style="width:100%;padding:10px;border-radius:9px;border:none;background:#dc2626;color:white;font-size:12px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s"
                    onmouseover="this.style.background='#b91c1c'"
                    onmouseout="this.style.background='#dc2626'">
                    🗑 Hapus Produk Ini
                </button>
            </form>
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
