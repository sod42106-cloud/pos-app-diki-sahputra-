@extends('layouts.app')
@section('title','Pengaturan')
@section('page-title','⚙️ Pengaturan Sistem')

@section('content')

{{-- Header --}}
<div style="background:linear-gradient(135deg,#1565c0,#0a3880);border-radius:16px;padding:24px 28px;margin-bottom:22px;position:relative;overflow:hidden">
    <div style="position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,0.05) 1px,transparent 1px);background-size:20px 20px"></div>
    <div style="position:relative;z-index:1;display:flex;align-items:center;gap:16px">
        <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;font-size:26px">⚙️</div>
        <div>
            <div style="font-size:18px;font-weight:800;color:white">Pengaturan Sistem</div>
            <div style="font-size:13px;color:rgba(255,255,255,.6);margin-top:3px">Konfigurasi toko, tampilan, notifikasi, dan keamanan</div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="flash flash-success">{!! session('success') !!}</div>
@endif

{{-- ══ TAB NAVIGASI ══ --}}
<div style="display:flex;gap:6px;margin-bottom:18px;overflow-x:auto;padding-bottom:2px" id="settingsTabs">
    @foreach([
        ['general','🏪','Umum'],
        ['appearance','🎨','Tampilan'],
        ['receipt','🧾','Struk'],
        ['notif','🔔','Notifikasi'],
        ['security','🔒','Keamanan'],
        ['system','💻','Sistem'],
    ] as [$key,$icon,$label])
    <button type="button" onclick="switchTab('{{ $key }}')" id="tabBtn-{{ $key }}"
        class="settings-tab-btn {{ $loop->first ? 'active' : '' }}"
        style="display:flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;border:1.5px solid var(--border-input);background:var(--bg-card);color:var(--text-secondary);font-size:13px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s;white-space:nowrap;flex-shrink:0">
        <span>{{ $icon }}</span> {{ $label }}
    </button>
    @endforeach
</div>

<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

{{-- ══ TAB: UMUM ══ --}}
<div class="settings-tab-content" id="tab-general">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:18px">🏪</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Informasi Toko</div>
                <div style="font-size:12px;color:var(--text-muted)">Tampil di struk dan laporan</div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Nama Toko</label>
            <input type="text" name="store_name" class="form-control" value="{{ setting('store_name','Tanah Merah Caffe') }}">
        </div>
        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Tagline / Slogan</label>
            <input type="text" name="store_tagline" class="form-control" value="{{ setting('store_tagline','Sistem Point of Sale') }}">
        </div>
        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Alamat Toko</label>
            <textarea name="store_address" rows="2" class="form-control" style="resize:vertical">{{ setting('store_address','') }}</textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">No. Telepon</label>
                <input type="text" name="store_phone" class="form-control" value="{{ setting('store_phone','') }}" placeholder="0812-xxxx-xxxx">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Instagram</label>
                <input type="text" name="store_instagram" class="form-control" value="{{ setting('store_instagram','') }}" placeholder="@namatoko">
            </div>
        </div>
    </div>

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:18px">📈</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Bisnis & Transaksi</div>
                <div style="font-size:12px;color:var(--text-muted)">Aturan dasar operasional kasir</div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Mata Uang</label>
            <select name="currency" class="form-control">
                <option value="IDR" {{ setting('currency','IDR')==='IDR'?'selected':'' }}>🇮🇩 IDR — Rupiah (Rp)</option>
                <option value="USD" {{ setting('currency','IDR')==='USD'?'selected':'' }}>🇺🇸 USD — Dollar ($)</option>
                <option value="MYR" {{ setting('currency','IDR')==='MYR'?'selected':'' }}>🇲🇾 MYR — Ringgit (RM)</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Zona Waktu</label>
            <select name="timezone" class="form-control">
                <option value="Asia/Jakarta"  {{ setting('timezone','Asia/Jakarta')==='Asia/Jakarta' ?'selected':'' }}>WIB — Asia/Jakarta</option>
                <option value="Asia/Makassar" {{ setting('timezone','Asia/Jakarta')==='Asia/Makassar'?'selected':'' }}>WITA — Asia/Makassar</option>
                <option value="Asia/Jayapura" {{ setting('timezone','Asia/Jakarta')==='Asia/Jayapura'?'selected':'' }}>WIT — Asia/Jayapura</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Diskon Maksimal Kasir</label>
            <div style="position:relative">
                <input type="number" name="max_discount" min="0" max="100" class="form-control" style="padding-right:40px" value="{{ setting('max_discount',100) }}">
                <span style="position:absolute;right:14px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:600;color:var(--text-muted)">%</span>
            </div>
        </div>
        <div class="form-group" style="margin-bottom:0">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Format Nomor Invoice</label>
            <select name="invoice_format" class="form-control">
                <option value="INV-YMDHIS" {{ setting('invoice_format','INV-YMDHIS')==='INV-YMDHIS'?'selected':'' }}>INV-20260629143022</option>
                <option value="INV-COUNTER" {{ setting('invoice_format','INV-YMDHIS')==='INV-COUNTER'?'selected':'' }}>INV-000123</option>
            </select>
        </div>
    </div>

