<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $now       = Carbon::now();
        $startDate = $request->get('start', $now->copy()->startOfMonth()->toDateString());
        $endDate   = $request->get('end',   $now->toDateString());
        $status    = $request->get('status', '');
        $metode    = $request->get('metode', '');

        $query = Transaction::with(['details.product', 'user'])
            ->whereBetween('date', [$startDate, $endDate]);

        if ($status) $query->where('status', $status);
        if ($metode) $query->where('metode_bayar', $metode);

        $transactions = $query->latest()->get();

        $totalPendapatan  = $transactions->where('status', 'LUNAS')->sum('total_price');
        $totalTransaksi   = $transactions->count();
        $transaksiLunas   = $transactions->where('status', 'LUNAS')->count();
        $transaksiPending = $transactions->where('status', 'BELUM BAYAR')->count();
        $rataRata         = $transaksiLunas > 0 ? round($totalPendapatan / $transaksiLunas) : 0;

        // Grafik harian
        $grafikHarian = [];
        $start = Carbon::parse($startDate);
        $end   = Carbon::parse($endDate);
        $diff  = $start->diffInDays($end);

        if ($diff <= 31) {
            for ($i = 0; $i <= $diff; $i++) {
                $tgl = $start->copy()->addDays($i);
                $grafikHarian[] = [
                    'label'      => $tgl->isoFormat('D MMM'),
                    'pendapatan' => $transactions->where('status', 'LUNAS')
                        ->filter(fn($t) => Carbon::parse($t->date)->isSameDay($tgl))
                        ->sum('total_price'),
                    'transaksi'  => $transactions
                        ->filter(fn($t) => Carbon::parse($t->date)->isSameDay($tgl))
                        ->count(),
                ];
            }
        } else {
            $cur = $start->copy()->startOfMonth();
            while ($cur->lte($end)) {
                $grafikHarian[] = [
                    'label'      => $cur->isoFormat('MMM YY'),
                    'pendapatan' => $transactions->where('status', 'LUNAS')
                        ->filter(fn($t) => Carbon::parse($t->date)->isSameMonth($cur))
                        ->sum('total_price'),
                    'transaksi'  => $transactions
                        ->filter(fn($t) => Carbon::parse($t->date)->isSameMonth($cur))
                        ->count(),
                ];
                $cur->addMonth();
            }
        }

        // Top produk
        $topProduk = Product::select('products.*')
            ->selectRaw('COALESCE(SUM(transaction_details.qty),0) as total_terjual')
            ->selectRaw('COALESCE(SUM(transaction_details.subtotal),0) as total_pendapatan')
            ->join('transaction_details', 'products.id', '=', 'transaction_details.product_id')
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('transactions.status', 'LUNAS')
            ->whereBetween('transactions.date', [$startDate, $endDate])
            ->groupBy(
                'products.id', 'products.category_id', 'products.name',
                'products.price', 'products.stock', 'products.photo',
                'products.created_at', 'products.updated_at'
            )
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        // Per metode
        $perMetode = [
            'tunai'    => $transactions->where('status', 'LUNAS')->where('metode_bayar', 'tunai')->sum('total_price'),
            'qris'     => $transactions->where('status', 'LUNAS')->where('metode_bayar', 'qris')->sum('total_price'),
            'transfer' => $transactions->where('status', 'LUNAS')->where('metode_bayar', 'transfer')->sum('total_price'),
        ];

        // Semua produk (dipakai untuk statistik total stok di blade)
        $products = Product::all();

        return view('laporan.index', compact(
            'transactions', 'totalPendapatan', 'totalTransaksi',
            'transaksiLunas', 'transaksiPending', 'rataRata',
            'grafikHarian', 'topProduk', 'perMetode',
            'startDate', 'endDate', 'status', 'metode',
            'products'
        ));
    }

    public function pdf(Request $request)
    {
        $now       = Carbon::now();
        $startDate = $request->get('start', $now->copy()->startOfMonth()->toDateString());
        $endDate   = $request->get('end',   $now->toDateString());
        $status    = $request->get('status', '');
        $metode    = $request->get('metode', '');

        $query = Transaction::with(['details.product', 'user'])
            ->whereBetween('date', [$startDate, $endDate]);

        if ($status) $query->where('status', $status);
        if ($metode) $query->where('metode_bayar', $metode);

        $transactions = $query->latest()->get();

        $totalPendapatan  = $transactions->where('status', 'LUNAS')->sum('total_price');
        $totalTransaksi   = $transactions->count();
        $transaksiLunas   = $transactions->where('status', 'LUNAS')->count();
        $transaksiPending = $transactions->where('status', 'BELUM BAYAR')->count();
        $rataRata         = $transaksiLunas > 0 ? round($totalPendapatan / $transaksiLunas) : 0;

        $topProduk = Product::select('products.*')
            ->selectRaw('COALESCE(SUM(transaction_details.qty),0) as total_terjual')
            ->selectRaw('COALESCE(SUM(transaction_details.subtotal),0) as total_pendapatan')
            ->join('transaction_details', 'products.id', '=', 'transaction_details.product_id')
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('transactions.status', 'LUNAS')
            ->whereBetween('transactions.date', [$startDate, $endDate])
            ->groupBy(
                'products.id', 'products.category_id', 'products.name',
                'products.price', 'products.stock', 'products.photo',
                'products.created_at', 'products.updated_at'
            )
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        $perMetode = [
            'tunai'    => $transactions->where('status', 'LUNAS')->where('metode_bayar', 'tunai')->sum('total_price'),
            'qris'     => $transactions->where('status', 'LUNAS')->where('metode_bayar', 'qris')->sum('total_price'),
            'transfer' => $transactions->where('status', 'LUNAS')->where('metode_bayar', 'transfer')->sum('total_price'),
        ];

        return view('laporan.pdf', compact(
            'transactions', 'totalPendapatan', 'totalTransaksi',
            'transaksiLunas', 'transaksiPending', 'rataRata',
            'topProduk', 'perMetode', 'startDate', 'endDate'
        ));
    }
}