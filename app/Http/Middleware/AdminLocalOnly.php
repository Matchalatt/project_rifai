<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminLocalOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $clientIp = $this->normalizeIp((string) $request->ip());
        $allowedIps = array_map(
            fn (string $ip): string => $this->normalizeIp($ip),
            (array) config('techstore.admin_allowed_ips', ['127.0.0.1', '::1'])
        );

        if (!in_array($clientIp, $allowedIps, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Akses Panel Admin hanya diizinkan dari perangkat server (localhost).',
                ], Response::HTTP_FORBIDDEN);
            }

            return response()->view('errors.403', [
                'message' => 'Halaman Panel Admin hanya dapat diakses langsung dari perangkat server lokal dan diblokir untuk perangkat client.',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }

    private function normalizeIp(string $ip): string
    {
        $ip = trim($ip);

        if (str_starts_with($ip, '::ffff:')) {
            return substr($ip, 7);
        }

        return $ip;
    }
}
