<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalProducts = Product::count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $totalOrders = Order::count();
        $pendingOrdersCount = Order::where('status', 'PENDING')->count();
        $paidOrdersCount = Order::where('status', 'PAID')->count();
        $shippedOrdersCount = Order::where('status', 'SHIPPED')->count();
        $totalRevenue = (int) Order::whereIn('status', ['PAID', 'SHIPPED'])->sum('total');

        $recentOrders = Order::with(['user', 'product'])
            ->latest()
            ->take(8)
            ->get();

        $lowStockProducts = Product::where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'outOfStockCount',
            'totalOrders',
            'pendingOrdersCount',
            'paidOrdersCount',
            'shippedOrdersCount',
            'totalRevenue',
            'recentOrders',
            'lowStockProducts'
        ));
    }

    public function products(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));
        $stockFilter = trim((string) $request->query('stock', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('product_name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($selectedCategory !== '', fn ($query) => $query->where('category', $selectedCategory))
            ->when($stockFilter === 'low', fn ($query) => $query->where('stock', '>', 0)->where('stock', '<=', 5))
            ->when($stockFilter === 'out', fn ($query) => $query->where('stock', '<=', 0))
            ->when($stockFilter === 'ready', fn ($query) => $query->where('stock', '>', 0))
            ->latest('id')
            ->get();

        $totalProductsCount = Product::count();
        $defaultCategories = ['Keyboard', 'Mouse', 'Charger', 'TWS', 'Headset', 'USB Hub', 'Webcam', 'Aksesoris'];
        $existingCategories = Product::whereNotNull('category')->distinct()->pluck('category')->toArray();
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
            'picture_path' => ['nullable', 'string', 'max:500'],
        ]);

        $picturePath = $validated['picture_path'] ?? null;

        if ($request->hasFile('picture')) {
            $picturePath = $this->uploadProductImage($request->file('picture'), $validated['product_name']);
        }

        Product::create([
            'product_name' => $validated['product_name'],
            'category' => $validated['category'] ?? 'Aksesoris',
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'specifications' => $validated['specifications'] ?? null,
            'picture_path' => $picturePath,
        ]);

        return redirect()
            ->route('admin.products')
            ->with('success', 'Produk berhasil ditambahkan ke katalog.');
    }

    public function updateProduct(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'specifications' => ['nullable', 'string'],
            'picture' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);

        $data = [
            'product_name' => $validated['product_name'],
            'category' => $validated['category'] ?? $product->category,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'specifications' => $validated['specifications'] ?? null,
        ];

        if ($request->hasFile('picture')) {
            $data['picture_path'] = $this->uploadProductImage($request->file('picture'), $validated['product_name']);
        }

        $product->update($data);

        return redirect()
            ->route('admin.products')
            ->with('success', "Produk \"{$product->product_name}\" berhasil diperbarui.");
    }

    public function destroyProduct(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $name = $product->product_name;
        $product->delete();

        return redirect()
            ->route('admin.products')
            ->with('success', "Produk \"{$name}\" berhasil dihapus (Soft Delete).");
    }

    public function orders(Request $request): View
    {
        $statusFilter = strtoupper(trim((string) $request->query('status', '')));
        $search = trim((string) $request->query('search', ''));

        $orders = Order::with(['user', 'product'])
            ->when(in_array($statusFilter, Order::STATUSES, true), function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->when($search !== '', function ($query) use ($search) {
                $numericId = preg_replace('/[^0-9]/', '', $search);
                $query->where(function ($sub) use ($search, $numericId) {
                    if ($numericId !== '') {
                        $sub->orWhere('id', (int) $numericId);
                    }
                    $sub->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('city', 'like', "%{$search}%");
                    })->orWhereHas('product', function ($p) use ($search) {
                        $p->withTrashed()->where('product_name', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->get();

        $statusCounts = [
            'ALL' => Order::count(),
            'PENDING' => Order::where('status', 'PENDING')->count(),
            'PAID' => Order::where('status', 'PAID')->count(),
            'SHIPPED' => Order::where('status', 'SHIPPED')->count(),
            'CANCELLED' => Order::where('status', 'CANCELLED')->count(),
        ];

        return view('admin.orders', compact('orders', 'statusFilter', 'statusCounts', 'search'));
    }

    public function updateOrderStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Order::STATUSES)],
        ]);

        $order = Order::with('product')->findOrFail($id);
        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use ($order, $oldStatus, $newStatus) {
            if ($oldStatus !== 'CANCELLED' && $newStatus === 'CANCELLED' && $order->product) {
                $order->product->increment('stock', $order->quantity);
            } elseif ($oldStatus === 'CANCELLED' && $newStatus !== 'CANCELLED' && $order->product) {
                $deduct = min($order->product->stock, $order->quantity);
                if ($deduct > 0) {
                    $order->product->decrement('stock', $deduct);
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return redirect()
            ->back()
            ->with('success', "Status pesanan {$order->order_code} diperbarui menjadi {$newStatus}.");
    }

    private function uploadProductImage($file, string $productName): string
    {
        $destination = public_path('images/products');

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = Str::slug($productName) . '-' . time() . '-' . Str::random(4) . '.' . $extension;
        $file->move($destination, $filename);

        return 'images/products/' . $filename;
    }
}
