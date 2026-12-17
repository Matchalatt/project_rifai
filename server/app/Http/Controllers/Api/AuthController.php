<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $passwordRules = ['required', 'string', 'min:6'];
        if ($request->has('password_confirmation')) {
            $passwordRules[] = 'confirmed';
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => $passwordRules,
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan login.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi registrasi gagal.', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(trim((string) $request->email)),
            'password' => Hash::make((string) $request->password),
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'house_number' => $request->house_number,
            'city' => $request->city,
            'roles' => 'USER',
        ]);

        $token = $user->createToken('techstore-api')->plainTextToken;

        return (new PostResource(true, 'Registrasi berhasil!', [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]))->response()->setStatusCode(201);
    }

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi login gagal.', $validator->errors()))
                ->response()
                ->setStatusCode(422);
        }

        $user = User::whereRaw('LOWER(email) = ?', [strtolower(trim((string) $request->email))])->first();

        if (!$user || !Hash::check((string) $request->password, $user->password)) {
            return (new PostResource(false, 'Email atau password tidak sesuai.', null))
                ->response()
                ->setStatusCode(401);
        }

        $token = $user->createToken('techstore-api')->plainTextToken;

        return (new PostResource(true, 'Login berhasil!', [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]))->response()->setStatusCode(200);
    }

    public function me(Request $request): PostResource
    {
        return new PostResource(true, 'Detail profil pengguna aktif.', $request->user());
    }

    public function updateProfile(Request $request): PostResource|JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone_number' => ['sometimes', 'nullable', 'string', 'max:30'],
            'address' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'house_number' => ['sometimes', 'nullable', 'string', 'max:50'],
            'city' => ['sometimes', 'nullable', 'string', 'max:100'],
            'password' => ['sometimes', 'nullable', 'string', 'min:6'],
        ]);

        if ($validator->fails()) {
            return (new PostResource(false, 'Validasi gagal.', $validator->errors()))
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

        return new PostResource(true, 'Profil berhasil diperbarui.', $user->fresh());
    }

    public function logout(Request $request): PostResource
    {
        $token = $request->user()?->currentAccessToken();

        if ($token && method_exists($token, 'delete')) {
            $token->delete();
        }

        return new PostResource(true, 'Logout berhasil! Token telah dicabut.', null);
    }
}
