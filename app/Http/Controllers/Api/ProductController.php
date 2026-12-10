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
        $products = Product::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->query('category')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->query('search');
                $q->where('product_name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            })
            ->latest()
            ->get();

        return new PostResource(true, 'List Data Products', $products);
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
            $picturePath = $this->uploadProductImage($request->file('picture'), $request->product_name);
        }

        $product = Product::create([
            'product_name' => $request->product_name,
            'description' => $request->description,
            'specifications' => $request->specifications,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category,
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

        return new PostResource(true, 'Detail Data Product', $product);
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
                $data['product_name'] ?? $product->product_name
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
