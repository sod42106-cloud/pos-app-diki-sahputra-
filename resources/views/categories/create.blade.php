@extends('layouts.app')
@section('title','Tambah Kategori')
@section('page-title','📂 Tambah Kategori')

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:18px;align-items:start">

    {{-- Form Utama --}}
    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 2px 8px rgba(0,0,0,.06)">

        <div style="display:flex;align-items:center;gap:14px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid #f1f5f9">
            <div style="width:48px;height:48px;border-radius:12px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:24px">📂</div>
            <div>
                <div style="font-size:17px;font-weight:800;color:#0f172a">Tambah Kategori Baru</div>
                <div style="font-size:13px;color:#94a3b8;margin-top:2px">Isi nama kategori untuk mengelompokkan produk</div>
            </div>
        </div>

        @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST" id="createForm">
            @csrf

            <div style="margin-bottom:20px">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">
                    Nama Kategori <span style="color:#dc2626">*</span>
                </label>
                <input type="text" name="name" id="namaInput"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Minuman Panas, Makanan Berat, Snack..."
                    required autofocus
                    oninput="updatePreview()"
                    style="width:100%;padding:13px 16px;border:1.5px solid #e2e8f0;border-radius:11px;font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                    onfocus="this.style.borderColor='#1d4ed8';this.style.background='white';this.style.boxShadow='0 0 0 3px rgba(29,78,216,0.08)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';this.style.boxShadow='none'">
                <div style="font-size:11px;color:#94a3b8;margin-top:6px">💡 Gunakan nama yang jelas dan mudah dikenali kasir</div>
            </div>

            <div style="display:flex;gap:10px;margin-top:28px">
                <button type="submit"
                    style="flex:1;padding:13px;background:linear-gradient(135deg,#16a34a,#15803d);color:white;border:none;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s;display:flex;align-items:center;justify-content:center;gap:7px"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(22,163,74,0.3)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                    💾 Simpan Kategori
                </button>
                <a href="{{ route('categories.index') }}"
                    style="flex:1;padding:13px;background:#f8fafc;color:#64748b;border:1.5px solid #e2e8f0;border-radius:11px;font-size:14px;font-weight:600;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:7px;transition:.2s"
                    onmouseover="this.style.borderColor='#94a3b8'"
                    onmouseout="this.style.borderColor='#e2e8f0'">
                    ← Batal
                </a>
            </div>
        </form>
    </div>

    {{-- Panel Kanan: Preview + Tips --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        {{-- Preview Card --}}
        <div style="background:white;border-radius:16px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px">Preview Kategori</div>
            <div style="background:#f8fafc;border-radius:12px;border:1.5px solid #e2e8f0;padding:16px;display:flex;align-items:center;gap:12px">
                <div style="width:42px;height:42px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:20px">📂</div>
                <div>
                    <div id="previewNama" style="font-size:14px;font-weight:700;color:#0f172a">Nama kategori...</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:2px">0 produk</div>
                </div>
            </div>
        </div>

        {{-- Tips --}}
        <div style="background:linear-gradient(135deg,#f0f9ff,#e0f2fe);border:1px solid #bae6fd;border-radius:16px;padding:20px">
            <div style="font-size:13px;font-weight:700;color:#0369a1;margin-bottom:12px">💡 Tips Penamaan Kategori</div>
            <div style="display:flex;flex-direction:column;gap:8px">
                @foreach(['Minuman Panas','Minuman Dingin','Makanan Berat','Makanan Ringan','Snack & Cemilan','Dessert & Kue'] as $tip)
                <div onclick="document.getElementById('namaInput').value='{{ $tip }}';updatePreview()"
                    style="background:white;border:1px solid #bae6fd;border-radius:8px;padding:8px 12px;font-size:12px;font-weight:500;color:#0369a1;cursor:pointer;transition:.15s"
                    onmouseover="this.style.background='#eff6ff'"
                    onmouseout="this.style.background='white'">
                    + {{ $tip }}
                </div>
                @endforeach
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
