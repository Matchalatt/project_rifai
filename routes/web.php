<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Storefront (Sisi User / Client)
Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/products/{id}', [StoreController::class, 'show'])->name('store.show');
Route::get('/checkout/{id}', [StoreController::class, 'checkout'])->name('store.checkout');
Route::post('/checkout', [StoreController::class, 'storeOrder'])->name('store.order');
Route::get('/order-success/{id}', [StoreController::class, 'success'])->name('store.success');
Route::get('/lacak-pesanan', [StoreController::class, 'track'])->name('store.track');

// Admin Panel (Sisi Server / Admin — hanya dapat diakses dari server lokal)
Route::prefix('admin')->name('admin.')->middleware('admin.local')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('products.destroy');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
});
