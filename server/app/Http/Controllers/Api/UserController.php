<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): PostResource
    {
        $search = trim((string) $request->query('search', ''));
        $role = strtoupper(trim((string) $request->query('role', '')));

        $users = User::query()
            ->withCount('orders')
            ->when(in_array($role, ['USER', 'ADMIN'], true), fn ($q) => $q->where('roles', $role))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->get();

        return new PostResource(true, 'List Data Users', $users);
    }

    public function store(Request $request): PostResource|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'address' => ['nullable', 'string'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'roles' => ['nullable', 'string', Rule::in(['USER', 'ADMIN'])],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi Gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(trim((string) $request->email)),
            'password' => Hash::make((string) $request->password),
            'address' => $request->address,
            'house_number' => $request->house_number,
            'phone_number' => $request->phone_number,
            'city' => $request->city,
            'roles' => $request->roles ?? 'USER',
        ]);

        return (new PostResource(true, 'Data User Berhasil Ditambahkan!', $user))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): PostResource|JsonResponse
    {
        $user = User::withCount('orders')->find($id);

        if (!$user) {
            return (new PostResource(false, 'Data User Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        return new PostResource(true, 'Detail Data User', $user);
    }

    public function update(Request $request, int $id): PostResource|JsonResponse
    {
        $user = User::find($id);

        if (!$user) {
            return (new PostResource(false, 'Data User Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['sometimes', 'nullable', 'string', 'min:6'],
            'address' => ['sometimes', 'nullable', 'string'],
            'house_number' => ['sometimes', 'nullable', 'string', 'max:50'],
            'phone_number' => ['sometimes', 'nullable', 'string', 'max:30'],
            'city' => ['sometimes', 'nullable', 'string', 'max:100'],
            'roles' => ['sometimes', 'nullable', 'string', Rule::in(['USER', 'ADMIN'])],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi Gagal!', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $data = $validator->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return new PostResource(true, 'Data User Berhasil Diubah!', $user->fresh());
    }

    public function destroy(Request $request, int $id): PostResource|JsonResponse
    {
        $user = User::find($id);

        if (!$user) {
            return (new PostResource(false, 'Data User Tidak Ditemukan!', null))
                ->response()
                ->setStatusCode(404);
        }

        if ($request->user() && $request->user()->id === $user->id) {
            return (new PostResource(false, 'Tidak dapat menghapus akun sendiri yang sedang aktif.', null))
                ->response()
                ->setStatusCode(422);
        }

        $user->delete();

        return new PostResource(true, 'Data User Berhasil Dihapus!', null);
    }
}