</div>
</div>

{{-- ══ TAB: TAMPILAN ══ --}}
<div class="settings-tab-content" id="tab-appearance" style="display:none">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

    {{-- Mode Tema --}}
    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#fdf4ff;display:flex;align-items:center;justify-content:center;font-size:18px">🎨</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Mode Tampilan</div>
                <div style="font-size:12px;color:var(--text-muted)">Pilih tema terang atau gelap</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            {{-- Card Light --}}
            <div onclick="selectThemeCard('light')" id="themeCardLight"
                style="border-radius:14px;border:2px solid var(--border-input);overflow:hidden;cursor:pointer;transition:.2s">
                <div style="background:#f0f2f7;padding:14px;display:flex;flex-direction:column;gap:6px">
                    <div style="background:#1565c0;height:18px;border-radius:5px;width:60%"></div>
                    <div style="background:white;height:40px;border-radius:6px;box-shadow:0 1px 3px rgba(0,0,0,.1)"></div>
                    <div style="background:white;height:24px;border-radius:6px;box-shadow:0 1px 3px rgba(0,0,0,.1)"></div>
                </div>
                <div style="padding:10px 12px;background:var(--bg-card);display:flex;align-items:center;gap:8px;border-top:1px solid var(--border-color)">
                    <span style="font-size:16px">☀️</span>
                    <span style="font-size:13px;font-weight:700;color:var(--text-primary)">Terang</span>
                    <span id="checkLight" style="margin-left:auto;color:#16a34a;font-weight:800;display:none">✓</span>
                </div>
            </div>

            {{-- Card Dark --}}
            <div onclick="selectThemeCard('dark')" id="themeCardDark"
                style="border-radius:14px;border:2px solid var(--border-input);overflow:hidden;cursor:pointer;transition:.2s">
                <div style="background:#0f1419;padding:14px;display:flex;flex-direction:column;gap:6px">
                    <div style="background:#1565c0;height:18px;border-radius:5px;width:60%"></div>
                    <div style="background:#1a2129;height:40px;border-radius:6px"></div>
                    <div style="background:#1a2129;height:24px;border-radius:6px"></div>
                </div>
                <div style="padding:10px 12px;background:var(--bg-card);display:flex;align-items:center;gap:8px;border-top:1px solid var(--border-color)">
                    <span style="font-size:16px">🌙</span>
                    <span style="font-size:13px;font-weight:700;color:var(--text-primary)">Gelap</span>
                    <span id="checkDark" style="margin-left:auto;color:#16a34a;font-weight:800;display:none">✓</span>
                </div>
            </div>
        </div>

        <div style="margin-top:14px;background:var(--bg-soft);border:1px solid var(--border-color);border-radius:10px;padding:12px 14px;font-size:12px;color:var(--text-secondary);display:flex;gap:8px;align-items:flex-start">
            <span>💡</span>
            <span>Perubahan tema langsung terlihat di seluruh halaman secara realtime, dan tersimpan otomatis di perangkat ini.</span>
        </div>
    </div>

    {{-- Aksen Warna --}}
    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:18px">🖌️</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Warna Aksen Sidebar</div>
                <div style="font-size:12px;color:var(--text-muted)">Ganti warna gradient sidebar</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:16px">
            @php
                $colors = [
                    'blue'   => ['#1565c0','#072d6b','Biru'],
                    'green'  => ['#16a34a','#14532d','Hijau'],
                    'purple' => ['#7c3aed','#4c1d95','Ungu'],
                    'red'    => ['#dc2626','#7f1d1d','Merah'],
                ];
            @endphp
            @foreach($colors as $key => [$c1,$c2,$label])
            <div onclick="selectAccent('{{ $key }}','{{ $c1 }}','{{ $c2 }}')" id="accentCard-{{ $key }}"
                style="cursor:pointer;border-radius:12px;border:2px solid {{ setting('accent_color','blue')===$key ? '#1d4ed8' : 'var(--border-input)' }};overflow:hidden;transition:.2s">
                <div style="height:50px;background:linear-gradient(160deg,{{ $c1 }},{{ $c2 }})"></div>
                <div style="padding:7px;text-align:center;font-size:11px;font-weight:700;color:var(--text-secondary);background:var(--bg-card)">{{ $label }}</div>
            </div>
            @endforeach
        </div>
        <input type="hidden" name="accent_color" id="accentColorInput" value="{{ setting('accent_color','blue') }}">

        <div class="form-group" style="margin-bottom:0">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Ukuran Font</label>
            <select name="font_size" class="form-control">
                <option value="small"  {{ setting('font_size','normal')==='small' ?'selected':'' }}>Kecil</option>
                <option value="normal" {{ setting('font_size','normal')==='normal'?'selected':'' }}>Normal (Default)</option>
                <option value="large"  {{ setting('font_size','normal')==='large' ?'selected':'' }}>Besar</option>
            </select>
        </div>
    </div>

