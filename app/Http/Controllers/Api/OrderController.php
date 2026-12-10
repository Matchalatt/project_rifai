<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): PostResource
    {
        $orders = Order::with(['user', 'product'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', strtoupper((string) $request->query('status'))))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->query('user_id')))
            ->latest()
            ->get();

        return new PostResource(true, 'List Data Orders', $orders);
    }

    public function store(Request $request): PostResource|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'total' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'string', Rule::in(Order::STATUSES)],
            'payment_url' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi Gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $product = Product::find($request->product_id);

        if (!$product || $product->stock < $request->quantity) {
            return (new PostResource(false, 'Stok produk tidak mencukupi!', [
                'available_stock' => $product?->stock ?? 0,
            ]))->response()->setStatusCode(422);
        }

        $order = DB::transaction(function () use ($request) {
            $lockedProduct = Product::lockForUpdate()->findOrFail($request->product_id);
            $user = User::findOrFail($request->user_id);

            $total = $request->filled('total')
                ? (int) $request->total
                : ($lockedProduct->price * (int) $request->quantity);

            $order = Order::create([
                'user_id' => $user->id,
                'product_id' => $lockedProduct->id,
                'quantity' => (int) $request->quantity,
                'total' => $total,
                'status' => $request->status ?? 'PENDING',
                'payment_url' => $request->payment_url ?? '',
            ]);

            if (!$request->filled('payment_url')) {
                $order->update([
                    'payment_url' => Order::buildWhatsAppUrl($order, $user, $lockedProduct),
                ]);
            }

            $lockedProduct->decrement('stock', (int) $request->quantity);

            return $order->load(['user', 'product']);
        });

        return (new PostResource(true, 'Data Order Berhasil Ditambahkan!', $order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): PostResource|JsonResponse
    {
        $order = Order::with(['user', 'product'])->find($id);

        if (!$order) {
            return (new PostResource(false, 'Data Order Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        return new PostResource(true, 'Detail Data Order', $order);
    }

    public function update(Request $request, int $id): PostResource|JsonResponse
    {
        $order = Order::find($id);

        if (!$order) {
            return (new PostResource(false, 'Data Order Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'product_id' => ['sometimes', 'required', 'integer', 'exists:products,id'],
            'quantity' => ['sometimes', 'required', 'integer', 'min:1'],
            'total' => ['sometimes', 'required', 'integer', 'min:0'],
            'status' => ['sometimes', 'required', 'string', Rule::in(Order::STATUSES)],
            'payment_url' => ['sometimes', 'nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi Gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $order->update($validator->validated());

        return new PostResource(true, 'Data Order Berhasil Diubah!', $order->fresh(['user', 'product']));
    }

    public function destroy(int $id): PostResource|JsonResponse
    {
        $order = Order::find($id);

        if (!$order) {
            return (new PostResource(false, 'Data Order Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        $order->delete();

        return new PostResource(true, 'Data Order Berhasil Dihapus!', null);
    }
}
