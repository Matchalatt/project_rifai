<?php

use Illuminate\Support\Facades\Route;

// Backend Server Health & API Info Endpoint
Route::get('/', function () {
    return response()->json([
        'status' => true,
        'message' => 'TechStore RESTful API Server (Laravel 12 + Sanctum) aktif.',
        'data' => [
            'service' => config('app.name', 'TechStore API Server'),
            'version' => 'v1',
            'timezone' => config('app.timezone'),
            'endpoints' => [
                'auth' => ['/api/v1/register', '/api/v1/login', '/api/v1/me', '/api/v1/logout'],
                'products' => '/api/v1/products',
                'orders' => '/api/v1/orders',
                'users_admin' => '/api/v1/users',
                'dashboard_admin' => '/api/v1/dashboard',
            ],
        ],
    ]);
});
