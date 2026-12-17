<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): PostResource
    {
        $totalProducts = Product::count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $totalOrders = Order::count();
        $pendingOrdersCount = Order::where('status', 'PENDING')->count();
        $paidOrdersCount = Order::where('status', 'PAID')->count();
        $shippedOrdersCount = Order::where('status', 'SHIPPED')->count();
        $cancelledOrdersCount = Order::where('status', 'CANCELLED')->count();
        $totalRevenue = (int) Order::whereIn('status', ['PAID', 'SHIPPED'])->sum('total');
        $totalUsers = User::count();

        $recentOrders = Order::with(['user', 'product'])
            ->latest('id')
            ->take(8)
            ->get();

        $lowStockProducts = Product::where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        return new PostResource(true, 'Ringkasan Data Dashboard Admin', [
            'total_products' => $totalProducts,
            'out_of_stock_count' => $outOfStockCount,
            'total_orders' => $totalOrders,
            'pending_orders_count' => $pendingOrdersCount,
            'paid_orders_count' => $paidOrdersCount,
            'shipped_orders_count' => $shippedOrdersCount,
            'cancelled_orders_count' => $cancelledOrdersCount,
            'total_revenue' => $totalRevenue,
            'total_users' => $totalUsers,
            'recent_orders' => $recentOrders,
            'low_stock_products' => $lowStockProducts,
        ]);
    }
}
