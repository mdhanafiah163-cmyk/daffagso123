<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\MidtransCallbackController;

/* ---------- Publik ---------- */
Route::get('/', [PublicProductController::class, 'home'])->name('home');
Route::get('/produk', [PublicProductController::class, 'index'])->name('produk');
Route::get('/produk/{product}', [PublicProductController::class, 'show'])->name('produk.detail');

Route::get('/api/waktu', fn () => response()->json([
    'timestamp' => now()->getTimestampMs(),
]));

Route::post('/midtrans/notification', MidtransCallbackController::class)
    ->name('midtrans.notification');

/* ---------- Tamu (belum login) ---------- */
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

/* ---------- Semua user login ---------- */
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/* ---------- ADMIN ---------- */
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

/* ---------- PEMBELI ---------- */
Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/checkout/{product}', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout/{product}', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/ongkir/cari', [ShippingController::class, 'search'])->name('ongkir.search');
    Route::post('/ongkir/hitung', [ShippingController::class, 'cost'])->name('ongkir.cost');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/sync', [OrderController::class, 'sync'])->name('orders.sync');
});