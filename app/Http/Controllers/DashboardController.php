<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // ── Kartu Statistik ──────────────────────────────
        $totalKategori     = Category::count();
        $totalProduk       = Product::count();
        $totalTransaksi    = Transaction::count();
        $pendapatan        = Transaction::where('status','LUNAS')->sum('total_price');
        $penjualanHariIni  = Transaction::where('status','LUNAS')->whereDate('date',$now->toDateString())->sum('total_price');
        $transaksiHariIni  = Transaction::whereDate('date',$now->toDateString())->count();
        $penjualanBulanIni = Transaction::where('status','LUNAS')->whereYear('date',$now->year)->whereMonth('date',$now->month)->sum('total_price');
        $produkBaru        = Product::whereYear('created_at',$now->year)->whereMonth('created_at',$now->month)->count();
        $stokMenipis       = Product::where('stock','<=',10)->orderBy('stock')->take(5)->get();

        // ── Grafik 7 Hari Terakhir ───────────────────────
        $grafik7Hari = collect(range(6, 0))->map(function ($i) use ($now) {
            $tgl = $now->copy()->subDays($i);
            return [
                'label'      => $tgl->isoFormat('D MMM'),
                'pendapatan' => Transaction::where('status','LUNAS')
                    ->whereDate('date', $tgl->toDateString())
                    ->sum('total_price'),
                'transaksi'  => Transaction::whereDate('date', $tgl->toDateString())->count(),
            ];
        });

        // ── Grafik 12 Bulan Terakhir ─────────────────────
        $grafik12Bulan = collect(range(11, 0))->map(function ($i) use ($now) {
            $bln = $now->copy()->subMonths($i);
            return [
                'label'      => $bln->isoFormat('MMM YY'),
                'pendapatan' => Transaction::where('status','LUNAS')
                    ->whereYear('date',$bln->year)->whereMonth('date',$bln->month)
                    ->sum('total_price'),
            ];
        });

        // ── Grafik Per Jam Hari Ini ──────────────────────
        $grafikPerJam = collect(range(7, 22))->map(function ($jam) use ($now) {
            return [
                'label'     => str_pad($jam,2,'0',STR_PAD_LEFT).':00',
                'transaksi' => Transaction::whereDate('date',$now->toDateString())
                    ->whereRaw("strftime('%H', created_at) = ?", [str_pad($jam,2,'0',STR_PAD_LEFT)])
                    ->count(),
            ];
        });

        // ── Grafik Donut Status Transaksi ────────────────
        $jumlahLunas      = Transaction::where('status','LUNAS')->count();
        $jumlahBelumBayar = Transaction::where('status','BELUM BAYAR')->count();

        // ── Grafik Donut Metode Bayar ────────────────────
        $metodeTunai    = Transaction::where('metode_bayar','tunai')->where('status','LUNAS')->count();
        $metodeQris     = Transaction::where('metode_bayar','qris')->where('status','LUNAS')->count();
        $metodeTransfer = Transaction::where('metode_bayar','transfer')->where('status','LUNAS')->count();

        // ── Top Produk ───────────────────────────────────
        $topProduk = Product::select('products.*')
            ->selectRaw('COALESCE(SUM(transaction_details.qty),0) as total_terjual')
            ->selectRaw('COALESCE(SUM(transaction_details.subtotal),0) as pendapatan_produk')
            ->leftJoin('transaction_details','products.id','=','transaction_details.product_id')
            ->groupBy('products.id','products.category_id','products.name','products.price','products.stock','products.photo','products.created_at','products.updated_at')
            ->orderByDesc('total_terjual')
            ->take(5)->get();

        $produkTerlaris  = $topProduk->first()?->name ?? '-';
        $terjualTerlaris = $topProduk->first()?->total_terjual ?? 0;
        $maxTerjual      = $topProduk->max('total_terjual') ?: 1;
        $topProduk->each(fn($p) => $p->persen = round(($p->total_terjual/$maxTerjual)*100));

        // ── Transaksi Terakhir ───────────────────────────
        $transaksiTerakhir = Transaction::with('details.product')->latest()->take(5)->get();
        $adminName         = Auth::user()?->name ?? 'Admin';

        // ── Perbandingan Bulan Lalu ──────────────────────
        $penjualanBulanLalu = Transaction::where('status','LUNAS')
            ->whereYear('date',$now->copy()->subMonth()->year)
            ->whereMonth('date',$now->copy()->subMonth()->month)
            ->sum('total_price');

        $growthPersen = $penjualanBulanLalu > 0
            ? round((($penjualanBulanIni - $penjualanBulanLalu) / $penjualanBulanLalu) * 100, 1)
            : ($penjualanBulanIni > 0 ? 100 : 0);

        return view('dashboard', compact(
            'totalKategori','totalProduk','totalTransaksi','pendapatan',
            'penjualanHariIni','transaksiHariIni','penjualanBulanIni',
            'produkBaru','stokMenipis','topProduk','produkTerlaris',
            'terjualTerlaris','transaksiTerakhir','adminName',
            'grafik7Hari','grafik12Bulan','grafikPerJam',
            'jumlahLunas','jumlahBelumBayar',
            'metodeTunai','metodeQris','metodeTransfer',
            'growthPersen','penjualanBulanLalu'
        ));
    }
}
