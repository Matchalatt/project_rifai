<?php

namespace App\Http\Controllers;

use App\Services\TechStoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly TechStoreApi $api)
    {
    }

    public function showLogin(): View|RedirectResponse
    {
        if (session('api_token') && session('api_user')) {
            return strtoupper((string) session('api_user.roles')) === 'ADMIN'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('store.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $res = $this->api->post('/login', $credentials);

        if (!$res['ok'] || !is_array($res['data'])) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors($res['errors'] ?: ['email' => $res['message']]);
        }

        $user = $res['data']['user'] ?? null;
        $token = $res['data']['access_token'] ?? null;

        if (!is_array($user) || !is_string($token) || $token === '') {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Respons autentikasi dari server tidak valid.');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'api_token' => $token,
            'api_user' => $user,
        ]);

        $intended = $request->session()->pull('url.intended');
        $isAdmin = strtoupper((string) ($user['roles'] ?? 'USER')) === 'ADMIN';

        if ($intended && ($isAdmin || !str_contains($intended, '/admin'))) {
            return redirect($intended)->with('success', 'Selamat datang kembali, ' . ($user['name'] ?? 'Pengguna') . '!');
        }

        return $isAdmin
            ? redirect()->route('admin.dashboard')->with('success', 'Login Admin berhasil melalui REST API.')
            : redirect()->route('store.index')->with('success', 'Selamat datang kembali, ' . ($user['name'] ?? 'Pelanggan') . '!');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (session('api_token') && session('api_user')) {
            return redirect()->route('store.index');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $res = $this->api->post('/register', $validated);

        if (!$res['ok'] || !is_array($res['data'])) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors($res['errors'] ?: ['email' => $res['message']]);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'api_token' => $res['data']['access_token'] ?? '',
            'api_user' => $res['data']['user'] ?? [],
        ]);

        return redirect()
            ->route('store.index')
            ->with('success', 'Registrasi akun berhasil! Anda sekarang sudah masuk.');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (session('api_token')) {
            $this->api->post('/logout');
        }

        $request->session()->forget(['api_token', 'api_user', 'url.intended']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('store.index')
            ->with('success', 'Anda telah keluar dari sesi TechStore.');
    }

    public function showProfile(): View|RedirectResponse
    {
        $res = $this->api->get('/me');

        if ($res['status'] === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('auth.login')->with('error', 'Sesi login telah berakhir. Silakan login ulang.');
        }

        if ($res['ok'] && is_array($res['data'])) {
            session(['api_user' => $res['data']]);
        }

        $profile = $this->api->mapUser(session('api_user'));

        return view('auth.profile', compact('profile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }
        unset($validated['password_confirmation']);

        $res = $this->api->put('/me', $validated);

        if (!$res['ok']) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors($res['errors'] ?: ['name' => $res['message']]);
        }

        if (is_array($res['data'])) {
            session(['api_user' => $res['data']]);
        }

        return redirect()
            ->route('auth.profile')
            ->with('success', 'Profil & alamat pengiriman berhasil diperbarui melalui API.');
    }
}
