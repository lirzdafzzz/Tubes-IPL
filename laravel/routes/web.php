<?php

use App\Http\Controllers\AdminModerasiProdukController;
use App\Http\Controllers\PenjualDashboardController;
use App\Http\Controllers\PenjualProdukController;
use App\Http\Controllers\ProdukKatalogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PaymentMethodController;

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Pembeli: Katalog Produk (cari & filter) + Detail Produk + Review
Route::get('/katalog', [ProdukKatalogController::class, 'index'])->name('katalog.index');
Route::get('/produks', [ProdukKatalogController::class, 'index'])->name('produks.index');
Route::get('/produks/{produk}', [ProdukKatalogController::class, 'show'])->name('katalog.show');
Route::post('/produks/{produk}/reviews', [ProdukKatalogController::class, 'storeReview'])->name('katalog.reviews.store');

// Penjual: Dashboard (ringkasan produk) & Kelola Produk + Stok (milik sendiri)
Route::prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/', fn () => redirect()->route('penjual.dashboard'));
    Route::get('/dashboard', [PenjualDashboardController::class, 'index'])->name('dashboard');
    Route::post('/switch-demo', [PenjualDashboardController::class, 'switchDemoSeller'])->name('switch-demo');

    Route::get('/produks', [PenjualProdukController::class, 'index'])->name('produks.index');
    Route::get('/produks/create', [PenjualProdukController::class, 'create'])->name('produks.create');
    Route::post('/produks', [PenjualProdukController::class, 'store'])->name('produks.store');
    Route::get('/produks/{produk}/edit', [PenjualProdukController::class, 'edit'])->name('produks.edit');
    Route::put('/produks/{produk}', [PenjualProdukController::class, 'update'])->name('produks.update');
    Route::patch('/produks/{produk}/stok', [PenjualProdukController::class, 'updateStok'])->name('produks.update-stok');
    Route::post('/produks/{produk}/ajukan-ulang', [PenjualProdukController::class, 'resubmit'])->name('produks.resubmit');
    Route::delete('/produks/{produk}', [PenjualProdukController::class, 'destroy'])->name('produks.destroy');
    Route::patch('/notifikasis/{notifikasi}/baca', [PenjualProdukController::class, 'markNotifikasiRead'])->name('notifikasis.read');
});

// Admin: Antrean Moderasi Produk (Setujui / Tolak dengan alasan wajib + Notifikasi Penjual)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/moderasi-produk', [AdminModerasiProdukController::class, 'index'])->name('moderasi.index');
    Route::patch('/moderasi-produk/{produk}/approve', [AdminModerasiProdukController::class, 'approve'])->name('moderasi.approve');
    Route::patch('/moderasi-produk/{produk}/reject', [AdminModerasiProdukController::class, 'reject'])->name('moderasi.reject');
});

// Fitur login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Fitur metode pembayaran
Route::get('/pembayaran', [PaymentMethodController::class, 'index'])
    ->name('pembayaran.index');
