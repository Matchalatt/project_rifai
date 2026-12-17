<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin TechStore',
            'email' => 'admin@techstore.test',
            'password' => Hash::make('admin123'),
            'phone_number' => '081234567890',
            'address' => 'Jl. Pemuda No. 100',
            'city' => 'Semarang',
            'roles' => 'ADMIN',
        ]);
    }

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'product_name' => 'Keychron K2 Pro QMK/VIA',
            'category' => 'Keyboard',
            'price' => 1500000,
            'stock' => 10,
            'description' => 'Keyboard mekanikal wireless 75%.',
            'specifications' => "Layout: 75%\nBaterai: 4000 mAh",
            'picture_path' => 'images/products/keychron-k2-pro.jpg',
        ], $overrides));
    }

    public function test_authentication_register_login_profile_and_logout(): void
    {
        // Unauthenticated request returns 401 JSON
        $this->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertJson(['status' => false]);

        // Register new user -> 201 Created + Bearer token
        $register = $this->postJson('/api/v1/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'phone_number' => '081234500000',
            'address' => 'Jl. Pandanaran',
            'house_number' => '15',
            'city' => 'Semarang',
        ]);

        $register->assertCreated()
            ->assertJson([
                'status' => true,
                'data' => [
                    'token_type' => 'Bearer',
                    'user' => [
                        'email' => 'budi@example.com',
                        'roles' => 'USER',
                    ],
                ],
            ]);

        // Duplicate email -> 422 Validation error
        $this->postJson('/api/v1/register', [
            'name' => 'Budi Duplicate',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
        ])->assertUnprocessable()->assertJson(['status' => false]);

        // Wrong password login -> 401 Unauthorized
        $this->postJson('/api/v1/login', [
            'email' => 'budi@example.com',
            'password' => 'salahpassword',
        ])->assertUnauthorized()->assertJson(['status' => false]);

        // Valid login -> 200 OK
        $login = $this->postJson('/api/v1/login', [
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
        ]);
        $login->assertOk()->assertJson(['status' => true]);
        $token = $login->json('data.access_token');

        // Access /me & update profile
        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'budi@example.com');

        $this->withToken($token)
            ->putJson('/api/v1/me', ['city' => 'Yogyakarta'])
            ->assertOk()
            ->assertJsonPath('data.city', 'Yogyakarta');

        // Logout revokes token
        $this->withToken($token)
            ->postJson('/api/v1/logout')
            ->assertOk()
            ->assertJson(['status' => true]);

        // Subsequent request with revoked token fails with 401
        $this->app['auth']->forgetGuards();
        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertUnauthorized();
    }

    public function test_role_authorization_and_customer_order_flow(): void
    {
        $product = $this->createProduct(['stock' => 5]);

        // Public catalog works without token
        $this->getJson('/api/v1/products')
            ->assertOk()
            ->assertJson(['status' => true])
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/v1/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.product_name', $product->product_name);

        $this->getJson('/api/v1/products/999999')
            ->assertNotFound()
            ->assertJson(['status' => false]);

        // Register two regular customers
        $user1Token = $this->postJson('/api/v1/register', [
            'name' => 'Pelanggan Satu',
            'email' => 'user1@example.com',
            'password' => 'password123',
            'phone_number' => '08111111111',
            'address' => 'Jl. Merdeka',
            'city' => 'Semarang',
        ])->json('data.access_token');

        $user2Token = $this->postJson('/api/v1/register', [
            'name' => 'Pelanggan Dua',
            'email' => 'user2@example.com',
            'password' => 'password123',
        ])->json('data.access_token');

        // Regular USER blocked from ADMIN endpoints -> 403 Forbidden
        $this->withToken($user1Token)->getJson('/api/v1/dashboard')->assertForbidden();
        $this->withToken($user1Token)->getJson('/api/v1/users')->assertForbidden();
        $this->withToken($user1Token)->postJson('/api/v1/products', [
            'product_name' => 'Illegal Product',
            'price' => 10000,
            'stock' => 1,
        ])->assertForbidden();

        // Customer creates order -> 201 Created, stock reduced, WA URL built
        $orderRes = $this->withToken($user1Token)->postJson('/api/v1/orders', [
            'product_id' => $product->id,
            'quantity' => 2,
            'phone_number' => '08111111111',
            'address' => 'Jl. Merdeka No. 5',
            'city' => 'Semarang',
        ]);
        $orderRes->assertCreated()
            ->assertJsonPath('data.total', 3000000)
            ->assertJsonPath('data.status', 'PENDING');

        $orderId = $orderRes->json('data.id');
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertStringStartsWith('https://wa.me/', $orderRes->json('data.payment_url'));

        // Customer ordering more than stock -> 422
        $this->withToken($user1Token)->postJson('/api/v1/orders', [
            'product_id' => $product->id,
            'quantity' => 99,
        ])->assertUnprocessable();

        // User 1 can view own order; User 2 receives 403 Forbidden
        $this->withToken($user1Token)->getJson("/api/v1/orders/{$orderId}")->assertOk();
        $this->app['auth']->forgetGuards();
        $this->withToken($user2Token)->getJson("/api/v1/orders/{$orderId}")->assertForbidden();
    }

    public function test_admin_full_crud_on_products_orders_users_and_dashboard(): void
    {
        $admin = $this->createAdmin();
        $adminToken = $this->postJson('/api/v1/login', [
            'email' => $admin->email,
            'password' => 'admin123',
        ])->assertOk()->json('data.access_token');

        // Dashboard KPI
        $this->withToken($adminToken)
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'total_products',
                    'total_orders',
                    'total_revenue',
                    'recent_orders',
                    'low_stock_products',
                ],
            ]);

        // Product CRUD
        $createdProd = $this->withToken($adminToken)->postJson('/api/v1/products', [
            'product_name' => 'Logitech MX Master 3S',
            'category' => 'Mouse',
            'price' => 1549000,
            'stock' => 10,
            'description' => 'Mouse ergonomis.',
        ]);
        $createdProd->assertCreated();
        $prodId = $createdProd->json('data.id');

        $this->withToken($adminToken)
            ->putJson("/api/v1/products/{$prodId}", ['stock' => 12, 'price' => 1599000])
            ->assertOk()
            ->assertJsonPath('data.stock', 12);

        // User CRUD
        $createdUser = $this->withToken($adminToken)->postJson('/api/v1/users', [
            'name' => 'Rina Wijaya',
            'email' => 'rina@example.com',
            'password' => 'secret123',
            'city' => 'Semarang',
            'roles' => 'USER',
        ]);
        $createdUser->assertCreated();
        $userId = $createdUser->json('data.id');

        $this->withToken($adminToken)->getJson('/api/v1/users')->assertOk();
        $this->withToken($adminToken)->getJson("/api/v1/users/{$userId}")->assertOk();
        $this->withToken($adminToken)->putJson("/api/v1/users/{$userId}", ['city' => 'Jakarta'])->assertOk()->assertJsonPath('data.city', 'Jakarta');

        // Self-delete guard -> 422
        $this->withToken($adminToken)->deleteJson("/api/v1/users/{$admin->id}")->assertUnprocessable();

        // Order CRUD + Stock restore on CANCELLED
        $orderRes = $this->withToken($adminToken)->postJson('/api/v1/orders', [
            'user_id' => $userId,
            'product_id' => $prodId,
            'quantity' => 2,
        ]);
        $orderRes->assertCreated();
        $orderId = $orderRes->json('data.id');
        $this->assertEquals(10, Product::find($prodId)->stock);

        $this->withToken($adminToken)
            ->patchJson("/api/v1/orders/{$orderId}/status", ['status' => 'PAID'])
            ->assertOk()
            ->assertJsonPath('data.status', 'PAID');

        $this->withToken($adminToken)
            ->patchJson("/api/v1/orders/{$orderId}/status", ['status' => 'CANCELLED'])
            ->assertOk()
            ->assertJsonPath('data.status', 'CANCELLED');
        $this->assertEquals(12, Product::find($prodId)->stock);

        // Soft Deletes
        $this->withToken($adminToken)->deleteJson("/api/v1/orders/{$orderId}")->assertOk();
        $this->assertSoftDeleted('orders', ['id' => $orderId]);

        $this->withToken($adminToken)->deleteJson("/api/v1/products/{$prodId}")->assertOk();
        $this->assertSoftDeleted('products', ['id' => $prodId]);

        $this->withToken($adminToken)->deleteJson("/api/v1/users/{$userId}")->assertOk();
    }
}
