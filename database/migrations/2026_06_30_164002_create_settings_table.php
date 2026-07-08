<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $defaults = [
            // Umum
            'store_name'               => 'Tanah Merah Caffe',
            'store_tagline'            => 'Sistem Point of Sale',
            'store_address'            => '',
            'store_phone'              => '',
            'store_instagram'          => '',
            'currency'                 => 'IDR',
            'timezone'                 => 'Asia/Jakarta',
            'max_discount'             => '100',
            'invoice_format'           => 'INV-YMDHIS',

            // Tampilan
            'accent_color'             => 'blue',
            'font_size'                => 'normal',

            // Struk
            'store_wa'                 => '',
            'receipt_message'          => 'Terima kasih telah mengunjungi kami!',
            'receipt_quote'            => 'Secangkir kopi buat relasi yang menumbuhkan rasa cinta',
            'auto_print'               => '0',
            'show_qr'                  => '1',
            'show_logo_receipt'        => '1',

            // Notifikasi
            'low_stock_threshold'      => '10',
            'critical_stock_threshold' => '5',
            'notif_sound'              => '1',
            'notif_low_stock'          => '1',
            'notif_payment'            => '1',
            'notif_new_transaction'    => '1',

            // Keamanan
            'session_timeout'          => '60',
            'require_password_delete'  => '0',
            'lock_settings_admin'      => '0',
        ];

        foreach ($defaults as $key => $value) {
            \DB::table('settings')->insert([
                'key'        => $key,
                'value'      => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
