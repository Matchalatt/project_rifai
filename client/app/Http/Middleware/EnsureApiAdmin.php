<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('api_user');

        if (!session('api_token') || !is_array($user)) {
            session(['url.intended' => $request->fullUrl()]);

            return redirect()
                ->route('auth.login')
                ->with('error', 'Silakan login menggunakan akun Admin untuk membuka Panel Admin.');
        }

        if (strtoupper((string) ($user['roles'] ?? 'USER')) !== 'ADMIN') {
            abort(403, 'Halaman Panel Admin hanya dapat diakses oleh pengguna dengan role ADMIN.');
        }

        return $next($request);
    }
}
