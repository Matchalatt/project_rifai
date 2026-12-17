<?php

namespace App\Http\Controllers;

use App\Services\TechStoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public const ORDER_STATUSES = ['PENDING', 'PAID', 'SHIPPED', 'CANCELLED'];

    public function __construct(private readonly TechStoreApi $api)
    {
    }

    public function dashboard(): View|RedirectResponse
    {
        $res = $this->api->get('/dashboard');

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }
        if ($res['status'] === 403) {
            abort(403, $res['message']);
        }

        $data = is_array($res['data']) ? $res['data'] : [];
        $apiError = !$res['ok'] ? $res['message'] : null;

        $totalProducts = (int) ($data['total_products'] ?? 0);
        $outOfStockCount = (int) ($data['out_of_stock_count'] ?? 0);
        $totalOrders = (int) ($data['total_orders'] ?? 0);
        $pendingOrdersCount = (int) ($data['pending_orders_count'] ?? 0);
        $paidOrdersCount = (int) ($data['paid_orders_count'] ?? 0);
        $shippedOrdersCount = (int) ($data['shipped_orders_count'] ?? 0);
        $totalRevenue = (int) ($data['total_revenue'] ?? 0);
        $totalUsers = (int) ($data['total_users'] ?? 0);

        $recentOrders = collect($data['recent_orders'] ?? [])
            ->map(fn (array $item) => $this->api->mapOrder($item));

        $lowStockProducts = collect($data['low_stock_products'] ?? [])
            ->map(fn (array $item) => $this->api->mapProduct($item));

        $orderStatuses = self::ORDER_STATUSES;

        return view('admin.dashboard', compact(
            'totalProducts',
            'outOfStockCount',
            'totalOrders',
            'pendingOrdersCount',
            'paidOrdersCount',
            'shippedOrdersCount',
            'totalRevenue',
            'totalUsers',
            'recentOrders',
            'lowStockProducts',
            'orderStatuses',
            'apiError'
        ));
    }

    public function products(Request $request): View|RedirectResponse
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));
        $stockFilter = trim((string) $request->query('stock', ''));

        $res = $this->api->get('/products', array_filter([
            'search' => $search !== '' ? $search : null,
            'category' => $selectedCategory !== '' ? $selectedCategory : null,
            'stock' => $stockFilter !== '' ? $stockFilter : null,
        ]));

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        $products = collect(is_array($res['data']) ? $res['data'] : [])
            ->map(fn (array $item) => $this->api->mapProduct($item));

        $meta = $res['meta'];
        $totalProductsCount = (int) ($meta['total_catalog'] ?? $products->count());
        $defaultCategories = ['Keyboard', 'Mouse', 'Charger', 'TWS', 'Headset', 'USB Hub', 'Webcam', 'Aksesoris'];
        $existingCategories = is_array($meta['categories'] ?? null) ? $meta['categories'] : [];
        $categories = collect(array_unique(array_merge($defaultCategories, $existingCategories)))->sort()->values();

        return view('admin.products', compact(
            'products',
            'categories',
            'search',
            'selectedCategory',
            'stockFilter',
            'totalProductsCount'
        ));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'specifications' => ['nullable', 'string'],
            'picture' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);

        $payload = [
            'product_name' => $validated['product_name'],
            'category' => $validated['category'] ?? 'Aksesoris',
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? '',
            'specifications' => $validated['specifications'] ?? '',
        ];

        $res = $request->hasFile('picture')
            ? $this->api->postMultipart('/products', $payload, $request->file('picture'))
            : $this->api->post('/products', $payload);

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->withErrors($res['errors'] ?: ['product_name' => $res['message']]);
        }

        return redirect()
            ->route('admin.products')
            ->with('success', 'Produk berhasil ditambahkan melalui REST API.');
    }

    public function updateProduct(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'specifications' => ['nullable', 'string'],
            'picture' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);

        $payload = [
            'product_name' => $validated['product_name'],
            'category' => $validated['category'] ?? 'Aksesoris',
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? '',
            'specifications' => $validated['specifications'] ?? '',
        ];

        $res = $request->hasFile('picture')
            ? $this->api->postMultipart("/products/{$id}", $payload, $request->file('picture'))
            : $this->api->put("/products/{$id}", $payload);

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->withErrors($res['errors'] ?: ['product_name' => $res['message']]);
        }

        return redirect()
            ->route('admin.products')
            ->with('success', "Produk \"{$validated['product_name']}\" berhasil diperbarui melalui REST API.");
    }

    public function destroyProduct(int $id): RedirectResponse
    {
        $res = $this->api->delete("/products/{$id}");

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->with('error', $res['message']);
        }

        return redirect()
            ->route('admin.products')
            ->with('success', 'Produk berhasil dihapus (Soft Delete) melalui REST API.');
    }

    public function orders(Request $request): View|RedirectResponse
    {
        $statusFilter = strtoupper(trim((string) $request->query('status', '')));
        $search = trim((string) $request->query('search', ''));

        $res = $this->api->get('/orders', array_filter([
            'status' => $statusFilter !== '' ? $statusFilter : null,
            'search' => $search !== '' ? $search : null,
        ]));

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        $orders = collect(is_array($res['data']) ? $res['data'] : [])
            ->map(fn (array $item) => $this->api->mapOrder($item));

        $statusCounts = $res['meta']['status_counts'] ?? [
            'ALL' => $orders->count(),
            'PENDING' => 0,
            'PAID' => 0,
            'SHIPPED' => 0,
            'CANCELLED' => 0,
        ];

        $orderStatuses = self::ORDER_STATUSES;

        return view('admin.orders', compact(
            'orders',
            'statusFilter',
            'statusCounts',
            'search',
            'orderStatuses'
        ));
    }

    public function updateOrderStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:PENDING,PAID,SHIPPED,CANCELLED'],
        ]);

        $res = $this->api->patch("/orders/{$id}/status", $validated);

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->with('error', $res['message']);
        }

        $orderCode = '#ORD-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);

        return redirect()
            ->back()
            ->with('success', "Status pesanan {$orderCode} diperbarui menjadi {$validated['status']} melalui REST API.");
    }

    public function destroyOrder(int $id): RedirectResponse
    {
        $res = $this->api->delete("/orders/{$id}");

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->with('error', $res['message']);
        }

        return redirect()
            ->route('admin.orders')
            ->with('success', 'Pesanan berhasil diarsipkan (Soft Delete) melalui REST API.');
    }

    public function users(Request $request): View|RedirectResponse
    {
        $search = trim((string) $request->query('search', ''));
        $roleFilter = strtoupper(trim((string) $request->query('role', '')));

        $res = $this->api->get('/users', array_filter([
            'search' => $search !== '' ? $search : null,
            'role' => $roleFilter !== '' ? $roleFilter : null,
        ]));

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        $users = collect(is_array($res['data']) ? $res['data'] : [])
            ->map(fn (array $item) => $this->api->mapUser($item));

        return view('admin.users', compact('users', 'search', 'roleFilter'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'roles' => ['required', 'in:USER,ADMIN'],
        ]);

        $res = $this->api->post('/users', $validated);

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->withErrors($res['errors'] ?: ['email' => $res['message']]);
        }

        return redirect()
            ->route('admin.users')
            ->with('success', 'Pengguna baru berhasil ditambahkan melalui REST API.');
    }

    public function updateUser(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'roles' => ['required', 'in:USER,ADMIN'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $res = $this->api->put("/users/{$id}", $validated);

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->withErrors($res['errors'] ?: ['email' => $res['message']]);
        }

        return redirect()
            ->route('admin.users')
            ->with('success', "Data pengguna \"{$validated['name']}\" berhasil diperbarui melalui REST API.");
    }

    public function destroyUser(int $id): RedirectResponse
    {
        $res = $this->api->delete("/users/{$id}");

        if ($res['status'] === 401) {
            return $this->handleUnauthorized();
        }

        if (!$res['ok']) {
            return back()->with('error', $res['message']);
        }

        return redirect()
            ->route('admin.users')
            ->with('success', 'Pengguna berhasil dihapus melalui REST API.');
    }

    private function handleUnauthorized(): RedirectResponse
    {
        session()->forget(['api_token', 'api_user']);

        return redirect()
            ->route('auth.login')
            ->with('error', 'Token autentikasi sudah tidak berlaku. Silakan login kembali.');
    }
}
