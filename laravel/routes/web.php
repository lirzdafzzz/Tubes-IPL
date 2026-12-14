<?php

use App\Http\Controllers\AdminModerasiProdukController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PanelController as AdminPanelController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PenjualDashboardController;
use App\Http\Controllers\PenjualProdukController;
use App\Http\Controllers\ProdukKatalogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Support\DashboardRedirector;
use Illuminate\Support\Facades\Auth;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pembeli: Katalog Produk (cari & filter) + Detail Produk + Review
Route::get('/katalog', [ProdukKatalogController::class, 'index'])->name('katalog.index');
Route::get('/produks', [ProdukKatalogController::class, 'index'])->name('produks.index');
Route::get('/produks/{produk}', [ProdukKatalogController::class, 'show'])->name('katalog.show');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::post('/produks/{produk}/reviews', [ProdukKatalogController::class, 'storeReview'])->name('katalog.reviews.store');

// Penjual: Dashboard (ringkasan produk) & Kelola Produk + Stok (milik sendiri)
Route::prefix('penjual')
    ->name('penjual.')
    ->middleware(['auth', 'role:penjual'])
    ->group(function () {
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

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::patch('/profil', [ProfileController::class, 'update']);

    // Alias untuk konsistensi nama rute berbahasa Inggris.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/pembayaran', [PaymentMethodController::class, 'index'])
    ->name('pembayaran.index');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/pengguna', [AdminPanelController::class, 'pengguna'])->name('pengguna.index');
        Route::patch('/pengguna/{user}/toggle-status', [AdminPanelController::class, 'togglePenggunaStatus'])->name('pengguna.toggle-status');

        Route::get('/verifikasi-penjual', [AdminPanelController::class, 'verifikasiPenjual'])->name('penjual.verifikasi');
        Route::patch('/verifikasi-penjual/{penjual}/setujui', [AdminPanelController::class, 'setujuiPenjual'])->name('penjual.setujui');
        Route::patch('/verifikasi-penjual/{penjual}/tolak', [AdminPanelController::class, 'tolakPenjual'])->name('penjual.tolak');

        Route::get('/moderasi-produk', [AdminPanelController::class, 'moderasiProduk'])->name('produk.moderasi');
        Route::patch('/moderasi-produk/{produk}/setujui', [AdminPanelController::class, 'setujuiProduk'])->name('produk.setujui');
        Route::patch('/moderasi-produk/{produk}/tolak', [AdminPanelController::class, 'tolakProduk'])->name('produk.tolak');

        Route::get('/laporan-transaksi', [AdminPanelController::class, 'laporanTransaksi'])->name('laporan');

        Route::get('/kategori-banner', [AdminPanelController::class, 'kategoriBanner'])->name('kategori.index');
        Route::post('/kategori-banner', [AdminPanelController::class, 'storeKategori'])->name('kategori.store');
        Route::delete('/kategori-banner/{kategori}', [AdminPanelController::class, 'destroyKategori'])->name('kategori.destroy');
    });

Route::middleware('auth')->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah/{id_produk}', [CartController::class, 'tambah'])->name('tambah');
    Route::put('/update/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/hapus/{id}', [CartController::class, 'hapus'])->name('hapus');
});

Route::middleware('auth')->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/proses', [CheckoutController::class, 'proses'])->name('proses');
});
