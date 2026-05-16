@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan & Analitik')
@section('page-subtitle', 'Analisis performa penjualan dealer')

@section('content')
<div class="space-y-6">
    <!-- Period Filter -->
    <div class="glass-card p-4">
        <form method="GET" class="flex items-center gap-3 flex-wrap">
            <select name="period" class="form-select w-32">
                <option value="day" {{ $period == 'day' ? 'selected' : '' }}>Hari Ini</option>
                <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Tahun Ini</option>
            </select>
            <select name="year" class="form-select w-28">
                @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <select name="month" class="form-select w-28">
                @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                @endfor
            </select>
            <button type="submit" class="btn-secondary">Tampilkan</button>
        </form>
    </div>

    <!-- KPI Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="kpi-card" style="--kpi-color: #10b981">
            <p class="text-xs text-gray-500 mb-1">Total Revenue</p>
            <p class="text-2xl font-bold text-emerald-400">Rp {{ number_format($totalRevenue / 1000000, 0) }}jt</p>
        </div>
        <div class="kpi-card" style="--kpi-color: #00d4ff">
            <p class="text-xs text-gray-500 mb-1">Total Penjualan</p>
            <p class="text-2xl font-bold text-cyan-400">{{ $totalSales }}</p>
        </div>
        <div class="kpi-card" style="--kpi-color: #7c3aed">
            <p class="text-xs text-gray-500 mb-1">Rata-rata Transaksi</p>
            <p class="text-2xl font-bold text-purple-400">Rp {{ number_format($avgTransaction / 1000000, 0) }}jt</p>
        </div>
        <div class="kpi-card" style="--kpi-color: #f59e0b">
            <p class="text-xs text-gray-500 mb-1">Total Diskon</p>
            <p class="text-2xl font-bold text-amber-400">Rp {{ number_format($totalDiscount / 1000000, 0) }}jt</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Revenue Chart -->
        <div class="glass-card p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Revenue 12 Bulan Terakhir</h3>
            <canvas id="revenueChart" height="250"></canvas>
        </div>

        <!-- Payment Distribution -->
        <div class="glass-card p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Distribusi Pembayaran</h3>
            <canvas id="paymentChart" height="250"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Selling Brands -->
        <div class="glass-card p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Top Merek Terjual</h3>
            @if($topSellingBrands->count())
            <div class="space-y-3">
                @foreach($topSellingBrands as $i => $brand)
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-gradient-to-r from-cyan-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold">{{ $i + 1 }}</span>
                    <div class="flex-1">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-sm text-white font-medium">{{ $brand->name }}</span>
                            <span class="text-xs text-gray-500">{{ $brand->sales_count }} unit</span>
                        </div>
                        <div class="h-1.5 bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-purple-500" style="width: {{ $topSellingBrands->max('sales_count') > 0 ? ($brand->sales_count / $topSellingBrands->max('sales_count')) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <span class="text-sm font-semibold text-emerald-400">Rp {{ number_format($brand->total_revenue / 1000000, 0) }}jt</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-500 text-center py-8">Belum ada data</p>
            @endif
        </div>

        <!-- Inventory Summary -->
        <div class="glass-card p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Ringkasan Inventaris</h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach([
                    ['Total', $inventorySummary['total'], '#00d4ff', 'bg-cyan-400/10'],
                    ['Tersedia', $inventorySummary['tersedia'], '#10b981', 'bg-emerald-400/10'],
                    ['Booking', $inventorySummary['booking'], '#f59e0b', 'bg-amber-400/10'],
                    ['Terjual', $inventorySummary['terjual'], '#3b82f6', 'bg-blue-400/10'],
                ] as $item)
                <div class="glass-card p-4 text-center">
                    <div class="w-10 h-10 rounded-xl {{ $item[3] }} flex items-center justify-center mx-auto mb-2">
                        <span class="text-lg font-bold" style="color: {{ $item[2] }}">{{ $item[1] }}</span>
                    </div>
                    <p class="text-xs text-gray-500">{{ $item[0] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.__revenueChartData = @json($monthlyRevenue);
window.__paymentChartData = @json($paymentDistribution);
</script>
@endpush

