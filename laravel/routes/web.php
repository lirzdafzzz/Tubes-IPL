<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PaymentMethodController;

// Halaman utama
Route::get('/', function () {
    return view('home', [
        'produkTerbaru' => collect(),
        'produkTerlaris' => collect(),
    ]);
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
