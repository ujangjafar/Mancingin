<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Article;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total_orders'   => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue'  => Order::whereIn('status', ['diproses','dikirim','selesai'])->sum('total_amount'),
            'total_products' => Product::count(),
            'total_users'    => User::where('role', 'customer')->count(),
            'total_articles' => Article::count(),
            'low_stock'      => Product::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
            'out_of_stock'   => Product::where('stock', 0)->count(),
        ];

        // Pesanan terbaru
        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get();

        // Grafik pendapatan 7 hari terakhir
        $revenueChart = Order::whereIn('status', ['diproses','dikirim','selesai'])
            ->where('created_at', '>=', now()->subDays(6))
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartData[]   = $revenueChart[$date]->total ?? 0;
        }

        // Produk stok rendah
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'recentOrders', 'chartLabels', 'chartData', 'lowStockProducts'
        ));
    }
}