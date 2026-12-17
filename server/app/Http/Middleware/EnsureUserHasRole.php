<?php

namespace App\Http\Middleware;

use App\Http\Resources\PostResource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return (new PostResource(false, 'Unauthenticated. Silakan login terlebih dahulu.', null))
                ->response()
                ->setStatusCode(401);
        }

        $allowedRoles = array_map(fn (string $role) => strtoupper(trim($role)), $roles);
        $userRole = strtoupper((string) $user->roles);

        if (!in_array($userRole, $allowedRoles, true)) {
            return (new PostResource(false, 'Akses ditolak. Endpoint ini khusus untuk role ' . implode('/', $allowedRoles) . '.', null))
                ->response()
                ->setStatusCode(403);
        }

        return $next($request);
    }
}
