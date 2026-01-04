<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Calculate statistics
        $stats = [
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_price'),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_products' => Product::count(),
            'active_products' => Product::where('status', 'active')->count(),
            'low_stock' => Product::where('stok', '<=', 5)->where('stok', '>', 0)->count(),
            'out_of_stock' => Product::where('stok', '<=', 0)->count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_categories' => Category::count(),
        ];

        // Recent orders
        $recent_orders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Low stock products
        $low_stock_products = Product::with('category')
            ->where('stok', '<=', 5)
            ->where('stok', '>', 0)
            ->orderBy('stok', 'asc')
            ->limit(10)
            ->get();

        // Top selling products
        $top_products = Product::with('category')
            ->where('sold_count', '>', 0)
            ->orderBy('sold_count', 'desc')
            ->limit(10)
            ->get();

        // Get revenue trend for last 7 days
        $revenue_trend = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as revenue'),
            DB::raw('COUNT(*) as orders_count')
        )
            ->where('created_at', '>=', now()->subDays(7))
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_orders',
            'low_stock_products',
            'top_products',
            'revenue_trend'
        ));
    }
}
