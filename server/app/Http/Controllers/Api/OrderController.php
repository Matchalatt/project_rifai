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
        $authUser = $request->user();
        $isAdmin = $authUser && $authUser->isAdmin();

        $statusFilter = strtoupper(trim((string) $request->query('status', '')));
        $search = trim((string) $request->query('search', $request->query('q', '')));

        $baseQuery = Order::query();

        if (!$isAdmin) {
            $baseQuery->where('user_id', $authUser->id);
        } elseif ($request->filled('user_id')) {
            $baseQuery->where('user_id', (int) $request->query('user_id'));
        }

        $statusCounts = [
            'ALL' => (clone $baseQuery)->count(),
            'PENDING' => (clone $baseQuery)->where('status', 'PENDING')->count(),
            'PAID' => (clone $baseQuery)->where('status', 'PAID')->count(),
            'SHIPPED' => (clone $baseQuery)->where('status', 'SHIPPED')->count(),
            'CANCELLED' => (clone $baseQuery)->where('status', 'CANCELLED')->count(),
        ];

        $orders = $baseQuery
            ->with(['user', 'product'])
            ->when(in_array($statusFilter, Order::STATUSES, true), fn ($q) => $q->where('status', $statusFilter))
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
            ->latest('id')
            ->get();

        return new PostResource(true, 'List Data Orders', $orders, [
            'status_counts' => $statusCounts,
        ]);
    }

    public function store(Request $request): PostResource|JsonResponse
    {
        $authUser = $request->user();
        $isAdmin = $authUser && $authUser->isAdmin();

        $validator = Validator::make($request->all(), [
            'user_id' => [$isAdmin ? 'nullable' : 'prohibited', 'integer', 'exists:users,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'total' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'string', Rule::in(Order::STATUSES)],
            'payment_url' => ['nullable', 'string'],
            'name' => ['sometimes', 'string', 'max:255'],
            'phone_number' => ['sometimes', 'string', 'max:30'],
            'address' => ['sometimes', 'string', 'max:1000'],
            'house_number' => ['sometimes', 'nullable', 'string', 'max:50'],
            'city' => ['sometimes', 'string', 'max:100'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'quantity.required' => 'Jumlah pembelian wajib diisi.',
            'quantity.min' => 'Jumlah pembelian minimal 1 unit.',
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi Gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $product = Product::find($request->product_id);

        if (!$product || $product->stock < (int) $request->quantity) {
            return (new PostResource(false, 'Stok produk tidak mencukupi!', [
                'quantity' => ['Stok tidak mencukupi. Tersisa ' . ($product?->stock ?? 0) . ' unit.'],
                'available_stock' => $product?->stock ?? 0,
            ]))->response()->setStatusCode(422);
        }

        $targetUserId = ($isAdmin && $request->filled('user_id'))
            ? (int) $request->user_id
            : $authUser->id;

        $order = DB::transaction(function () use ($request, $targetUserId, $isAdmin) {
            $lockedProduct = Product::lockForUpdate()->findOrFail($request->product_id);
            $user = User::findOrFail($targetUserId);

            // Sync customer shipping profile if submitted from checkout form
            $profileUpdates = array_filter([
                'name' => $request->input('name'),
                'phone_number' => $request->input('phone_number'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
            ], fn ($val) => $val !== null && $val !== '');

            if ($request->has('house_number')) {
                $profileUpdates['house_number'] = $request->input('house_number');
            }

            if (!empty($profileUpdates)) {
                $user->update($profileUpdates);
                $user->refresh();
            }

            $total = ($isAdmin && $request->filled('total'))
                ? (int) $request->total
                : ($lockedProduct->price * (int) $request->quantity);

            $status = ($isAdmin && $request->filled('status'))
                ? strtoupper((string) $request->status)
                : 'PENDING';

            $order = Order::create([
                'user_id' => $user->id,
                'product_id' => $lockedProduct->id,
                'quantity' => (int) $request->quantity,
                'total' => $total,
                'status' => $status,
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

    public function show(Request $request, int $id): PostResource|JsonResponse
    {
        $order = Order::with(['user', 'product'])->find($id);

        if (!$order) {
            return (new PostResource(false, 'Data Order Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        $authUser = $request->user();
        if (!$authUser->isAdmin() && $order->user_id !== $authUser->id) {
            return (new PostResource(false, 'Akses ditolak. Anda tidak berhak melihat pesanan pengguna lain.', null))
                ->response()
                ->setStatusCode(403);
        }

        return new PostResource(true, 'Detail Data Order', $order);
    }

    public function update(Request $request, int $id): PostResource|JsonResponse
    {
        $order = Order::with('product')->find($id);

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

        $data = $validator->validated();
        $oldStatus = $order->status;
        $newStatus = isset($data['status']) ? strtoupper((string) $data['status']) : $oldStatus;
        if (isset($data['status'])) {
            $data['status'] = $newStatus;
        }

        DB::transaction(function () use ($order, $data, $oldStatus, $newStatus) {
            if ($oldStatus !== 'CANCELLED' && $newStatus === 'CANCELLED' && $order->product) {
                $order->product->increment('stock', $order->quantity);
            } elseif ($oldStatus === 'CANCELLED' && $newStatus !== 'CANCELLED' && $order->product) {
                $deduct = min($order->product->stock, $order->quantity);
                if ($deduct > 0) {
                    $order->product->decrement('stock', $deduct);
                }
            }

            $order->update($data);
        });

        return new PostResource(true, 'Data Order Berhasil Diubah!', $order->fresh(['user', 'product']));
    }

    public function updateStatus(Request $request, int $id): PostResource|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', 'string', Rule::in(Order::STATUSES)],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi status gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        return $this->update($request, $id);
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
