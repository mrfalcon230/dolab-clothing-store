<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todayOrders = Order::query()->today()->with('items')->get();
        $pending = Order::query()->status(OrderStatus::Pending)->count();

        $lowStock = ProductVariant::query()
            ->with(['product', 'size', 'color'])
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->orderBy('stock')
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'todayCount' => $todayOrders->count(),
            'todayRevenue' => Order::revenueOf($todayOrders),
            'pendingCount' => $pending,
            'lowStock' => $lowStock,
            'recentOrders' => Order::query()->with('items')->latest()->take(8)->get(),
            'totalRevenue' => Order::revenueOf(Order::query()->get()),
            'variantsOutOfStock' => ProductVariant::query()->where('stock', 0)->count(),
        ]);
    }
}
