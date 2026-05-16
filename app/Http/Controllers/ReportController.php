<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Vehicle;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));

        // Sales summary
        $salesQuery = Transaction::query();

        if ($period === 'day') {
            $salesQuery->whereDate('transaction_date', today());
        } elseif ($period === 'week') {
            $salesQuery->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'month') {
            $salesQuery->whereMonth('transaction_date', $month)->whereYear('transaction_date', $year);
        } elseif ($period === 'year') {
            $salesQuery->whereYear('transaction_date', $year);
        }

        $totalSales = $salesQuery->count();
        $totalRevenue = $salesQuery->sum('total_amount');
        $totalDiscount = $salesQuery->sum('discount_amount');
        $avgTransaction = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        // Monthly revenue chart (last 12 months)
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Transaction::whereMonth('transaction_date', $date->month)
                ->whereYear('transaction_date', $date->year)
                ->sum('total_amount');
            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue,
                'count' => Transaction::whereMonth('transaction_date', $date->month)
                    ->whereYear('transaction_date', $date->year)->count(),
            ];
        }

        // Payment method distribution
        $paymentDistribution = Transaction::select('payment_method', DB::raw('count(*) as total'), DB::raw('sum(total_amount) as revenue'))
            ->groupBy('payment_method')
            ->get();

        // Top selling brands
        $topSellingBrands = Brand::select('brands.name')
            ->join('vehicles', 'brands.id', '=', 'vehicles.brand_id')
            ->join('transactions', 'vehicles.id', '=', 'transactions.vehicle_id')
            ->selectRaw('count(transactions.id) as sales_count')
            ->selectRaw('sum(transactions.total_amount) as total_revenue')
            ->groupBy('brands.id', 'brands.name')
            ->orderBy('sales_count', 'desc')
            ->take(5)
            ->get();

        // Inventory summary
        $inventorySummary = [
            'total' => Vehicle::count(),
            'tersedia' => Vehicle::where('status', 'tersedia')->count(),
            'booking' => Vehicle::where('status', 'booking')->count(),
            'terjual' => Vehicle::where('status', 'terjual')->count(),
            'servis' => Vehicle::where('status', 'servis')->count(),
        ];

        return view('reports.index', compact(
            'totalSales', 'totalRevenue', 'totalDiscount', 'avgTransaction',
            'monthlyRevenue', 'paymentDistribution', 'topSellingBrands',
            'inventorySummary', 'period', 'year', 'month'
        ));
    }
}