</div>
</div>

{{-- ══ TAB: STRUK ══ --}}
<div class="settings-tab-content" id="tab-receipt" style="display:none">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:18px">🧾</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Konten Struk</div>
                <div style="font-size:12px;color:var(--text-muted)">Pesan dan footer yang tampil di struk</div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Pesan di Struk</label>
            <input type="text" name="receipt_message" class="form-control" value="{{ setting('receipt_message','Terima kasih telah mengunjungi kami!') }}">
        </div>
        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Quote / Kutipan</label>
            <input type="text" name="receipt_quote" class="form-control" value="{{ setting('receipt_quote','Secangkir kopi buat relasi yang menumbuhkan rasa cinta') }}">
        </div>
        <div class="form-group" style="margin-bottom:0">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Nomor WhatsApp Toko</label>
            <input type="text" name="store_wa" class="form-control" value="{{ setting('store_wa','') }}" placeholder="628xxxxxxxxxx">
            <div style="font-size:11px;color:var(--text-muted);margin-top:4px">Format: 628xxx (tanpa + atau 0 di depan)</div>
        </div>
    </div>

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:18px">🎛️</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Opsi Cetak</div>
                <div style="font-size:12px;color:var(--text-muted)">Pengaturan tampilan cetak struk</div>
            </div>
        </div>

        @foreach([
            ['auto_print','Auto print struk','Langsung buka dialog cetak setelah lunas'],
            ['show_qr','Tampilkan QR code','QR placeholder di bagian bawah struk'],
            ['show_logo_receipt','Tampilkan logo di struk','Logo toko muncul di header struk'],
        ] as [$key,$label,$desc])
        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--bg-soft);border-radius:10px;border:1px solid var(--border-color);margin-bottom:10px">
            <div>
                <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ $label }}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:1px">{{ $desc }}</div>
            </div>
            <label class="toggle-switch">
                <input type="checkbox" name="{{ $key }}" value="1" {{ setting($key,'1') == '1' ? 'checked' : '' }}>
                <span class="toggle-track"></span>
                <span class="toggle-thumb"></span>
            </label>
        </div>
        @endforeach
    </div>

</div>
</div>

