<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Live search — dipanggil via fetch() dari dashboard
     * GET /search?q=kopi
     * Response: JSON
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        // ── Produk ──
        $products = Product::with('category')
            ->where('name', 'like', "%{$q}%")
            ->take(4)
            ->get()
            ->map(fn($p) => [
                'type'     => 'product',
                'icon'     => '📦',
                'label'    => $p->name,
                'sub'      => $p->category->name ?? '-',
                'value'    => 'Rp ' . number_format($p->price, 0, ',', '.'),
                'url'      => route('products.index'),
            ]);

        // ── Transaksi ──
        $transactions = Transaction::where('invoice_number', 'like', "%{$q}%")
            ->take(4)
            ->get()
            ->map(fn($t) => [
                'type'     => 'transaction',
                'icon'     => '🧾',
                'label'    => $t->invoice_number,
                'sub'      => $t->date,
                'value'    => 'Rp ' . number_format($t->total_price, 0, ',', '.'),
                'url'      => route('transactions.show', $t->id),
            ]);

        // ── Kategori ──
        $categories = Category::where('name', 'like', "%{$q}%")
            ->take(3)
            ->get()
            ->map(fn($c) => [
                'type'     => 'category',
                'icon'     => '📂',
                'label'    => $c->name,
                'sub'      => 'Kategori',
                'value'    => '',
                'url'      => route('categories.index'),
            ]);

        $results = collect()
            ->merge($products)
            ->merge($transactions)
            ->merge($categories)
            ->values();

        return response()->json(['results' => $results]);
    }
}
