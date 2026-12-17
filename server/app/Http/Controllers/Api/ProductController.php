<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): PostResource
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));
        $sort = (string) $request->query('sort', 'latest');
        $inStockOnly = $request->boolean('in_stock');
        $stockFilter = trim((string) $request->query('stock', ''));

        $productsQuery = Product::query();

        if ($selectedCategory !== '') {
            $productsQuery->where('category', $selectedCategory);
        }

        if ($inStockOnly || $stockFilter === 'ready') {
            $productsQuery->where('stock', '>', 0);
        } elseif ($stockFilter === 'low') {
            $productsQuery->where('stock', '>', 0)->where('stock', '<=', 5);
        } elseif ($stockFilter === 'out') {
            $productsQuery->where('stock', '<=', 0);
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
            ->pluck('total', 'category')
            ->toArray();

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

        $meta = [
            'categories' => array_keys($categoryCounts),
            'category_counts' => $categoryCounts,
            'total_catalog' => Product::count(),
            'ready_stock_count' => Product::where('stock', '>', 0)->count(),
            'featured_products' => $featuredProducts,
        ];

        return new PostResource(true, 'List Data Products', $products, $meta);
    }

    public function store(Request $request): PostResource|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'specifications' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['nullable', 'string', 'max:100'],
            'picture_path' => ['nullable', 'string'],
            'picture' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi Gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $picturePath = $request->picture_path;

        if ($request->hasFile('picture')) {
            $picturePath = $this->uploadProductImage($request->file('picture'), (string) $request->product_name);
        }

        $product = Product::create([
            'product_name' => $request->product_name,
            'description' => $request->description,
            'specifications' => $request->specifications,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category ?: 'Aksesoris',
            'picture_path' => $picturePath,
        ]);

        return (new PostResource(true, 'Data Product Berhasil Ditambahkan!', $product))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): PostResource|JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return (new PostResource(false, 'Data Product Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        $relatedProducts = Product::query()
            ->where('id', '!=', $product->id)
            ->when($product->category, fn ($q) => $q->where('category', $product->category))
            ->latest('id')
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $additional = Product::query()
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->latest('id')
                ->take(4 - $relatedProducts->count())
                ->get();

            $relatedProducts = $relatedProducts->concat($additional);
        }

        return new PostResource(true, 'Detail Data Product', $product, [
            'related_products' => $relatedProducts,
        ]);
    }

    public function update(Request $request, int $id): PostResource|JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return (new PostResource(false, 'Data Product Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        $validator = Validator::make($request->all(), [
            'product_name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'specifications' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'required', 'integer', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'category' => ['sometimes', 'nullable', 'string', 'max:100'],
            'picture_path' => ['sometimes', 'nullable', 'string'],
            'picture' => ['sometimes', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi Gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $data = $validator->validated();
        unset($data['picture']);

        if ($request->hasFile('picture')) {
            $data['picture_path'] = $this->uploadProductImage(
                $request->file('picture'),
                (string) ($data['product_name'] ?? $product->product_name)
            );
        }

        $product->update($data);

        return new PostResource(true, 'Data Product Berhasil Diubah!', $product->fresh());
    }

    public function destroy(int $id): PostResource|JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return (new PostResource(false, 'Data Product Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        $product->delete();

        return new PostResource(true, 'Data Product Berhasil Dihapus!', null);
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
