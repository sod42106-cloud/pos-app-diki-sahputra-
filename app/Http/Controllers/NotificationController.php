<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Ambil semua notifikasi aktif
     * GET /notifications
     * Response: JSON
     */
    public function index()
    {
        $notifs = collect();

        // ── Stok Menipis (≤ 10) ──
        $stokMenipis = Product::where('stock', '<=', 10)
            ->orderBy('stock')
            ->get();

        foreach ($stokMenipis as $p) {
            $notifs->push([
                'type'  => 'stok',
                'icon'  => '⚠️',
                'warna' => 'orange',
                'judul' => 'Stok Menipis',
                'pesan' => "{$p->name} — sisa {$p->stock} pcs",
                'url'   => route('products.index'),
            ]);
        }

        // ── Transaksi Belum Bayar ──
        $belumBayar = Transaction::where('status', 'BELUM BAYAR')
            ->latest()
            ->take(5)
            ->get();

        foreach ($belumBayar as $t) {
            $notifs->push([
                'type'  => 'transaksi',
                'icon'  => '💳',
                'warna' => 'red',
                'judul' => 'Belum Bayar',
                'pesan' => "{$t->invoice_number} — Rp " . number_format($t->total_price, 0, ',', '.'),
                'url'   => route('transactions.show', $t->id),
            ]);
        }

        return response()->json([
            'total'   => $notifs->count(),
            'notifs'  => $notifs->values(),
        ]);
    }
}
