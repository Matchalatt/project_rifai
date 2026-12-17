<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ClientFlowTest extends TestCase
{
    public function test_client_catalog_and_login_flow_via_http_api(): void
    {
        Http::fake([
            '*/api/v1/products*' => Http::response([
                'status' => true,
                'message' => 'List Data Products',
                'data' => [
                    [
                        'id' => 1,
                        'product_name' => 'Keychron K2 Pro QMK/VIA',
                        'category' => 'Keyboard',
                        'price' => 1899000,
                        'stock' => 14,
                        'description' => 'Keyboard mekanikal 75%.',
                        'specifications' => "Layout: 75%\nBaterai: 4000 mAh",
                        'picture_path' => 'images/products/keychron-k2-pro.jpg',
                    ],
                ],
                'meta' => [
                    'categories' => ['Keyboard'],
                    'category_counts' => ['Keyboard' => 1],
                    'total_catalog' => 1,
                    'ready_stock_count' => 1,
                    'featured_products' => [],
                ],
            ], 200),
            '*/api/v1/login' => Http::response([
                'status' => true,
                'message' => 'Login berhasil!',
                'data' => [
                    'access_token' => 'fake-sanctum-token-123',
                    'token_type' => 'Bearer',
                    'user' => [
                        'id' => 2,
                        'name' => 'Dimas Pratama',
                        'email' => 'dimas.pratama@example.com',
                        'roles' => 'USER',
                    ],
                ],
            ], 200),
        ]);

        // Public catalog renders product fetched from Server API
        $this->get('/')
            ->assertOk()
            ->assertSee('Keychron K2 Pro QMK/VIA');

        // Guest accessing checkout or admin is redirected to login
        $this->get('/checkout/1')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');

        // Login as regular USER via Server API
        $this->post('/login', [
            'email' => 'dimas.pratama@example.com',
            'password' => 'password123',
        ])->assertRedirect('/');

        $this->assertEquals('fake-sanctum-token-123', session('api_token'));

        // Regular USER attempting to open /admin receives 403 Forbidden
        $this->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_dashboard_products_orders_and_users_via_http_api(): void
    {
        Http::fake([
            '*/api/v1/dashboard' => Http::response([
                'status' => true,
                'message' => 'Ringkasan Data Dashboard Admin',
                'data' => [
                    'total_products' => 12,
                    'out_of_stock_count' => 0,
                    'total_orders' => 5,
                    'pending_orders_count' => 1,
                    'paid_orders_count' => 4,
                    'shipped_orders_count' => 0,
                    'total_revenue' => 6000000,
                    'total_users' => 3,
                    'recent_orders' => [],
                    'low_stock_products' => [],
                ],
            ], 200),
            '*/api/v1/users*' => Http::response([
                'status' => true,
                'message' => 'List Data Users',
                'data' => [
                    [
                        'id' => 1,
                        'name' => 'Admin TechStore',
                        'email' => 'admin@techstore.test',
                        'roles' => 'ADMIN',
                        'orders_count' => 0,
                    ],
                ],
            ], 200),
        ]);

        $adminSession = [
            'api_token' => 'admin-token-xyz',
            'api_user' => [
                'id' => 1,
                'name' => 'Admin TechStore',
                'email' => 'admin@techstore.test',
                'roles' => 'ADMIN',
            ],
        ];

        $this->withSession($adminSession)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Ringkas')
            ->assertSee('Rp 6.000.000');

        $this->withSession($adminSession)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Admin TechStore');
    }
}
