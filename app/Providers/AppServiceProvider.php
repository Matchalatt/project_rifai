<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {
            $pendingCount = 0;

            try {
                if (Schema::hasTable('orders')) {
                    $pendingCount = Order::where('status', 'PENDING')->count();
                }
            } catch (\Throwable) {
                $pendingCount = 0;
            }

            $view->with('sidebarPendingCount', $pendingCount);
        });
    }
}
