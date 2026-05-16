<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('status', 'tersedia')->count();
        $soldThisMonth = Transaction::whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->count();
        $revenueThisMonth = Transaction::whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('total_amount');
        $totalCustomers = Customer::count();

        // Recent transactions
        $recentTransactions = Transaction::with(['customer', 'vehicle.brand', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Sales chart data (last 7 days)
        $salesChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $salesChart[] = [
                'date' => $date->format('d M'),
                'count' => Transaction::whereDate('transaction_date', $date)->count(),
                'revenue' => Transaction::whereDate('transaction_date', $date)->sum('total_amount'),
            ];
        }

        // Vehicle status breakdown
        $statusBreakdown = Vehicle::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Top brands
        $topBrands = Brand::withCount('vehicles')
            ->orderBy('vehicles_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalVehicles', 'availableVehicles', 'soldThisMonth',
            'revenueThisMonth', 'totalCustomers', 'recentTransactions',
            'salesChart', 'statusBreakdown', 'topBrands'
        ));
    }
}
