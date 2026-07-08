<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['details', 'user'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products   = Product::with('category')->get();
        $categories = Category::withCount('products')->get();
        return view('transactions.create', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        if (!$request->has('product_id')) {
            return back()->with('error', 'Pilih minimal 1 produk!');
        }

        // ── Hitung subtotal sebelum diskon ──────────────
        $subtotalBruto = 0;
        foreach ($request->product_id as $productId) {
            $product = Product::findOrFail($productId);
            $qty     = max(1, (int)($request->qty[$productId] ?? 1));

            if ($qty > $product->stock) {
                return back()->with('error', "Stok {$product->name} tidak mencukupi! Tersedia: {$product->stock}");
            }

            $subtotalBruto += $product->price * $qty;
        }

        // ── Hitung diskon ───────────────────────────────
        $diskonPersen  = (float)($request->diskon_persen  ?? 0);
        $diskonNominal = (float)($request->diskon_nominal ?? 0);

        // Validasi — tidak boleh melebihi total
        $diskonNominal = min($diskonNominal, $subtotalBruto);
        $diskonPersen  = min($diskonPersen, 100);

        // Kalau keduanya dikirim, pakai nominal (sudah dihitung di frontend)
        if ($diskonNominal <= 0 && $diskonPersen > 0) {
            $diskonNominal = round($subtotalBruto * $diskonPersen / 100);
        }

        $grandTotal = $subtotalBruto - $diskonNominal;
        $grandTotal = max(0, $grandTotal);

        // ── Status & metode ─────────────────────────────
        $statusBayar = $request->status_bayar === 'LUNAS' ? 'LUNAS' : 'BELUM BAYAR';
        $metodeBayar = $request->metode_bayar ?? 'tunai';
        $paidAmount  = $statusBayar === 'LUNAS' ? ($request->paid_amount ?? $grandTotal) : 0;
        $changeAmount= max(0, $paidAmount - $grandTotal);

        // ── Buat transaksi ──────────────────────────────
        $transaction = Transaction::create([
            'user_id'              => Auth::id(),
            'invoice_number'       => 'INV-' . date('YmdHis'),
            'total_sebelum_diskon' => $subtotalBruto,
            'diskon_persen'        => $diskonPersen,
            'diskon_nominal'       => $diskonNominal,
            'total_price'          => $grandTotal,
            'paid_amount'          => $paidAmount,
            'change_amount'        => $changeAmount,
            'status'               => $statusBayar,
            'metode_bayar'         => $metodeBayar,
            'date'                 => now()->toDateString(),
        ]);

        // ── Simpan detail & kurangi stok ────────────────
        foreach ($request->product_id as $productId) {
            $product = Product::findOrFail($productId);
            $qty     = max(1, (int)($request->qty[$productId] ?? 1));

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $product->id,
                'qty'            => $qty,
                'subtotal'       => $product->price * $qty,
            ]);

            $product->decrement('stock', $qty);
        }

        // ── Redirect ────────────────────────────────────
        if ($statusBayar === 'LUNAS') {
            return redirect()->route('transactions.receipt', $transaction->id)
                ->with('success', 'Transaksi berhasil!');
        }

        return redirect()->route('transactions.payment', $transaction->id);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product.category', 'user');
        return view('transactions.show', compact('transaction'));
    }

    public function payment(Transaction $transaction)
    {
        $transaction->load('details.product');
        return view('transactions.payment', compact('transaction'));
    }

    public function processPayment(Request $request, Transaction $transaction)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
        ]);

        if ($request->paid_amount < $transaction->total_price) {
            return back()->with('error', 'Uang pembayaran kurang!');
        }

        $transaction->update([
            'paid_amount'   => $request->paid_amount,
            'change_amount' => $request->paid_amount - $transaction->total_price,
            'metode_bayar'  => $request->metode_bayar ?? $transaction->metode_bayar ?? 'tunai',
            'status'        => 'LUNAS',
        ]);

        return redirect()->route('transactions.receipt', $transaction->id)
            ->with('success', 'Pembayaran berhasil!');
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load('details.product.category', 'user');
        return view('transactions.receipt', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
        // Kembalikan stok
        foreach ($transaction->details as $detail) {
            if ($detail->product) {
                $detail->product->increment('stock', $detail->qty);
            }
        }

        $transaction->details()->delete();
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
