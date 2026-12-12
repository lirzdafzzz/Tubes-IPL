<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman utama & pencarian katalog (F2)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog/semua', [HomeController::class, 'allProducts'])->name('katalog.semua');
Route::get('/katalog', [HomeController::class, 'index'])->name('katalog.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->whereNumber('id')
    ->name('produk.show');

// Fitur login (F1)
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

// Fitur metode pembayaran (F5)
Route::get('/pembayaran', [PaymentMethodController::class, 'index'])
    ->name('pembayaran.index');

Route::view('/penjual/dashboard', 'penjual.dashboard')
    ->middleware(['auth', 'role:penjual'])
    ->name('penjual.dashboard');

// Fitur Admin (F2: Dashboard & Kelola User)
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
    });