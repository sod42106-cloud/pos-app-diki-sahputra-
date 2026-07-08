<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $photoName = null;

        if ($request->hasFile('photo')) {
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads'), $photoName);
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'photo'       => $photoName,
        ]);

        // Notif stok berdasar jumlah yang diinput
        $notifMsg = $this->cekNotifStok($product);

        return redirect()->route('products.index')
            ->with('success', "✅ Produk <strong>{$product->name}</strong> berhasil ditambahkan dengan stok {$product->stock}.")
            ->with('notif_stok', $notifMsg);
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $stokLama = $product->stock;
        $stokBaru = (int) $request->stock;
        $selisih  = $stokBaru - $stokLama;

        $photoName = $product->photo;

        if ($request->hasFile('photo')) {
            if ($product->photo && file_exists(public_path('uploads/' . $product->photo))) {
                unlink(public_path('uploads/' . $product->photo));
            }
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads'), $photoName);
        }

        $product->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $stokBaru,
            'photo'       => $photoName,
        ]);

        // Notif stok berubah
        $notifStok = null;

        if ($selisih > 0) {
            // Stok DITAMBAH → notif restock
            $notifStok = [
                'type'  => 'restock',
                'icon'  => '📦',
                'judul' => 'Stok Berhasil Ditambah!',
                'pesan' => "Produk <strong>{$product->name}</strong> — stok bertambah <strong>+{$selisih} unit</strong> (dari {$stokLama} → <strong>{$stokBaru} unit</strong>).",
                'sub'   => $stokBaru <= 10 ? "⚠️ Meski sudah ditambah, stok masih rendah ({$stokBaru} unit)." : "✅ Stok sekarang aman.",
            ];
        } elseif ($selisih < 0) {
            // Stok DIKURANGI → cek kondisi
            $notifStok = $this->cekNotifStok($product);
            // Override pesan agar menyertakan info pengurangan
            if ($notifStok) {
                $notifStok['pesan'] = "Produk <strong>{$product->name}</strong> — stok berkurang <strong>{$selisih} unit</strong> (dari {$stokLama} → <strong>{$stokBaru} unit</strong>). " . strip_tags($notifStok['pesan']);
            }
        } else {
            // Stok tidak berubah — cek kondisi saat ini
            $notifStok = $this->cekNotifStok($product);
        }

        $successMsg = $selisih > 0
            ? "✅ Produk <strong>{$product->name}</strong> diperbarui. Stok bertambah +{$selisih} (dari {$stokLama} → {$stokBaru})."
            : ($selisih < 0
                ? "✅ Produk <strong>{$product->name}</strong> diperbarui. Stok berkurang {$selisih} (dari {$stokLama} → {$stokBaru})."
                : "✅ Produk <strong>{$product->name}</strong> berhasil diperbarui.");

        return redirect()->route('products.index')
            ->with('success', $successMsg)
            ->with('notif_stok', $notifStok);
    }

    public function destroy(Product $product)
    {
        $nama = $product->name;

        if ($product->photo && file_exists(public_path('uploads/' . $product->photo))) {
            unlink(public_path('uploads/' . $product->photo));
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "🗑️ Produk <strong>{$nama}</strong> berhasil dihapus.");
    }

    /**
     * Restock cepat via AJAX dari halaman index
     */
    public function restock(\Illuminate\Http\Request $request, Product $product)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);

        $stokLama = $product->stock;
        $product->increment('stock', $request->jumlah);
        $product->refresh();

        $notifStok = $this->cekNotifStok($product);

        return response()->json([
            'success'    => true,
            'stok_baru'  => $product->stock,
            'pesan'      => "Stok {$product->name} berhasil ditambah +{$request->jumlah} (dari {$stokLama} → {$product->stock})",
            'notif_stok' => $notifStok,
        ]);
    }

    /**
     * Cek kondisi stok dan kembalikan pesan notifikasi jika perlu
     */
    private function cekNotifStok(Product $product): ?array
    {
        if ($product->stock === 0) {
            return [
                'type'  => 'danger',
                'icon'  => '🚨',
                'judul' => 'Stok Habis!',
                'pesan' => "Produk <strong>{$product->name}</strong> stoknya habis (0). Segera lakukan restock!",
            ];
        }

        if ($product->stock <= 5) {
            return [
                'type'  => 'danger',
                'icon'  => '⚠️',
                'judul' => 'Stok Sangat Menipis!',
                'pesan' => "Produk <strong>{$product->name}</strong> hanya tersisa <strong>{$product->stock} unit</strong>. Segera restock!",
            ];
        }

        if ($product->stock <= 10) {
            return [
                'type'  => 'warning',
                'icon'  => '📉',
                'judul' => 'Stok Menipis',
                'pesan' => "Produk <strong>{$product->name}</strong> tersisa <strong>{$product->stock} unit</strong>. Pertimbangkan untuk restock.",
            ];
        }

        if ($product->stock >= 50) {
            return [
                'type'  => 'success',
                'icon'  => '📦',
                'judul' => 'Stok Aman',
                'pesan' => "Produk <strong>{$product->name}</strong> stok aman: <strong>{$product->stock} unit</strong>.",
            ];
        }

        return null;
    }
}
