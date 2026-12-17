<?php

namespace App\Providers;

use App\Services\TechStoreApi;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TechStoreApi::class, fn () => new TechStoreApi());
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $authUser = session('api_user');
            $view->with('authUser', is_array($authUser) ? $authUser : null);
            $view->with('isAdminUser', is_array($authUser) && strtoupper((string) ($authUser['roles'] ?? '')) === 'ADMIN');
            $view->with('apiBaseUrl', config('api.base_url'));
        });

        View::composer('layouts.admin', function ($view) {
            $pendingCount = 0;

            if (session('api_token') && strtoupper((string) (session('api_user.roles') ?? '')) === 'ADMIN') {
                $res = app(TechStoreApi::class)->get('/dashboard');
                if ($res['ok'] && is_array($res['data'])) {
                    $pendingCount = (int) ($res['data']['pending_orders_count'] ?? 0);
                }
            }

            $view->with('sidebarPendingCount', $pendingCount);
        });
    }
}
