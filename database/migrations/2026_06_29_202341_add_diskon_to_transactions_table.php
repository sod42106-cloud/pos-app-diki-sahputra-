<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('diskon_persen', 5, 2)->default(0)->after('total_price');
            $table->decimal('diskon_nominal', 15, 2)->default(0)->after('diskon_persen');
            $table->decimal('total_sebelum_diskon', 15, 2)->default(0)->after('diskon_nominal');
            $table->string('metode_bayar')->default('tunai')->after('status')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['diskon_persen','diskon_nominal','total_sebelum_diskon','metode_bayar']);
        });
    }
};
