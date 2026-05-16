@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')
@section('page-subtitle', 'Semua transaksi penjualan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" class="flex items-center gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice/pelanggan..." class="form-input w-52">
            <select name="payment_method" class="form-select w-36">
                <option value="">Semua Metode</option>
                <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                <option value="kredit" {{ request('payment_method') == 'kredit' ? 'selected' : '' }}>Kredit</option>
            </select>
            <select name="payment_status" class="form-select w-36">
                <option value="">Semua Status</option>
                <option value="lunas" {{ request('payment_status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="dp" {{ request('payment_status') == 'dp' ? 'selected' : '' }}>DP</option>
                <option value="cicilan" {{ request('payment_status') == 'cicilan' ? 'selected' : '' }}>Cicilan</option>
            </select>
            <button type="submit" class="btn-secondary">Filter</button>
        </form>
        <a href="{{ route('transactions.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Buat Transaksi
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $txn)
                    <tr>
                        <td><a href="{{ route('transactions.show', $txn) }}" class="font-mono text-xs text-cyan-400 hover:underline">{{ $txn->invoice_number }}</a></td>
                        <td class="text-white font-medium">{{ $txn->customer->name ?? '-' }}</td>
                        <td>
                            <span class="text-xs text-gray-400">{{ $txn->vehicle->brand->name ?? '' }}</span>
                            <span class="text-sm text-gray-300"> {{ $txn->vehicle->model ?? '' }}</span>
                        </td>
                        <td class="font-semibold text-emerald-400">Rp {{ number_format($txn->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-white/10 text-gray-300 border-white/20">{{ ucfirst($txn->payment_method) }}</span></td>
                        <td>
                            @php $statusClass = ['lunas' => 'badge-tersedia', 'dp' => 'badge-booking', 'cicilan' => 'badge-servis']; @endphp
                            <span class="badge {{ $statusClass[$txn->payment_status] ?? 'badge-tersedia' }}">{{ ucfirst($txn->payment_status) }}</span>
                        </td>
                        <td class="text-xs text-gray-500">{{ $txn->transaction_date ? $txn->transaction_date->format('d M Y') : '-' }}</td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('transactions.show', $txn) }}" class="text-xs text-gray-500 hover:text-cyan-400">Detail</a>
                                <a href="{{ route('transactions.receipt', $txn) }}" class="text-xs text-gray-500 hover:text-emerald-400">Invoice</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-8 text-gray-500">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="flex justify-center">{{ $transactions->withQueryString()->links() }}</div>
</div>
@endsection
