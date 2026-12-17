<?php

namespace App\Http\Controllers;

use App\Services\TechStoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function __construct(private readonly TechStoreApi $api)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));
        $sort = (string) $request->query('sort', 'latest');
        $inStockOnly = $request->boolean('in_stock');

        $allowedSorts = ['latest', 'price_asc', 'price_desc', 'name_asc'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'latest';
        }

        $query = array_filter([
            'search' => $search !== '' ? $search : null,
            'category' => $selectedCategory !== '' ? $selectedCategory : null,
            'sort' => $sort !== 'latest' ? $sort : null,
            'in_stock' => $inStockOnly ? 1 : null,
        ], fn ($v) => $v !== null);

        $res = $this->api->get('/products', $query);

        $apiError = !$res['ok'] ? $res['message'] : null;
        $rawProducts = is_array($res['data']) ? $res['data'] : [];
        $meta = $res['meta'];

        $products = collect($rawProducts)->map(fn (array $item) => $this->api->mapProduct($item));
        $categoryCounts = collect($meta['category_counts'] ?? []);
        $categories = $categoryCounts->keys();
        $totalCatalogCount = (int) ($meta['total_catalog'] ?? $products->count());
        $readyStockCount = (int) ($meta['ready_stock_count'] ?? $products->where('stock', '>', 0)->count());
        $featuredProducts = collect($meta['featured_products'] ?? [])
            ->map(fn (array $item) => $this->api->mapProduct($item));

        $hasActiveFilter = $search !== '' || $selectedCategory !== '' || $inStockOnly || $sort !== 'latest';

        return view('store.index', compact(
            'products',
            'categories',
            'categoryCounts',
            'selectedCategory',
            'search',
            'sort',
            'inStockOnly',
            'totalCatalogCount',
            'readyStockCount',
            'featuredProducts',
            'hasActiveFilter',
            'apiError'
        ));
    }

    public function show(int $id): View
    {
        $res = $this->api->get("/products/{$id}");

        if ($res['status'] === 404 || !$res['ok'] || !is_array($res['data'])) {
            abort($res['status'] === 404 ? 404 : 503, $res['message']);
        }

        $product = $this->api->mapProduct($res['data']);
        $relatedProducts = collect($res['meta']['related_products'] ?? [])
            ->map(fn (array $item) => $this->api->mapProduct($item));

        return view('store.show', compact('product', 'relatedProducts'));
    }

    public function checkout(Request $request, int $id): View|RedirectResponse
    {
        $res = $this->api->get("/products/{$id}");

        if (!$res['ok'] || !is_array($res['data'])) {
            abort($res['status'] === 404 ? 404 : 503, $res['message']);
        }

        $product = $this->api->mapProduct($res['data']);

        if ($product->stock <= 0) {
            return redirect()
                ->route('store.show', $product->id)
                ->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $requestedQty = (int) $request->query('qty', 1);
        $initialQty = max(1, min($product->stock, $requestedQty));
        $buyer = $this->api->mapUser(session('api_user'));

        return view('store.checkout', compact('product', 'initialQty', 'buyer'));
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'city' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone_number.required' => 'Nomor WhatsApp wajib diisi.',
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'city.required' => 'Kota domisili wajib diisi.',
            'quantity.required' => 'Jumlah pembelian wajib diisi.',
            'quantity.min' => 'Jumlah pembelian minimal 1 unit.',
        ]);

        $res = $this->api->post('/orders', $validated);

        if ($res['status'] === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('auth.login')->with('error', 'Sesi login berakhir. Silakan login kembali untuk memesan.');
        }

        if (!$res['ok'] || !is_array($res['data'])) {
            return back()
                ->withInput()
                ->withErrors($res['errors'] ?: ['quantity' => $res['message']]);
        }

        $orderData = $res['data'];

        if (is_array($orderData['user'] ?? null)) {
            session(['api_user' => $orderData['user']]);
        }

        return redirect()->route('store.success', (int) $orderData['id']);
    }

    public function success(int $id): View|RedirectResponse
    {
        $res = $this->api->get("/orders/{$id}");

        if ($res['status'] === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('auth.login')->with('error', 'Silakan login untuk melihat bukti pesanan.');
        }

        if ($res['status'] === 403) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        if (!$res['ok'] || !is_array($res['data'])) {
            abort($res['status'] === 404 ? 404 : 503, $res['message']);
        }

        $order = $this->api->mapOrder($res['data']);

        return view('store.success', compact('order'));
    }

    public function track(Request $request): View|RedirectResponse
    {
        $query = trim((string) $request->query('q', ''));
        $statusFilter = strtoupper(trim((string) $request->query('status', '')));

        if ($query !== '' && preg_match('/^#?(?:ORD-)?0*([1-9]\d*)$/i', $query, $matches)) {
            $orderId = (int) $matches[1];
            $single = $this->api->get("/orders/{$orderId}");
            if ($single['ok'] && is_array($single['data'])) {
                return redirect()->route('store.success', $orderId);
            }
        }

        $res = $this->api->get('/orders', array_filter([
            'q' => $query !== '' ? $query : null,
            'status' => $statusFilter !== '' ? $statusFilter : null,
        ]));

        if ($res['status'] === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('auth.login')->with('error', 'Sesi login berakhir. Silakan login ulang.');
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

        $notFoundMessage = ($query !== '' && $orders->isEmpty())
            ? "Pesanan dengan kata kunci \"{$query}\" tidak ditemukan pada akun Anda."
            : null;

        return view('store.track', compact(
            'query',
            'statusFilter',
            'orders',
            'statusCounts',
            'notFoundMessage'
        ));
    }
}
