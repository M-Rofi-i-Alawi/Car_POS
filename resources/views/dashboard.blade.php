@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview performa dealer Anda')

@section('content')
<div class="space-y-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="kpi-card animate-fade-in-up" style="--kpi-color: #00d4ff; animation-delay: 0.1s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17h.01M16 17h.01M3 11l1.5-5A2 2 0 016.4 4.5h11.2a2 2 0 011.9 1.5L21 11M3 11v6a1 1 0 001 1h1m16-7v6a1 1 0 01-1 1h-1M3 11h18"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $totalVehicles }}</p>
            <p class="text-xs text-gray-500 mt-1">Total Kendaraan</p>
            <p class="text-xs text-cyan-400 mt-2">{{ $availableVehicles }} tersedia</p>
        </div>

        <div class="kpi-card animate-fade-in-up" style="--kpi-color: #10b981; animation-delay: 0.2s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($revenueThisMonth / 1000000, 0) }}jt</p>
            <p class="text-xs text-gray-500 mt-1">Revenue Bulan Ini</p>
            <p class="text-xs text-emerald-400 mt-2">{{ $soldThisMonth }} transaksi</p>
        </div>

        <div class="kpi-card animate-fade-in-up" style="--kpi-color: #f59e0b; animation-delay: 0.3s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $soldThisMonth }}</p>
            <p class="text-xs text-gray-500 mt-1">Penjualan Bulan Ini</p>
        </div>

        <div class="kpi-card animate-fade-in-up" style="--kpi-color: #7c3aed; animation-delay: 0.4s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-purple-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $totalCustomers }}</p>
            <p class="text-xs text-gray-500 mt-1">Total Pelanggan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 3D Car Viewer -->
        <div class="lg:col-span-2">
            <div class="glass-card overflow-hidden">
                <div class="p-4 border-b border-white/5 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-white">3D Car Showcase</h3>
                    <div class="flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-xs text-gray-500">Interactive</span>
                    </div>
                </div>
                <div id="car-viewer-dashboard" class="viewer-3d" style="height: 350px;">
                    <div class="absolute inset-0 flex items-center justify-center" id="viewer-loading">
                        <div class="text-center">
                            <div class="w-12 h-12 border-2 border-cyan-400/30 border-t-cyan-400 rounded-full animate-spin mx-auto mb-3"></div>
                            <p class="text-sm text-gray-500">Loading 3D Model...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Status -->
        <div class="glass-card p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Status Kendaraan</h3>
            <div class="space-y-4">
                @php
                    $statusColors = [
                        'tersedia' => ['color' => '#10b981', 'bg' => 'bg-emerald-400/10'],
                        'booking' => ['color' => '#f59e0b', 'bg' => 'bg-amber-400/10'],
                        'terjual' => ['color' => '#3b82f6', 'bg' => 'bg-blue-400/10'],
                        'servis' => ['color' => '#f43f5e', 'bg' => 'bg-red-400/10'],
                    ];
                    $total = max(array_sum($statusBreakdown), 1);
                @endphp
                @foreach(['tersedia', 'booking', 'terjual', 'servis'] as $status)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full" style="background: {{ $statusColors[$status]['color'] }}"></div>
                            <span class="text-sm text-gray-300 capitalize">{{ $status }}</span>
                        </div>
                        <span class="text-sm font-semibold text-white">{{ $statusBreakdown[$status] ?? 0 }}</span>
                    </div>
                    <div class="h-1.5 bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-1000" style="width: {{ (($statusBreakdown[$status] ?? 0) / $total) * 100 }}%; background: {{ $statusColors[$status]['color'] }}"></div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Top Brands -->
            <h3 class="text-sm font-semibold text-white mb-3 mt-6">Top Merek</h3>
            <div class="space-y-2">
                @foreach($topBrands as $brand)
                <div class="flex items-center justify-between py-1">
                    <span class="text-sm text-gray-400">{{ $brand->name }}</span>
                    <span class="text-sm font-semibold text-cyan-400">{{ $brand->vehicles_count }} unit</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Sales Chart & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sales Chart -->
        <div class="glass-card p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Penjualan 7 Hari Terakhir</h3>
            <canvas id="salesChart" height="200"></canvas>
        </div>

        <!-- Recent Transactions -->
        <div class="glass-card overflow-hidden">
            <div class="p-5 border-b border-white/5 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-white">Transaksi Terbaru</h3>
                <a href="{{ route('transactions.index') }}" class="text-xs text-cyan-400 hover:underline">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                @if($recentTransactions->count() > 0)
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $txn)
                        <tr>
                            <td class="font-mono text-cyan-400 text-xs">{{ $txn->invoice_number }}</td>
                            <td>{{ $txn->customer->name ?? '-' }}</td>
                            <td class="font-semibold">Rp {{ number_format($txn->total_amount, 0, ',', '.') }}</td>
                            <td><span class="badge badge-{{ $txn->payment_status }}">{{ $txn->payment_status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="p-8 text-center">
                    <p class="text-gray-500 text-sm">Belum ada transaksi</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.__salesChartData = @json($salesChart);
</script>
@endpush

