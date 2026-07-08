@extends('layouts.app')
@section('title','Edit Kategori')
@section('page-title','✏️ Edit Kategori')

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:18px;align-items:start">

    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 2px 8px rgba(0,0,0,.06)">

        <div style="display:flex;align-items:center;gap:14px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid #f1f5f9">
            <div style="width:48px;height:48px;border-radius:12px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:24px">✏️</div>
            <div>
                <div style="font-size:17px;font-weight:800;color:#0f172a">Edit Kategori</div>
                <div style="font-size:13px;color:#94a3b8;margin-top:2px">Perbarui nama kategori <strong>{{ $category->name }}</strong></div>
            </div>
        </div>

        @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:20px">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf @method('PUT')

            <div style="margin-bottom:20px">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">
                    Nama Kategori <span style="color:#dc2626">*</span>
                </label>
                <input type="text" name="name" id="namaInput"
                    value="{{ old('name', $category->name) }}"
                    required autofocus
                    oninput="updatePreview()"
                    style="width:100%;padding:13px 16px;border:1.5px solid #e2e8f0;border-radius:11px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                    onfocus="this.style.borderColor='#d97706';this.style.background='white';this.style.boxShadow='0 0 0 3px rgba(217,119,6,0.08)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';this.style.boxShadow='none'">
            </div>

            <div style="display:flex;gap:10px;margin-top:28px">
                <button type="submit"
                    style="flex:1;padding:13px;background:linear-gradient(135deg,#d97706,#b45309);color:white;border:none;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s;display:flex;align-items:center;justify-content:center;gap:7px"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(217,119,6,0.3)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                    💾 Perbarui
                </button>
                <a href="{{ route('categories.index') }}"
                    style="flex:1;padding:13px;background:#f8fafc;color:#64748b;border:1.5px solid #e2e8f0;border-radius:11px;font-size:14px;font-weight:600;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:7px">
                    ← Batal
                </a>
            </div>
        </form>
    </div>

    {{-- Info panel kanan --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        <div style="background:white;border-radius:16px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px">Preview</div>
            <div style="background:#f8fafc;border-radius:12px;border:1.5px solid #e2e8f0;padding:16px;display:flex;align-items:center;gap:12px">
                <div style="width:42px;height:42px;border-radius:10px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:20px">✏️</div>
                <div>
                    <div id="previewNama" style="font-size:14px;font-weight:700;color:#0f172a">{{ $category->name }}</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:2px">{{ $category->products->count() }} produk</div>
                </div>
            </div>
        </div>

        <div style="background:#fefce8;border:1px solid #fde68a;border-radius:16px;padding:20px">
            <div style="font-size:13px;font-weight:700;color:#854d0e;margin-bottom:10px">⚠️ Perhatian</div>
            <div style="font-size:12px;color:#92400e;line-height:1.6">
                Mengubah nama kategori akan mempengaruhi tampilan di semua halaman termasuk kasir dan laporan. Pastikan nama baru tetap jelas dan mudah dikenali.
            </div>
        </div>

        <div style="background:white;border-radius:16px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">Info Kategori</div>
            <div style="display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">ID</span>
                    <span style="font-size:12px;font-weight:700;color:#0f172a">#{{ $category->id }}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">Total Produk</span>
                    <span style="font-size:12px;font-weight:700;color:#0f172a">{{ $category->products->count() }} produk</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px;color:#64748b">Dibuat</span>
                    <span style="font-size:12px;font-weight:700;color:#0f172a">{{ $category->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updatePreview() {
    const val = document.getElementById('namaInput').value;
    document.getElementById('previewNama').textContent = val || 'Nama kategori...';
}
</script>
@endpush
