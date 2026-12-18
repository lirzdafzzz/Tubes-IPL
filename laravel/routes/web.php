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

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

});

// ROUTE CHECKOUT
Route::middleware(['auth'])->prefix('checkout')->name('checkout.')->group(function () {

    Route::get('/', [CheckoutController::class, 'index'])
        ->name('index');

    Route::post('/proses', [CheckoutController::class, 'proses'])
        ->name('proses');

});

// ROUTE PREVIEW CART
Route::get('/preview/cart', function () {
    $produk = (object) [
        'nama_produk' => 'Kaos Polos Premium',
        'kategori' => 'Fashion',
        'gambar' => null,
        'harga' => 75000,
        'stok' => 10,
    ];

    $item = (object) [
        'id' => 1,
        'jumlah' => 2,
        'subtotal' => 150000,
        'produk' => $produk,
    ];

    $keranjang = (object) [
        'itemKeranjangs' => collect([$item]),
    ];

    $total = 150000;

    return view('preview.cart', compact('keranjang', 'total'));
})->name('preview.cart');


// ROUTE PREVIEW CHECKOUT
Route::get('/preview/checkout', function () {
    $produk = (object) [
        'nama_produk' => 'Kaos Polos Premium',
        'harga' => 75000,
    ];

    $item = (object) [
        'jumlah' => 2,
        'subtotal' => 150000,
        'produk' => $produk,
    ];

    $keranjang = (object) [
        'itemKeranjangs' => collect([$item]),
    ];

    $total = 150000;
    $alamat = 'Jl. Contoh No. 123, Cimahi';

    return view('preview.checkout', compact('keranjang', 'total', 'alamat'));
})->name('preview.checkout');