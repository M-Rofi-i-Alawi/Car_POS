@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', $transaction->invoice_number)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('transactions.index') }}" class="btn-secondary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali</a>
        <div class="flex gap-2">
            <a href="{{ route('transactions.receipt', $transaction) }}" class="btn-primary" target="_blank">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"/></svg>
                Cetak Invoice
            </a>
            <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Yakin hapus transaksi ini? Status kendaraan akan dikembalikan.')">
                @csrf @method('DELETE')
                <button class="btn-danger">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Transaction Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-xs text-gray-500">Invoice Number</p>
                        <p class="text-lg font-bold text-cyan-400 font-mono">{{ $transaction->invoice_number }}</p>
                    </div>
                    @php $statusClass = ['lunas' => 'badge-tersedia', 'dp' => 'badge-booking', 'cicilan' => 'badge-servis']; @endphp
                    <span class="badge {{ $statusClass[$transaction->payment_status] ?? '' }} text-sm px-4 py-1">{{ ucfirst($transaction->payment_status) }}</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div class="glass-card p-3">
                        <p class="text-xs text-gray-500">Tanggal</p>
                        <p class="text-sm font-semibold text-white mt-1">{{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y') : '-' }}</p>
                    </div>
                    <div class="glass-card p-3">
                        <p class="text-xs text-gray-500">Metode</p>
                        <p class="text-sm font-semibold text-white mt-1 capitalize">{{ $transaction->payment_method }}</p>
                    </div>
                    <div class="glass-card p-3">
                        <p class="text-xs text-gray-500">Sales</p>
                        <p class="text-sm font-semibold text-white mt-1">{{ $transaction->user->name ?? '-' }}</p>
                    </div>
                    <div class="glass-card p-3">
                        <p class="text-xs text-gray-500">Total</p>
                        <p class="text-sm font-bold text-emerald-400 mt-1">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="glass-card overflow-hidden">
                <div class="p-5 border-b border-white/5">
                    <h3 class="text-sm font-semibold text-white">Item Transaksi</h3>
                </div>
                <table class="data-table">
                    <thead><tr><th>Item</th><th>Tipe</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($transaction->items as $item)
                        <tr>
                            <td class="text-white font-medium">{{ $item->item_name }}</td>
                            <td><span class="badge bg-white/10 text-gray-300 border-white/20">{{ ucfirst($item->item_type) }}</span></td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Payment Details -->
            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Detail Pembayaran</h3>
                <div class="space-y-2">
                    @foreach([
                        ['Harga Kendaraan', $transaction->vehicle_price],
                        ['Diskon', $transaction->discount_amount, true],
                        ['Pajak', $transaction->tax_amount],
                        ['Biaya Admin', $transaction->admin_fee],
                    ] as $row)
                    <div class="flex justify-between py-1.5 border-b border-white/5">
                        <span class="text-sm text-gray-400">{{ $row[0] }}</span>
                        <span class="text-sm text-{{ isset($row[2]) ? 'red' : 'gray' }}-300">{{ isset($row[2]) ? '-' : '' }}Rp {{ number_format($row[1], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <div class="flex justify-between py-2 border-t-2 border-white/10">
                        <span class="text-sm font-bold text-white">Total</span>
                        <span class="text-lg font-bold text-emerald-400">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between py-1.5"><span class="text-sm text-gray-400">Dibayar</span><span class="text-sm text-white">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span></div>
                    @if($transaction->change_amount > 0)
                    <div class="flex justify-between py-1.5"><span class="text-sm text-gray-400">Kembalian</span><span class="text-sm text-amber-400">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span></div>
                    @endif
                    @if($transaction->credit_provider)
                    <div class="flex justify-between py-1.5"><span class="text-sm text-gray-400">Finance Provider</span><span class="text-sm text-white">{{ $transaction->credit_provider }}</span></div>
                    @endif
                    @if($transaction->credit_tenor_months)
                    <div class="flex justify-between py-1.5"><span class="text-sm text-gray-400">Tenor</span><span class="text-sm text-white">{{ $transaction->credit_tenor_months }} bulan</span></div>
                    @endif
                    @if($transaction->down_payment > 0)
                    <div class="flex justify-between py-1.5"><span class="text-sm text-gray-400">Uang Muka</span><span class="text-sm text-white">Rp {{ number_format($transaction->down_payment, 0, ',', '.') }}</span></div>
                    @endif
                </div>
                @if($transaction->notes)
                <div class="mt-4 p-3 bg-white/5 rounded-xl">
                    <p class="text-xs text-gray-500 mb-1">Catatan:</p>
                    <p class="text-sm text-gray-300">{{ $transaction->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Vehicle Info -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-semibold text-white mb-3">Kendaraan</h3>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-400/20 to-purple-500/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 17h.01M16 17h.01M3 11l1.5-5A2 2 0 016.4 4.5h11.2a2 2 0 011.9 1.5L21 11M3 11v6a1 1 0 001 1h1m16-7v6a1 1 0 01-1 1h-1M3 11h18"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-cyan-400">{{ $transaction->vehicle->brand->name ?? '' }}</p>
                        <p class="text-sm font-bold text-white">{{ $transaction->vehicle->model ?? '' }} {{ $transaction->vehicle->variant ?? '' }}</p>
                        <p class="text-xs text-gray-500">{{ $transaction->vehicle->year ?? '' }} • {{ $transaction->vehicle->color ?? '' }}</p>
                    </div>
                </div>
                @if($transaction->vehicle)
                <a href="{{ route('vehicles.show', $transaction->vehicle) }}" class="text-xs text-cyan-400 hover:underline">Lihat Detail Kendaraan →</a>
                @endif
            </div>

            <!-- Customer Info -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-semibold text-white mb-3">Pelanggan</h3>
                @if($transaction->customer)
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-400 to-purple-500 flex items-center justify-center text-white font-bold">{{ substr($transaction->customer->name, 0, 1) }}</div>
                    <div>
                        <p class="text-sm font-bold text-white">{{ $transaction->customer->name }}</p>
                        <p class="text-xs text-gray-500">{{ $transaction->customer->phone }}</p>
                    </div>
                </div>
                <a href="{{ route('customers.show', $transaction->customer) }}" class="text-xs text-cyan-400 hover:underline mt-2 inline-block">Lihat Profil →</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