{{-- ══ TAB: NOTIFIKASI ══ --}}
<div class="settings-tab-content" id="tab-notif" style="display:none">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:18px">📦</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Ambang Batas Stok</div>
                <div style="font-size:12px;color:var(--text-muted)">Kapan notif stok muncul</div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Batas Stok Menipis</label>
            <div style="position:relative">
                <input type="number" name="low_stock_threshold" min="1" max="100" class="form-control" style="padding-right:50px" value="{{ setting('low_stock_threshold',10) }}">
                <span style="position:absolute;right:14px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:600;color:var(--text-muted)">unit</span>
            </div>
            <div style="font-size:11px;color:var(--text-muted);margin-top:4px">Notif kuning muncul jika stok ≤ nilai ini</div>
        </div>
        <div class="form-group" style="margin-bottom:0">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Batas Stok Kritis</label>
            <div style="position:relative">
                <input type="number" name="critical_stock_threshold" min="0" max="20" class="form-control" style="padding-right:50px" value="{{ setting('critical_stock_threshold',5) }}">
                <span style="position:absolute;right:14px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:600;color:var(--text-muted)">unit</span>
            </div>
            <div style="font-size:11px;color:var(--text-muted);margin-top:4px">Notif merah + suara keras muncul jika stok ≤ nilai ini</div>
        </div>
    </div>

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:18px">🔔</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Jenis Notifikasi</div>
                <div style="font-size:12px;color:var(--text-muted)">Aktif/nonaktifkan tiap notif</div>
            </div>
        </div>

        @foreach([
            ['notif_sound','🔊 Suara notifikasi','Bunyi saat ada notif baru'],
            ['notif_low_stock','📉 Notif stok menipis','Peringatan saat stok rendah'],
            ['notif_payment','✅ Notif pembayaran lunas','Banner sukses saat transaksi lunas'],
            ['notif_new_transaction','🛒 Notif transaksi baru','Saat ada transaksi baru dibuat'],
        ] as [$key,$label,$desc])
        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--bg-soft);border-radius:10px;border:1px solid var(--border-color);margin-bottom:10px">
            <div>
                <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ $label }}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:1px">{{ $desc }}</div>
            </div>
            <label class="toggle-switch">
                <input type="checkbox" name="{{ $key }}" value="1" {{ setting($key,'1') == '1' ? 'checked' : '' }}>
                <span class="toggle-track"></span>
                <span class="toggle-thumb"></span>
            </label>
        </div>
        @endforeach
    </div>

</div>
</div>

{{-- ══ TAB: KEAMANAN ══ --}}
<div class="settings-tab-content" id="tab-security" style="display:none">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#fef2f2;display:flex;align-items:center;justify-content:center;font-size:18px">🔒</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Sesi & Akses</div>
                <div style="font-size:12px;color:var(--text-muted)">Atur keamanan login</div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" style="text-transform:uppercase;letter-spacing:.5px;font-weight:700">Auto Logout Setelah Idle</label>
            <select name="session_timeout" class="form-control">
                <option value="15"  {{ setting('session_timeout','60')=='15' ?'selected':'' }}>15 menit</option>
                <option value="30"  {{ setting('session_timeout','60')=='30' ?'selected':'' }}>30 menit</option>
                <option value="60"  {{ setting('session_timeout','60')=='60' ?'selected':'' }}>1 jam (Default)</option>
                <option value="0"   {{ setting('session_timeout','60')=='0'  ?'selected':'' }}>Tidak pernah</option>
            </select>
        </div>

        @foreach([
            ['require_password_delete','Wajib password saat hapus data','Konfirmasi password untuk hapus transaksi/produk'],
            ['lock_settings_admin','Settings hanya untuk Admin','Kasir tidak bisa akses halaman ini'],
        ] as [$key,$label,$desc])
        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--bg-soft);border-radius:10px;border:1px solid var(--border-color);margin-bottom:10px">
            <div>
                <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ $label }}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:1px">{{ $desc }}</div>
            </div>
            <label class="toggle-switch">
                <input type="checkbox" name="{{ $key }}" value="1" {{ setting($key,'0') == '1' ? 'checked' : '' }}>
                <span class="toggle-track"></span>
                <span class="toggle-thumb"></span>
            </label>
        </div>
        @endforeach
    </div>

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#fdf4ff;display:flex;align-items:center;justify-content:center;font-size:18px">👤</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Akun Aktif</div>
                <div style="font-size:12px;color:var(--text-muted)">Info akun yang sedang login</div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:11px">
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Nama</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ Auth::user()->name }}</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Email</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ Auth::user()->email }}</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Role</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ ucfirst(Auth::user()->role ?? 'Admin') }}</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Bergabung</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ Auth::user()->created_at->format('d M Y') }}</span></div>
        </div>
        <a href="{{ route('profile.edit') }}" style="display:block;text-align:center;margin-top:16px;padding:10px;border:1.5px solid var(--border-input);border-radius:10px;font-size:12px;font-weight:700;color:var(--text-primary);text-decoration:none">
            👤 Kelola Profil Saya
        </a>
    </div>

</div>
</div>

