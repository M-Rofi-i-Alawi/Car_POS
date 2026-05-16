@extends('layouts.app')
@section('title', 'Pelanggan')
@section('page-title', 'Pelanggan')
@section('page-subtitle', 'Kelola data pelanggan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/telepon..." class="form-input w-56">
            <select name="type" class="form-select w-40">
                <option value="">Semua Tipe</option>
                <option value="individu" {{ request('type') == 'individu' ? 'selected' : '' }}>Individu</option>
                <option value="perusahaan" {{ request('type') == 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
            </select>
            <button type="submit" class="btn-secondary">Filter</button>
        </form>
        <a href="{{ route('customers.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Tambah Pelanggan
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Tipe</th>
                    <th>Kota</th>
                    <th>Transaksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr class="animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.03 }}s">
                    <td>
                        <a href="{{ route('customers.show', $customer) }}" class="text-white font-medium hover:text-cyan-400 transition-colors">{{ $customer->name }}</a>
                        @if($customer->company_name)<br><span class="text-xs text-gray-500">{{ $customer->company_name }}</span>@endif
                    </td>
                    <td class="text-gray-400">{{ $customer->phone }}</td>
                    <td><span class="badge {{ $customer->customer_type == 'individu' ? 'bg-blue-500/20 text-blue-400 border-blue-500/30' : 'bg-purple-500/20 text-purple-400 border-purple-500/30' }}">{{ ucfirst($customer->customer_type) }}</span></td>
                    <td class="text-gray-400">{{ $customer->city ?? '-' }}</td>
                    <td class="text-cyan-400 font-semibold">{{ $customer->transactions_count }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('customers.show', $customer) }}" class="text-xs text-gray-500 hover:text-cyan-400">Detail</a>
                            <a href="{{ route('customers.edit', $customer) }}" class="text-xs text-gray-500 hover:text-amber-400">Edit</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-500">Belum ada pelanggan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex justify-center">{{ $customers->withQueryString()->links() }}</div>
</div>
@endsection
