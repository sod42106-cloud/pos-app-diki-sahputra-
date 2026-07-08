@extends('layouts.app')
@section('title','Profile')
@section('page-title','👤 Profile Saya')

@section('content')

{{-- Flash Messages --}}
@if(session('status') === 'profile-updated')
<div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:12px 18px;border-radius:10px;margin-bottom:18px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px">
    ✅ Profil berhasil diperbarui!
</div>
@endif
@if(session('status') === 'password-updated')
<div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:12px 18px;border-radius:10px;margin-bottom:18px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px">
    ✅ Password berhasil diperbarui!
</div>
@endif

<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start">

    {{-- ══ KOLOM KIRI: Foto Profil ══ --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Card Foto --}}
        <div style="background:white;border-radius:18px;box-shadow:0 2px 10px rgba(0,0,0,.07);overflow:hidden">

            {{-- Header gradient --}}
            <div style="background:linear-gradient(135deg,#1565c0,#0a3880);padding:28px 20px 60px;text-align:center;position:relative">
                <div style="position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,0.05) 1px,transparent 1px);background-size:20px 20px"></div>
            </div>

            {{-- Avatar --}}
            <div style="text-align:center;margin-top:-50px;position:relative;padding:0 20px 24px">
                <div style="position:relative;display:inline-block">

                    {{-- Avatar utama --}}
                    <div id="avatarWrap" style="width:100px;height:100px;border-radius:50%;border:4px solid white;box-shadow:0 4px 16px rgba(0,0,0,.15);overflow:hidden;background:linear-gradient(135deg,#1565c0,#0a3880);display:flex;align-items:center;justify-content:center;margin:0 auto">
                        @if($user->photo)
                            <img id="avatarImg" src="{{ asset('uploads/profiles/'.$user->photo) }}"
                                style="width:100%;height:100%;object-fit:cover;display:block"
                                onerror="this.style.display='none';document.getElementById('avatarInitial').style.display='flex'">
                            <div id="avatarInitial" style="display:none;width:100%;height:100%;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:white">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                        @else
                            <div id="avatarInitial" style="display:flex;width:100%;height:100%;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:white">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                        @endif
                    </div>

                    {{-- Tombol Upload 📷 --}}
                    <label for="photoInput"
                        style="position:absolute;bottom:0;right:0;width:30px;height:30px;border-radius:50%;background:#1d4ed8;border:2px solid white;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:14px;box-shadow:0 2px 8px rgba(29,78,216,0.4);transition:.2s;z-index:2"
                        title="Ganti foto"
                        onmouseover="this.style.background='#1e40af';this.style.transform='scale(1.1)'"
                        onmouseout="this.style.background='#1d4ed8';this.style.transform='scale(1)'">
                        📷
                    </label>

                    {{-- Tombol Hapus 🗑 --}}
                    @if($user->photo)
                    <form action="{{ route('profile.photo.delete') }}" method="POST"
                          style="position:absolute;bottom:0;left:0;z-index:2"
                          onsubmit="return confirm('Hapus foto profil?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            style="width:30px;height:30px;border-radius:50%;background:#dc2626;border:2px solid white;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;box-shadow:0 2px 8px rgba(220,38,38,0.4);transition:.2s;padding:0"
                            title="Hapus foto"
                            onmouseover="this.style.background='#b91c1c';this.style.transform='scale(1.1)'"
                            onmouseout="this.style.background='#dc2626';this.style.transform='scale(1)'">
                            🗑
                        </button>
                    </form>
                    @endif

                </div>

                <div style="margin-top:14px">
                    <div style="font-size:16px;font-weight:800;color:#0f172a">{{ $user->name }}</div>
                    <div style="font-size:12px;color:#94a3b8;margin-top:3px">{{ $user->email }}</div>
                    <div style="display:inline-flex;align-items:center;gap:5px;margin-top:8px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:20px;padding:4px 12px">
                        <span style="font-size:11px;font-weight:700;color:#1d4ed8">{{ ucfirst($user->role ?? 'admin') }}</span>
                    </div>
                </div>
            </div>

            {{-- Stats mini --}}
            <div style="border-top:1px solid #f1f5f9;display:grid;grid-template-columns:1fr 1fr;text-align:center">
                @php
                    $totalTrx = \App\Models\Transaction::where('user_id',$user->id)->count();
                    $bergabung = $user->created_at->diffInDays(now());
                @endphp
                <div style="padding:14px;border-right:1px solid #f1f5f9">
                    <div style="font-size:18px;font-weight:800;color:#0f172a">{{ $totalTrx }}</div>
                    <div style="font-size:10px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.4px;margin-top:2px">Transaksi</div>
                </div>
                <div style="padding:14px">
                    <div style="font-size:18px;font-weight:800;color:#0f172a">{{ $bergabung }}</div>
                    <div style="font-size:10px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.4px;margin-top:2px">Hari bergabung</div>
                </div>
            </div>
        </div>

        {{-- Info Akun --}}
        <div style="background:white;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px">Info Akun</div>
            <div style="display:flex;flex-direction:column;gap:11px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Status</span>
                    <span style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700">🟢 Aktif</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Role</span>
                    <span style="font-size:12px;font-weight:600;color:#0f172a">{{ ucfirst($user->role ?? 'Admin') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Bergabung</span>
                    <span style="font-size:12px;font-weight:600;color:#0f172a">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:12px;color:#64748b">Email verified</span>
                    @if($user->email_verified_at)
                        <span style="font-size:11px;color:#15803d;font-weight:600">✅ Terverifikasi</span>
                    @else
                        <span style="font-size:11px;color:#d97706;font-weight:600">⚠️ Belum</span>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- ══ KOLOM KANAN: Form Edit ══ --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Form Update Profil --}}
        <div style="background:white;border-radius:14px;padding:26px 28px;box-shadow:0 2px 8px rgba(0,0,0,.06)">

            <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid #f1f5f9">
                <div style="width:40px;height:40px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:18px">👤</div>
                <div>
                    <div style="font-size:15px;font-weight:700;color:#0f172a">Informasi Profil</div>
                    <div style="font-size:12px;color:#94a3b8">Perbarui nama, email, dan info pribadi</div>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PATCH')

                {{-- Hidden input foto --}}
                <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none" onchange="previewAvatar(event)">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name',$user->name) }}" required
                            style="width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                            onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone',$user->phone) }}" placeholder="Contoh: 08123456789"
                            style="width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                            onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                    </div>
                </div>

                <div style="margin-bottom:14px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Alamat Email *</label>
                    <input type="email" name="email" value="{{ old('email',$user->email) }}" required
                        style="width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s"
                        onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                    @error('email')
                        <div style="font-size:11px;color:#dc2626;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom:20px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Bio / Catatan</label>
                    <textarea name="bio" rows="3" placeholder="Tulis sedikit tentang diri Anda..."
                        style="width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#f8fafc;transition:.2s;resize:vertical"
                        onfocus="this.style.borderColor='#1d4ed8';this.style.background='white'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">{{ old('bio',$user->bio) }}</textarea>
                </div>

                <button type="submit"
                    style="padding:11px 28px;background:linear-gradient(135deg,#1d4ed8,#1e40af);color:white;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(29,78,216,0.3)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                    💾 Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- Form Ganti Password --}}
        <div style="background:white;border-radius:14px;padding:26px 28px;box-shadow:0 2px 8px rgba(0,0,0,.06)">

            <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid #f1f5f9">
                <div style="width:40px;height:40px;border-radius:10px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:18px">🔐</div>
                <div>
                    <div style="font-size:15px;font-weight:700;color:#0f172a">Ganti Password</div>
                    <div style="font-size:12px;color:#94a3b8">Pastikan password baru minimal 8 karakter</div>
                </div>
            </div>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf @method('PUT')

                <div style="margin-bottom:14px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Password Lama *</label>
                    <div style="position:relative">
                        <input type="password" name="current_password" id="curPwd"
                            placeholder="Masukkan password saat ini"
                            style="width:100%;padding:11px 40px 11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;outline:none;background:#f8fafc;transition:.2s"
                            onfocus="this.style.borderColor='#d97706';this.style.background='white'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                        <span onclick="togglePwd('curPwd','e1')" id="e1" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;font-size:15px;color:#cbd5e1">👁</span>
                    </div>
                    @error('current_password')
                        <div style="font-size:11px;color:#dc2626;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Password Baru *</label>
                        <div style="position:relative">
                            <input type="password" name="password" id="newPwd"
                                placeholder="Min. 8 karakter"
                                oninput="checkStrength(this.value)"
                                style="width:100%;padding:11px 40px 11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;outline:none;background:#f8fafc;transition:.2s"
                                onfocus="this.style.borderColor='#d97706';this.style.background='white'"
                                onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                            <span onclick="togglePwd('newPwd','e2')" id="e2" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;font-size:15px;color:#cbd5e1">👁</span>
                        </div>
                        {{-- Strength bar --}}
                        <div style="display:flex;gap:3px;margin-top:6px">
                            <div class="sbar" id="sb1" style="height:3px;flex:1;border-radius:3px;background:#e2e8f0;transition:.3s"></div>
                            <div class="sbar" id="sb2" style="height:3px;flex:1;border-radius:3px;background:#e2e8f0;transition:.3s"></div>
                            <div class="sbar" id="sb3" style="height:3px;flex:1;border-radius:3px;background:#e2e8f0;transition:.3s"></div>
                            <div class="sbar" id="sb4" style="height:3px;flex:1;border-radius:3px;background:#e2e8f0;transition:.3s"></div>
                        </div>
                        <div id="strText" style="font-size:10px;color:#94a3b8;margin-top:3px">Masukkan password</div>
                        @error('password')
                            <div style="font-size:11px;color:#dc2626;margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">Konfirmasi *</label>
                        <div style="position:relative">
                            <input type="password" name="password_confirmation" id="confPwd"
                                placeholder="Ulangi password baru"
                                oninput="checkMatch()"
                                style="width:100%;padding:11px 40px 11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;outline:none;background:#f8fafc;transition:.2s"
                                onfocus="this.style.borderColor='#d97706';this.style.background='white'"
                                onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                            <span onclick="togglePwd('confPwd','e3')" id="e3" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;font-size:15px;color:#cbd5e1">👁</span>
                        </div>
                        <div id="matchMsg" style="font-size:10px;margin-top:4px;min-height:14px"></div>
                    </div>
                </div>

                <button type="submit"
                    style="padding:11px 28px;background:linear-gradient(135deg,#d97706,#b45309);color:white;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(217,119,6,0.3)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                    🔑 Perbarui Password
                </button>
            </form>
        </div>

        {{-- Danger Zone --}}
        <div style="background:white;border-radius:14px;padding:22px 28px;box-shadow:0 2px 8px rgba(0,0,0,.06);border:1px solid #fecaca">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                <div style="width:40px;height:40px;border-radius:10px;background:#fef2f2;display:flex;align-items:center;justify-content:center;font-size:18px">⚠️</div>
                <div>
                    <div style="font-size:15px;font-weight:700;color:#b91c1c">Hapus Akun</div>
                    <div style="font-size:12px;color:#94a3b8">Tindakan ini permanen dan tidak bisa dibatalkan</div>
                </div>
            </div>
            <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun? Semua data akan hilang permanen!')">
                @csrf @method('DELETE')
                <div style="display:flex;gap:12px;align-items:flex-end">
                    <div style="flex:1">
                        <label style="display:block;font-size:11px;font-weight:700;color:#374151;margin-bottom:7px">Masukkan password untuk konfirmasi</label>
                        <input type="password" name="password" placeholder="Password kamu"
                            style="width:100%;padding:10px 14px;border:1.5px solid #fecaca;border-radius:10px;font-size:13px;font-family:'Inter',sans-serif;outline:none;background:#fef2f2">
                    </div>
                    <button type="submit"
                        style="padding:10px 20px;background:#dc2626;color:white;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;white-space:nowrap">
                        🗑 Hapus Akun
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
// Preview avatar sebelum upload — topbar ikut berubah realtime
function previewAvatar(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const src = e.target.result;

        // Update avatar di card profile
        const wrap = document.getElementById('avatarWrap');
        wrap.innerHTML = `<img src="${src}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block">`;

        // Update avatar di topbar (semua elemen dengan class topbar-avatar atau admin-avatar)
        document.querySelectorAll('.topbar-avatar, .admin-avatar').forEach(el => {
            el.style.padding = '0';
            el.style.overflow = 'hidden';
            el.innerHTML = `<img src="${src}" style="width:100%;height:100%;object-fit:cover;border-radius:50%">`;
        });
    };
    reader.readAsDataURL(file);
}

