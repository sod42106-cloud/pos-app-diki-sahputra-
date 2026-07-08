<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'store_name'               => 'required|string|max:100',
            'low_stock_threshold'      => 'required|integer|min:1|max:100',
            'critical_stock_threshold' => 'required|integer|min:0|max:50',
            'max_discount'             => 'required|integer|min:0|max:100',
        ]);

        // Field teks/select biasa
        $fields = [
            'store_name', 'store_tagline', 'store_address', 'store_phone',
            'store_instagram', 'store_wa', 'receipt_message', 'receipt_quote',
            'low_stock_threshold', 'critical_stock_threshold',
            'currency', 'timezone', 'max_discount', 'invoice_format',
            'accent_color', 'font_size', 'session_timeout',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field));
            }
        }

        // Toggle switch (checkbox) — kirim 0 jika tidak dicentang
        $toggles = [
            'notif_sound', 'notif_low_stock', 'notif_payment', 'notif_new_transaction',
            'auto_print', 'show_qr', 'show_logo_receipt',
            'require_password_delete', 'lock_settings_admin',
        ];
        foreach ($toggles as $toggle) {
            Setting::set($toggle, $request->has($toggle) ? '1' : '0');
        }

        return redirect()->route('settings.index')
            ->with('success', '✅ Pengaturan berhasil disimpan!');
    }
}
