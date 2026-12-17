<?php

use App\Http\Middleware\AdminLocalOnly;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Resources\PostResource;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin.local' => AdminLocalOnly::class,
            'role' => EnsureUserHasRole::class,
        ]);

        // Prevent redirecting unauthenticated API requests to a non-existent web 'login' route
        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return null;
            }

            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return (new PostResource(false, 'Unauthenticated. Silakan login dan sertakan Bearer token yang valid.', null))
                    ->response()
                    ->setStatusCode(401);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return (new PostResource(false, 'Endpoint atau resource tidak ditemukan.', null))
                    ->response()
                    ->setStatusCode(404);
            }
        });
    })->create();
