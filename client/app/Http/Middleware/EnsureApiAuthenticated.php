<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('api_token') || !session('api_user')) {
            if ($request->isMethod('GET')) {
                session(['url.intended' => $request->fullUrl()]);
            }

            return redirect()
                ->route('auth.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }

        return $next($request);
    }
}
