<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year   = $request->get('year', now()->year);
        $month  = $request->get('month', now()->month);

        // Pendapatan harian (bulan ini)
        $dailyRevenue = Order::whereIn('status', ['diproses','dikirim','selesai'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->selectRaw('DAY(created_at) as day, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Pendapatan bulanan (tahun ini)
        $monthlyRevenue = Order::whereIn('status', ['diproses','dikirim','selesai'])
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $monthlyLabels = [];
        $monthlyData   = [];
        $monthNames    = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyLabels[] = $monthNames[$m - 1];
            $monthlyData[]   = $monthlyRevenue[$m]->total ?? 0;
        }

        // Produk terlaris
        $topProducts = OrderItem::with('product')
            ->whereHas('order', fn($q) => $q->whereIn('status', ['diproses','dikirim','selesai']))
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        // Ringkasan
        $summary = [
            'total_revenue'     => Order::whereIn('status', ['diproses','dikirim','selesai'])->sum('total_amount'),
            'monthly_revenue'   => Order::whereIn('status', ['diproses','dikirim','selesai'])
                ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total_amount'),
            'total_orders'      => Order::count(),
            'completed_orders'  => Order::where('status', 'selesai')->count(),
            'cancelled_orders'  => Order::where('status', 'dibatalkan')->count(),
            'pending_orders'    => Order::where('status', 'pending')->count(),
        ];

        return view('admin.reports', compact(
            'summary', 'dailyRevenue', 'monthlyLabels', 'monthlyData',
            'topProducts', 'year', 'month', 'period'
        ));
    }
}