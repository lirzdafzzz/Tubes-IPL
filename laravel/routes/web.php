
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Support\DashboardRedirector;

<<<<<<< HEAD
Route::get('/', function () {
    return view('home');
=======
Route::get('/', function (DashboardRedirector $dashboardRedirector) {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    $dashboard = $dashboardRedirector->for(Auth::user());

    return $dashboard ? redirect()->to($dashboard) : view('dashboard-placeholder');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
>>>>>>> feature/cart-checkout
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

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