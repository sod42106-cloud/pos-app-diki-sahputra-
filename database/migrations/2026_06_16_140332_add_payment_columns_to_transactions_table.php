<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {

            $table->bigInteger('paid_amount')
                ->default(0)
                ->after('total_price');

            $table->bigInteger('change_amount')
                ->default(0)
                ->after('paid_amount');

            $table->string('status')
                ->default('BELUM BAYAR')
                ->after('change_amount');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {

            $table->dropColumn([
                'paid_amount',
                'change_amount',
                'status'
            ]);

        });
    }
};