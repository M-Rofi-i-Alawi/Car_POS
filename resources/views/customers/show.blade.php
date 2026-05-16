@extends('layouts.app')
@section('title', $customer->name)
@section('page-title', $customer->name)
@section('page-subtitle', 'Detail pelanggan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('customers.index') }}" class="btn-secondary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali</a>
        <div class="flex gap-2">
            <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">Edit</a>
            @if($customer->transactions->count() == 0)
            <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
                @csrf @method('DELETE')
                <button class="btn-danger">Hapus</button>
            </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="glass-card p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-400 to-purple-500 flex items-center justify-center text-white text-xl font-bold">{{ substr($customer->name, 0, 1) }}</div>
                <div>
                    <h2 class="text-lg font-bold text-white">{{ $customer->name }}</h2>
                    <span class="badge {{ $customer->customer_type == 'individu' ? 'bg-blue-500/20 text-blue-400 border-blue-500/30' : 'bg-purple-500/20 text-purple-400 border-purple-500/30' }}">{{ ucfirst($customer->customer_type) }}</span>
                </div>
            </div>
            <div class="space-y-3">
                @foreach([['Telepon', $customer->phone], ['Email', $customer->email ?? '-'], ['NIK', $customer->nik ?? '-'], ['Kota', $customer->city ?? '-'], ['Perusahaan', $customer->company_name ?? '-']] as $info)
                <div class="flex justify-between border-b border-white/5 pb-2">
                    <span class="text-xs text-gray-500">{{ $info[0] }}</span>
                    <span class="text-xs text-gray-300">{{ $info[1] }}</span>
                </div>
                @endforeach
                @if($customer->address)
                <div>
                    <p class="text-xs text-gray-500 mb-1">Alamat</p>
                    <p class="text-xs text-gray-300">{{ $customer->address }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 glass-card overflow-hidden">
            <div class="p-5 border-b border-white/5">
                <h3 class="text-sm font-semibold text-white">Riwayat Transaksi</h3>
            </div>
            @if($customer->transactions->count())
            <table class="data-table">
                <thead><tr><th>Invoice</th><th>Kendaraan</th><th>Total</th><th>Tanggal</th></tr></thead>
                <tbody>
                    @foreach($customer->transactions as $txn)
                    <tr>
                        <td><a href="{{ route('transactions.show', $txn) }}" class="text-cyan-400 hover:underline font-mono text-xs">{{ $txn->invoice_number }}</a></td>
                        <td>{{ $txn->vehicle->brand->name ?? '' }} {{ $txn->vehicle->model ?? '' }}</td>
                        <td class="font-semibold">Rp {{ number_format($txn->total_amount, 0, ',', '.') }}</td>
                        <td class="text-gray-500">{{ $txn->transaction_date ? $txn->transaction_date->format('d M Y') : '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="p-8 text-center text-gray-500 text-sm">Belum ada transaksi</div>
            @endif
        </div>
    </div>
</div>
@endsection
