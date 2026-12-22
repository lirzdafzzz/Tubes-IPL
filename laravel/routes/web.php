<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PanelController as AdminPanelController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ReviewController;
use App\Support\DashboardRedirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function (DashboardRedirector $dashboardRedirector) {
    if (! Auth::check()) {
        return app(HomeController::class)->index(request());
    }

    $dashboard = $dashboardRedirector->for(Auth::user());

    return $dashboard ? redirect()->to($dashboard) : view('dashboard-placeholder');
})->name('home');

Route::get('/katalog/semua', [HomeController::class, 'allProducts'])->name('katalog.semua');
Route::get('/katalog', [HomeController::class, 'index'])->name('katalog.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->whereNumber('id')
    ->name('produk.show');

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

// ===== F6: REVIEW DAN LAPORAN =====
Route::get('/produk/{id}/ulasan', [ReviewController::class, 'index'])
    ->whereNumber('id')
    ->name('produk.ulasan');

Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::post('/produk/{id}/ulasan', [ReviewController::class, 'store'])
        ->whereNumber('id')
        ->name('produk.ulasan.store');
    Route::put('/produk/{id}/ulasan/{review}', [ReviewController::class, 'update'])
        ->whereNumber('id')
        ->whereNumber('review')
        ->name('produk.ulasan.update');
    Route::delete('/produk/{id}/ulasan/{review}', [ReviewController::class, 'destroy'])
        ->whereNumber('id')
        ->whereNumber('review')
        ->name('produk.ulasan.destroy');
});

Route::get('/pembayaran', [PaymentMethodController::class, 'index'])
    ->name('pembayaran.index');

Route::view('/penjual/dashboard', 'penjual.dashboard')
    ->middleware(['auth', 'role:penjual'])
    ->name('penjual.dashboard');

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
