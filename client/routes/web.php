<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Media Proxy (mengambil gambar produk dari Backend API Server)
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

// Autentikasi Pengguna (Client <-> Server REST API /api/v1/{login,register,logout,me})
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Storefront Publik (Katalog & Detail Produk via REST API)
Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/products/{id}', [StoreController::class, 'show'])->whereNumber('id')->name('store.show');

// Area Terautentikasi (USER & ADMIN — membutuhkan Bearer Token dari Server API)
Route::middleware('api.auth')->group(function () {
    Route::get('/profil', [AuthController::class, 'showProfile'])->name('auth.profile');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('auth.profile.update');

    Route::get('/checkout/{id}', [StoreController::class, 'checkout'])->whereNumber('id')->name('store.checkout');
    Route::post('/checkout', [StoreController::class, 'storeOrder'])->name('store.order');
    Route::get('/order-success/{id}', [StoreController::class, 'success'])->whereNumber('id')->name('store.success');
    Route::get('/lacak-pesanan', [StoreController::class, 'track'])->name('store.track');
});

// Panel Admin (Khusus Role ADMIN — 100% operasi CRUD via REST API Server)
Route::prefix('admin')->name('admin.')->middleware(['api.auth', 'api.admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Produk via REST API
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->whereNumber('id')->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->whereNumber('id')->name('products.destroy');

    // Manajemen & Delete Pesanan via REST API
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->whereNumber('id')->name('orders.status');
    Route::delete('/orders/{id}', [AdminController::class, 'destroyOrder'])->whereNumber('id')->name('orders.destroy');

    // CRUD Pengguna via REST API
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->whereNumber('id')->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->whereNumber('id')->name('users.destroy');
});
