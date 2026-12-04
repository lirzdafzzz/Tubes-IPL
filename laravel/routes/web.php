<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

Route::get('/', function () {
    return view('welcome');
});

// ROUTE CART
Route::middleware(['auth'])->prefix('cart')->name('cart.')->group(function () {

    Route::get('/', [CartController::class, 'index'])
        ->name('index');

    Route::post('/tambah/{id_produk}', [CartController::class, 'tambah'])
        ->name('tambah');

    Route::put('/update/{id}', [CartController::class, 'update'])
        ->name('update');

    Route::delete('/hapus/{id}', [CartController::class, 'hapus'])
        ->name('hapus');

});

// ROUTE CHECKOUT
Route::middleware(['auth'])->prefix('checkout')->name('checkout.')->group(function () {

    Route::get('/', [CheckoutController::class, 'index'])
        ->name('index');

    Route::post('/proses', [CheckoutController::class, 'proses'])
        ->name('proses');

});