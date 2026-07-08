<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationController;

// ── Halaman publik ──────────────────────────────────────────────────────────

Route::get('/', function () {
    return redirect()->route('login');
});

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SettingController;

// ── Semua route di bawah WAJIB login ───────────────────────────────────────

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Kategori
    Route::resource('categories', CategoryController::class);

    // Produk
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');

    // Transaksi
    Route::resource('transactions', TransactionController::class);

    Route::get('/transactions/{transaction}/payment',
        [TransactionController::class, 'payment'])
        ->name('transactions.payment');

    Route::post('/transactions/{transaction}/process-payment',
        [TransactionController::class, 'processPayment'])
        ->name('transactions.processPayment');

    Route::get('/transactions/{transaction}/receipt',
        [TransactionController::class, 'receipt'])
        ->name('transactions.receipt');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');

    // Settings
    Route::get('/settings',  [SettingController::class, 'index']) ->name('settings.index');
    Route::put('/settings',  [SettingController::class, 'update'])->name('settings.update');

    // Live Search & Notifikasi (AJAX)
    Route::get('/search',        [SearchController::class,       'index'])->name('search');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');

    // Profile (dari Breeze)
    Route::get('/profile',    [ProfileController::class, 'edit'])    ->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])  ->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::delete('/profile', [ProfileController::class, 'destroy']) ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
