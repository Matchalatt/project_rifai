<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // 1. Public Endpoints (Auth + Public Product Catalog)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show'])->whereNumber('id');

    // 2. Authenticated Endpoints (Bearer Token via Laravel Sanctum — USER & ADMIN)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/me', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Customer & Admin Order Access (auto-scoped by role inside OrderController)
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id');

        // 3. Admin-Only Endpoints (Role Authorization: ADMIN)
        Route::middleware('role:ADMIN')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index']);

            // Product Management CRUD
            Route::post('/products', [ProductController::class, 'store']);
            Route::put('/products/{id}', [ProductController::class, 'update'])->whereNumber('id');
            Route::patch('/products/{id}', [ProductController::class, 'update'])->whereNumber('id');
            Route::post('/products/{id}', [ProductController::class, 'update'])->whereNumber('id');
            Route::delete('/products/{id}', [ProductController::class, 'destroy'])->whereNumber('id');

            // Order Management (Update Status & Delete)
            Route::put('/orders/{id}', [OrderController::class, 'update'])->whereNumber('id');
            Route::patch('/orders/{id}', [OrderController::class, 'update'])->whereNumber('id');
            Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->whereNumber('id');
            Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->whereNumber('id');

            // User Management CRUD
            Route::apiResource('/users', UserController::class);
        });
    });
});