{{-- ══ TAB: SISTEM ══ --}}
<div class="settings-tab-content" id="tab-system" style="display:none">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:18px">💻</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Informasi Sistem</div>
                <div style="font-size:12px;color:var(--text-muted)">Versi dan status aplikasi</div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:11px">
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Versi Aplikasi</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">v2.0.0</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Framework</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">Laravel {{ app()->version() }}</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">PHP Version</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ PHP_VERSION }}</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Status</span><span style="background:#f0fdf4;color:#15803d;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700">🟢 Online</span></div>
        </div>
    </div>

    <div class="panel">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
            <div style="width:40px;height:40px;border-radius:10px;background:#fef2f2;display:flex;align-items:center;justify-content:center;font-size:18px">🗄️</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary)">Data & Backup</div>
                <div style="font-size:12px;color:var(--text-muted)">Statistik database</div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:11px;margin-bottom:16px">
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Total Produk</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ \App\Models\Product::count() }}</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Total Transaksi</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ \App\Models\Transaction::count() }}</span></div>
            <div style="display:flex;justify-content:space-between"><span style="font-size:12px;color:var(--text-secondary)">Total Kategori</span><span style="font-size:12px;font-weight:700;color:var(--text-primary)">{{ \App\Models\Category::count() }}</span></div>
        </div>
        <a href="{{ route('laporan.pdf') }}" target="_blank" style="display:block;text-align:center;padding:10px;border:1.5px solid var(--border-input);border-radius:10px;font-size:12px;font-weight:700;color:var(--text-primary);text-decoration:none">
            📄 Export Data Laporan
        </a>
    </div>

</div>
</div>

{{-- Tombol Simpan — sticky bawah --}}
<div style="position:sticky;bottom:20px;margin-top:20px;z-index:10">
    <button type="submit"
        style="width:100%;padding:15px;background:linear-gradient(135deg,#1d4ed8,#1e40af);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:.2s;box-shadow:0 8px 24px rgba(29,78,216,.35)"
        onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
        💾 Simpan Semua Pengaturan
    </button>
</div>

</form>

@endsection

@push('styles')
<style>
.settings-tab-btn.active {
    background:#1d4ed8 !important; color:white !important; border-color:#1d4ed8 !important;
}
.toggle-switch { position:relative; display:inline-block; width:44px; height:24px; cursor:pointer; flex-shrink:0; }
.toggle-switch input { opacity:0; width:0; height:0; }
.toggle-track { position:absolute; inset:0; background:var(--border-input); border-radius:24px; transition:.3s; }
.toggle-thumb { position:absolute; width:18px; height:18px; background:white; border-radius:50%; top:3px; left:3px; transition:.3s; box-shadow:0 1px 4px rgba(0,0,0,.2); }
.toggle-switch input:checked + .toggle-track { background:#1d4ed8; }
.toggle-switch input:checked ~ .toggle-thumb { transform:translateX(20px); }
</style>
@endpush

@push('scripts')
<script>
// Tab switching
function switchTab(key) {
    document.querySelectorAll('.settings-tab-content').forEach(el => el.style.display = 'none');
    document.getElementById('tab-'+key).style.display = 'block';
    document.querySelectorAll('.settings-tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById('tabBtn-'+key).classList.add('active');
}

// Sinkronisasi pilihan tema dengan toggle global (themeToggleBtn dari layout)
function selectThemeCard(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
    if (typeof applyThemeIcon === 'function') applyThemeIcon();
    updateThemeCardUI();
}

function updateThemeCardUI() {
    const current = localStorage.getItem('theme') || 'light';
    document.getElementById('themeCardLight').style.borderColor = current === 'light' ? '#1d4ed8' : 'var(--border-input)';
    document.getElementById('themeCardDark').style.borderColor  = current === 'dark'  ? '#1d4ed8' : 'var(--border-input)';
    document.getElementById('checkLight').style.display = current === 'light' ? 'inline' : 'none';
    document.getElementById('checkDark').style.display  = current === 'dark'  ? 'inline' : 'none';
}

function selectAccent(key, c1, c2) {
    document.getElementById('accentColorInput').value = key;
    document.querySelectorAll('[id^=accentCard-]').forEach(el => el.style.borderColor = 'var(--border-input)');
    document.getElementById('accentCard-'+key).style.borderColor = '#1d4ed8';
    // Update gradient sidebar langsung (preview realtime)
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) sidebar.style.background = `linear-gradient(160deg, ${c1} 0%, ${c2} 100%)`;
}

updateThemeCardUI();
</script>
@endpush