// Toggle show/hide password
function togglePwd(fieldId, eyeId) {
    const f = document.getElementById(fieldId);
    const e = document.getElementById(eyeId);
    f.type = f.type === 'password' ? 'text' : 'password';
    e.textContent = f.type === 'password' ? '👁' : '🙈';
}

// Password strength
function checkStrength(val) {
    const bars  = ['sb1','sb2','sb3','sb4'].map(id => document.getElementById(id));
    const label = document.getElementById('strText');
    bars.forEach(b => b.style.background = '#e2e8f0');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const clr = ['#ef4444','#f97316','#eab308','#22c55e'];
    const lbl = ['Lemah','Cukup','Kuat','Sangat Kuat'];
    if (val.length > 0) {
        for (let i = 0; i < score; i++) bars[i].style.background = clr[score-1];
        label.textContent = lbl[score-1];
        label.style.color = clr[score-1];
    } else {
        label.textContent = 'Masukkan password';
        label.style.color = '#94a3b8';
    }
    checkMatch();
}

// Check match
function checkMatch() {
    const p1  = document.getElementById('newPwd').value;
    const p2  = document.getElementById('confPwd').value;
    const msg = document.getElementById('matchMsg');
    if (!p2) { msg.textContent = ''; return; }
    if (p1 === p2) { msg.textContent = '✓ Cocok'; msg.style.color = '#22c55e'; }
    else           { msg.textContent = '✗ Tidak cocok'; msg.style.color = '#ef4444'; }
}
</script>
@endpush
