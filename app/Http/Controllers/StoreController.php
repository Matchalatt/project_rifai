<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StoreController extends Controller
{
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

        $productsQuery = Product::query();

        if ($selectedCategory !== '') {
            $productsQuery->where('category', $selectedCategory);
        }

        if ($inStockOnly) {
            $productsQuery->where('stock', '>', 0);
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $query->where('product_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('specifications', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc'),
            'name_asc' => $productsQuery->orderBy('product_name', 'asc'),
            default => $productsQuery->latest('id'),
        };

        $products = $productsQuery->get();

        $categoryCounts = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->pluck('total', 'category');

        $categories = $categoryCounts->keys();
        $totalCatalogCount = Product::count();
        $readyStockCount = Product::where('stock', '>', 0)->count();

        $featuredProducts = Product::query()
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->get()
            ->unique('category')
            ->take(3)
            ->values();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::query()->latest('id')->take(3)->get();
        }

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
            'hasActiveFilter'
        ));
    }

    public function show(int $id): View
    {
        $product = Product::findOrFail($id);

        $relatedProducts = Product::query()
            ->where('id', '!=', $product->id)
            ->when($product->category, fn ($q) => $q->where('category', $product->category))
            ->latest()
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $additional = Product::query()
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->latest()
                ->take(4 - $relatedProducts->count())
                ->get();

            $relatedProducts = $relatedProducts->concat($additional);
        }

        return view('store.show', compact('product', 'relatedProducts'));
    }

    public function checkout(Request $request, int $id): View|RedirectResponse
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return redirect()
                ->route('store.show', $product->id)
                ->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $requestedQty = (int) $request->query('qty', 1);
        $initialQty = max(1, min($product->stock, $requestedQty));

        return view('store.checkout', compact('product', 'initialQty'));
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'city' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone_number.required' => 'Nomor WhatsApp wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'city.required' => 'Kota domisili wajib diisi.',
            'quantity.required' => 'Jumlah pembelian wajib diisi.',
            'quantity.min' => 'Jumlah pembelian minimal 1 unit.',
        ]);

        $order = DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            if ($product->stock < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi. Tersisa {$product->stock} unit.",
                ]);
            }

            $user = User::where('email', $validated['email'])->first();

            if ($user) {
                $user->update([
                    'name' => $validated['name'],
                    'phone_number' => $validated['phone_number'],
                    'address' => $validated['address'],
                    'house_number' => $validated['house_number'] ?? $user->house_number,
                    'city' => $validated['city'],
                ]);
            } else {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make(Str::random(16)),
                    'phone_number' => $validated['phone_number'],
                    'address' => $validated['address'],
                    'house_number' => $validated['house_number'] ?? null,
                    'city' => $validated['city'],
                    'roles' => 'USER',
                ]);
            }

            $total = $product->price * $validated['quantity'];

            $order = Order::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'total' => $total,
                'status' => 'PENDING',
                'payment_url' => '',
            ]);

            $order->update([
                'payment_url' => Order::buildWhatsAppUrl($order, $user, $product),
            ]);

            $product->decrement('stock', $validated['quantity']);

            return $order;
        });

        $recentOrderIds = array_values(array_unique(array_merge(
            [$order->id],
            array_map('intval', (array) $request->session()->get('recent_order_ids', []))
        )));
        $request->session()->put('recent_order_ids', array_slice($recentOrderIds, 0, 5));

        return redirect()->route('store.success', $order->id);
    }

    public function success(int $id): View
    {
        $order = Order::with(['user', 'product'])->findOrFail($id);

        return view('store.success', compact('order'));
    }

    public function track(Request $request): View|RedirectResponse
    {
        $query = trim((string) $request->query('q', ''));
        $orders = collect();
        $notFoundMessage = null;
        $searchedByEmail = false;

        $recentIds = array_values(array_filter(
            array_map('intval', (array) $request->session()->get('recent_order_ids', [])),
            fn (int $id): bool => $id > 0
        ));

        $recentOrders = empty($recentIds)
            ? collect()
            : Order::with(['user', 'product'])
                ->whereIn('id', $recentIds)
                ->latest('id')
                ->get();

        if ($query !== '') {
            if (preg_match('/^#?(?:ORD-)?0*([1-9]\d*)$/i', $query, $matches)) {
                $orderId = (int) $matches[1];
                $order = Order::find($orderId);

                if ($order) {
                    return redirect()->route('store.success', $order->id);
                }

                $notFoundMessage = "Pesanan dengan kode \"{$query}\" tidak ditemukan. Periksa kembali kode pesanan Anda (contoh: #ORD-0001).";
            } elseif (filter_var($query, FILTER_VALIDATE_EMAIL)) {
                $searchedByEmail = true;
                $orders = Order::with(['user', 'product'])
                    ->whereHas('user', function ($userQuery) use ($query) {
                        $userQuery->whereRaw('LOWER(email) = ?', [strtolower($query)]);
                    })
                    ->latest('id')
                    ->get();

                if ($orders->isEmpty()) {
                    $notFoundMessage = "Belum ada pesanan yang tercatat untuk email \"{$query}\".";
                }
            } else {
                $notFoundMessage = 'Masukkan kode pesanan yang valid (contoh: #ORD-0004) atau alamat email lengkap yang digunakan saat checkout.';
            }
        }

        return view('store.track', compact(
            'query',
            'orders',
            'recentOrders',
            'notFoundMessage',
            'searchedByEmail'
        ));
    }
}
