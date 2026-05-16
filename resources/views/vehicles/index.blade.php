@extends('layouts.app')
@section('title', 'Kendaraan')
@section('page-title', 'Kendaraan')
@section('page-subtitle', 'Kelola inventaris kendaraan dealer')

@section('content')
<div class="space-y-6">
    <!-- Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3 flex-wrap">
            <form method="GET" class="flex items-center gap-2 flex-wrap">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kendaraan..." class="form-input w-48">
                <select name="brand" class="form-select w-36">
                    <option value="">Semua Merek</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select w-36">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="booking" {{ request('status') == 'booking' ? 'selected' : '' }}>Booking</option>
                    <option value="terjual" {{ request('status') == 'terjual' ? 'selected' : '' }}>Terjual</option>
                    <option value="servis" {{ request('status') == 'servis' ? 'selected' : '' }}>Servis</option>
                </select>
                <select name="body_type" class="form-select w-36">
                    <option value="">Semua Tipe</option>
                    @foreach($bodyTypes as $type)
                    <option value="{{ $type }}" {{ request('body_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Filter
                </button>
            </form>
        </div>
        <a href="{{ route('vehicles.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Kendaraan
        </a>
    </div>

    <!-- Vehicle Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($vehicles as $vehicle)
        <div class="glass-card overflow-hidden group animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.05 }}s">
            <!-- Thumbnail -->
            <div class="relative h-44 bg-navy-700 overflow-hidden">
                @if($vehicle->thumbnail_path)
                <img src="{{ Storage::url($vehicle->thumbnail_path) }}" alt="{{ $vehicle->full_name ?? $vehicle->model }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 17h.01M16 17h.01M3 11l1.5-5A2 2 0 016.4 4.5h11.2a2 2 0 011.9 1.5L21 11M3 11v6a1 1 0 001 1h1m16-7v6a1 1 0 01-1 1h-1M3 11h18"/></svg>
                </div>
                @endif
                <div class="absolute top-2 right-2">
                    <span class="badge badge-{{ $vehicle->status }}">{{ ucfirst($vehicle->status) }}</span>
                </div>
                <div class="absolute top-2 left-2">
                    <span class="badge bg-white/10 text-white border-white/20">{{ ucfirst($vehicle->condition) }}</span>
                </div>
            </div>
            <!-- Info -->
            <div class="p-4">
                <p class="text-xs text-cyan-400 font-semibold">{{ $vehicle->brand->name ?? '-' }}</p>
                <h3 class="text-sm font-bold text-white mt-0.5">{{ $vehicle->model }} {{ $vehicle->variant }}</h3>
                <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                    <span>{{ $vehicle->year }}</span>
                    <span>•</span>
                    <span>{{ $vehicle->body_type }}</span>
                    <span>•</span>
                    <span>{{ $vehicle->transmission }}</span>
                </div>
                <p class="text-lg font-bold text-emerald-400 mt-3">Rp {{ number_format($vehicle->selling_price, 0, ',', '.') }}</p>
                <div class="flex items-center gap-2 mt-3">
                    <a href="{{ route('vehicles.show', $vehicle) }}" class="flex-1 btn-secondary text-xs justify-center py-2">Detail</a>
                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn-secondary text-xs py-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="glass-card p-12 text-center">
                <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 17h.01M16 17h.01M3 11l1.5-5A2 2 0 016.4 4.5h11.2a2 2 0 011.9 1.5L21 11M3 11v6a1 1 0 001 1h1m16-7v6a1 1 0 01-1 1h-1M3 11h18"/></svg>
                <p class="text-gray-400 mb-4">Belum ada kendaraan</p>
                <a href="{{ route('vehicles.create') }}" class="btn-primary">Tambah Kendaraan Pertama</a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $vehicles->withQueryString()->links() }}
    </div>
</div>
@endsection
