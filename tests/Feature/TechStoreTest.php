<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_catalog_detail_and_checkout_whatsapp_flow(): void
    {
        // Empty storefront catalog must not expose admin links
        $this->get('/')
            ->assertOk()
            ->assertDontSee(route('admin.dashboard'), false)
            ->assertDontSee(route('admin.products'), false);

        $product = Product::create([
            'product_name' => 'Keychron K2 Pro Wireless',
            'category' => 'Keyboard',
            'price' => 1499000,
            'stock' => 5,
            'description' => 'Keyboard mekanikal wireless 75%.',
            'specifications' => "Layout: 75%\nBaterai: 4000 mAh",
            'picture_path' => 'images/products/keychron-k2-pro.svg',
        ]);

        // Catalog & filters
        $this->get('/')
            ->assertOk()
            ->assertSee('Keychron K2 Pro Wireless')
            ->assertDontSee(route('admin.dashboard'), false)
            ->assertDontSee(route('admin.products'), false);
        $this->get('/?category=Keyboard&search=Keychron')->assertOk()->assertSee('Keychron K2 Pro Wireless');
        $this->get('/?category=Mouse')->assertOk()->assertDontSee('Keychron K2 Pro Wireless');

        // Product detail
        $this->get("/products/{$product->id}")
            ->assertOk()
            ->assertSee('Keychron K2 Pro Wireless')
            ->assertSee('4000 mAh');

        // Checkout page
        $this->get("/checkout/{$product->id}")->assertOk()->assertSee('Pesan & Konfirmasi via WhatsApp');

        // Submit checkout order
        $response = $this->post('/checkout', [
            'product_id' => $product->id,
            'name' => 'Dimas Pratama',
            'phone_number' => '081234567890',
            'email' => 'dimas@example.com',
            'address' => 'Jl. Soekarno Hatta',
            'house_number' => '12A',
            'city' => 'Semarang',
            'quantity' => 2,
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('store.success', $order->id));

        // Verify stock decremented, total calculated, and WhatsApp URL saved
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertEquals(2998000, $order->total);
        $this->assertEquals('PENDING', $order->status);
        $this->assertStringStartsWith('https://wa.me/', $order->payment_url);
        $this->assertStringContainsString(rawurlencode($order->order_code), $order->payment_url);

        // Order success page
        $this->get("/order-success/{$order->id}")
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Buka WhatsApp Sekarang');
    }

    public function test_admin_dashboard_product_crud_and_order_status_management(): void
    {
        $this->get('/admin')->assertOk()->assertSee('Dashboard Ringkas');
        $this->get('/admin/products')->assertOk();

        // Create product
        $this->post('/admin/products', [
            'product_name' => 'Logitech MX Master 3S',
            'category' => 'Mouse',
            'price' => 1549000,
            'stock' => 10,
            'description' => 'Mouse ergonomis.',
            'specifications' => 'Sensor: 8000 DPI',
        ])->assertRedirect(route('admin.products'));

        $product = Product::where('product_name', 'Logitech MX Master 3S')->firstOrFail();

        // Update product
        $this->put("/admin/products/{$product->id}", [
            'product_name' => 'Logitech MX Master 3S Updated',
            'category' => 'Mouse',
            'price' => 1599000,
            'stock' => 12,
        ])->assertRedirect(route('admin.products'));

        $this->assertEquals('Logitech MX Master 3S Updated', $product->fresh()->product_name);
        $this->assertEquals(12, $product->fresh()->stock);

        // Create order and update status
        $user = User::factory()->create(['roles' => 'USER']);
        $order = Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'total' => 3198000,
            'status' => 'PENDING',
            'payment_url' => 'https://wa.me/6281234567890',
        ]);

        $this->get('/admin/orders')->assertOk()->assertSee($order->order_code);

        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'PAID'])->assertRedirect();
        $this->assertEquals('PAID', $order->fresh()->status);

        // Cancel restores stock
        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'CANCELLED'])->assertRedirect();
        $this->assertEquals('CANCELLED', $order->fresh()->status);
        $this->assertEquals(14, $product->fresh()->stock);

        // Soft delete product
        $this->delete("/admin/products/{$product->id}")->assertRedirect(route('admin.products'));
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_all_15_restful_api_v1_endpoints(): void
    {
        // --- USERS (5 endpoints) ---
        $createUser = $this->postJson('/api/v1/users', [
            'name' => 'Rina Wijaya',
            'email' => 'rina@example.com',
            'password' => 'secret123',
            'address' => 'Jl. Pandanaran',
            'house_number' => '8',
            'phone_number' => '081111222333',
            'city' => 'Semarang',
            'roles' => 'USER',
        ]);
        $createUser->assertCreated()->assertJson(['status' => true]);
        $userId = $createUser->json('data.id');

        $this->getJson('/api/v1/users')->assertOk()->assertJson(['status' => true]);
        $this->getJson("/api/v1/users/{$userId}")->assertOk()->assertJsonPath('data.email', 'rina@example.com');
        $this->putJson("/api/v1/users/{$userId}", ['city' => 'Jakarta'])->assertOk()->assertJsonPath('data.city', 'Jakarta');

        // --- PRODUCTS (5 endpoints) ---
        $createProduct = $this->postJson('/api/v1/products', [
            'product_name' => 'UGREEN 100W GaN',
            'category' => 'Charger',
            'price' => 649000,
            'stock' => 20,
            'description' => 'Fast charger 4 port.',
        ]);
        $createProduct->assertCreated()->assertJson(['status' => true]);
        $productId = $createProduct->json('data.id');

        $this->getJson('/api/v1/products')->assertOk()->assertJson(['status' => true]);
        $this->getJson("/api/v1/products/{$productId}")->assertOk()->assertJsonPath('data.product_name', 'UGREEN 100W GaN');
        $this->putJson("/api/v1/products/{$productId}", ['stock' => 15])->assertOk()->assertJsonPath('data.stock', 15);

        // --- ORDERS (5 endpoints) ---
        $createOrder = $this->postJson('/api/v1/orders', [
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => 2,
        ]);
        $createOrder->assertCreated()
            ->assertJson(['status' => true])
            ->assertJsonPath('data.total', 1298000)
            ->assertJsonPath('data.status', 'PENDING');
        $orderId = $createOrder->json('data.id');

        $this->getJson('/api/v1/orders')->assertOk()->assertJson(['status' => true]);
        $this->getJson("/api/v1/orders/{$orderId}")->assertOk()->assertJsonPath('data.id', $orderId);
        $this->putJson("/api/v1/orders/{$orderId}", ['status' => 'SHIPPED'])->assertOk()->assertJsonPath('data.status', 'SHIPPED');
        $this->deleteJson("/api/v1/orders/{$orderId}")->assertOk()->assertJson(['status' => true]);

        // Delete product & user
        $this->deleteJson("/api/v1/products/{$productId}")->assertOk()->assertJson(['status' => true]);
        $this->deleteJson("/api/v1/users/{$userId}")->assertOk()->assertJson(['status' => true]);

        // 404 format verification
        $this->getJson('/api/v1/products/999999')->assertNotFound()->assertJson(['status' => false]);
    }

    public function test_real_product_seeder_and_extended_ux_filters(): void
    {
        $this->seed(\Database\Seeders\ProductSeeder::class);

        $products = Product::all();
        $this->assertGreaterThanOrEqual(12, $products->count());

        foreach ($products as $product) {
            $this->assertNotEmpty($product->picture_path);
            $this->assertFalse(str_ends_with($product->picture_path, '.svg'), "Product {$product->product_name} should use real photography, not SVG.");
            $this->assertFileExists(public_path($product->picture_path));
        }

        // Storefront sorting, stock filter & checkout qty prefill
        $this->get('/?sort=price_asc&in_stock=1')->assertOk()->assertSee('UGREEN LP451 Foldable Aluminum Laptop Stand');
        $this->get('/?sort=price_desc')->assertOk()->assertSee('Sony WF-1000XM5');
        $this->get('/?sort=name_asc')->assertOk()->assertSee('Anker 555 USB-C Hub');

        $keyboard = Product::where('category', 'Keyboard')->firstOrFail();
        $this->get("/checkout/{$keyboard->id}?qty=3")
            ->assertOk()
            ->assertSee('value="3"', false);

        // Admin filters & order search
        $this->get('/admin/products?category=Keyboard&stock=ready')
            ->assertOk()
            ->assertSee($keyboard->product_name);

        $this->get('/admin/products?stock=low')
            ->assertOk()
            ->assertSee('Sony WF-1000XM5');

        $user = User::factory()->create(['name' => 'Budi Santoso', 'roles' => 'USER']);
        $order = Order::create([
            'user_id' => $user->id,
            'product_id' => $keyboard->id,
            'quantity' => 1,
            'total' => $keyboard->price,
            'status' => 'PENDING',
            'payment_url' => 'https://wa.me/6281234567890',
        ]);

        $this->get('/admin/orders?search=Budi')
            ->assertOk()
            ->assertSee($order->order_code);
    }

    public function test_admin_panel_is_blocked_for_non_local_client_ips(): void
    {
        // External LAN / phone IP must be blocked across all admin routes
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.25'])
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Akses Halaman Diblokir');

        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.25'])
            ->get('/admin/products')
            ->assertForbidden();

        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.25'])
            ->get('/admin/orders')
            ->assertForbidden();

        // Spoofed X-Forwarded-For header must not bypass local-only restriction
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.25'])
            ->withHeaders(['X-Forwarded-For' => '127.0.0.1'])
            ->get('/admin')
            ->assertForbidden();

        // Localhost IPv4 and IPv6 remain allowed for server admin
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Ringkas');

        $this->withServerVariables(['REMOTE_ADDR' => '::1'])
            ->get('/admin')
            ->assertOk();
    }

    public function test_track_order_by_code_email_session_and_live_status_refresh(): void
    {
        $product = Product::create([
            'product_name' => 'Keychron K2 Pro Wireless',
            'category' => 'Keyboard',
            'price' => 1499000,
            'stock' => 10,
            'description' => 'Keyboard mekanikal wireless 75%.',
        ]);

        // Place an order from storefront (populates session recent_order_ids)
        $this->post('/checkout', [
            'product_id' => $product->id,
            'name' => 'Dimas Pratama',
            'phone_number' => '081234567890',
            'email' => 'dimas@example.com',
            'address' => 'Jl. Soekarno Hatta',
            'house_number' => '12A',
            'city' => 'Semarang',
            'quantity' => 1,
        ])->assertRedirect();

        $order = Order::firstOrFail();

        // Another customer's order (must not leak on Dimas's email search)
        $otherUser = User::factory()->create(['email' => 'other@example.com', 'roles' => 'USER']);
        $otherOrder = Order::create([
            'user_id' => $otherUser->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'total' => 1499000,
            'status' => 'PENDING',
            'payment_url' => 'https://wa.me/6281234567890',
        ]);

        // Navbar & tracking page show recent order from current session
        $this->get('/lacak-pesanan')
            ->assertOk()
            ->assertSee('Pesanan Terakhir di Perangkat Ini')
            ->assertSee($order->order_code);

        // Tracking by exact order code redirects directly to /order-success/{id}
        $this->get('/lacak-pesanan?q=' . urlencode($order->order_code))
            ->assertRedirect(route('store.success', $order->id));

        $this->get('/lacak-pesanan?q=ord-' . $order->id)
            ->assertRedirect(route('store.success', $order->id));

        // Tracking by email (case-insensitive) lists only that customer's orders
        $this->get('/lacak-pesanan?q=DIMAS@EXAMPLE.COM')
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertDontSee($otherOrder->order_code);

        // Non-existent order code shows helpful message
        $this->get('/lacak-pesanan?q=#ORD-9999')
            ->assertOk()
            ->assertSee('tidak ditemukan');

        // Admin updates order status; buyer refreshes /order-success/{id} and sees live update
        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'PAID'])->assertRedirect();
        $this->get(route('store.success', $order->id))
            ->assertOk()
            ->assertSee('Pembayaran Telah Dikonfirmasi')
            ->assertSee('PAID · Sudah Dibayar');

        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'SHIPPED'])->assertRedirect();
        $this->get(route('store.success', $order->id))
            ->assertOk()
            ->assertSee('Pesanan Dalam Pengiriman')
            ->assertSee('SHIPPED · Dalam Pengiriman');
    }
}
