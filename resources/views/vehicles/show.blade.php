@extends('layouts.app')
@section('title', $vehicle->brand->name . ' ' . $vehicle->model)
@section('page-title', $vehicle->brand->name . ' ' . $vehicle->model . ' ' . $vehicle->variant)
@section('page-subtitle', 'Detail kendaraan & 3D viewer')

@section('content')
<div class="space-y-6">
    <!-- Back & Actions -->
    <div class="flex items-center justify-between">
        <a href="{{ route('vehicles.index') }}" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
        <div class="flex gap-2">
            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn-secondary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Yakin hapus kendaraan ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 3D Viewer / Image -->
        <div class="lg:col-span-2">
            <div class="glass-card overflow-hidden">
                <div class="p-4 border-b border-white/5 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-white">3D Vehicle Viewer</h3>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500">Drag untuk memutar • Scroll untuk zoom</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    </div>
                </div>
                <div id="vehicle-3d-viewer" class="viewer-3d" style="height: 420px;">
                    <div class="absolute inset-0 flex items-center justify-center" id="viewer-loading">
                        <div class="text-center">
                            <div class="w-12 h-12 border-2 border-cyan-400/30 border-t-cyan-400 rounded-full animate-spin mx-auto mb-3"></div>
                            <p class="text-sm text-gray-500">Loading 3D Model...</p>
                        </div>
                    </div>
                </div>
                <!-- Color Picker -->
                <div class="p-4 border-t border-white/5">
                    <p class="text-xs text-gray-500 mb-2">Warna Kendaraan</p>
                    <div class="flex gap-2" id="color-picker">
                        <button onclick="changeCarColor(0x00d4ff)" class="w-8 h-8 rounded-full bg-cyan-400 border-2 border-white/20 hover:scale-110 transition-transform" title="Cyan"></button>
                        <button onclick="changeCarColor(0xff0040)" class="w-8 h-8 rounded-full bg-red-500 border-2 border-white/20 hover:scale-110 transition-transform" title="Merah"></button>
                        <button onclick="changeCarColor(0x222222)" class="w-8 h-8 rounded-full bg-gray-800 border-2 border-white/20 hover:scale-110 transition-transform" title="Hitam"></button>
                        <button onclick="changeCarColor(0xffffff)" class="w-8 h-8 rounded-full bg-white border-2 border-white/20 hover:scale-110 transition-transform" title="Putih"></button>
                        <button onclick="changeCarColor(0xcccccc)" class="w-8 h-8 rounded-full bg-gray-300 border-2 border-white/20 hover:scale-110 transition-transform" title="Silver"></button>
                        <button onclick="changeCarColor(0x1a1aff)" class="w-8 h-8 rounded-full bg-blue-700 border-2 border-white/20 hover:scale-110 transition-transform" title="Biru"></button>
                        <button onclick="changeCarColor(0x10b981)" class="w-8 h-8 rounded-full bg-emerald-500 border-2 border-white/20 hover:scale-110 transition-transform" title="Hijau"></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Info -->
        <div class="space-y-4">
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="badge badge-{{ $vehicle->status }}">{{ ucfirst($vehicle->status) }}</span>
                    <span class="badge bg-white/10 text-white border-white/20">{{ ucfirst($vehicle->condition) }}</span>
                </div>
                <p class="text-xs text-cyan-400 font-semibold">{{ $vehicle->brand->name }}</p>
                <h2 class="text-xl font-bold text-white">{{ $vehicle->model }} {{ $vehicle->variant }}</h2>
                <p class="text-3xl font-bold text-emerald-400 mt-3">Rp {{ number_format($vehicle->selling_price, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">HPP: Rp {{ number_format($vehicle->purchase_price, 0, ',', '.') }}</p>
            </div>

            <div class="glass-card p-5">
                <h3 class="text-sm font-semibold text-white mb-3">Spesifikasi</h3>
                <div class="space-y-2.5">
                    @php $specs = [
                        ['Tahun', $vehicle->year],
                        ['Tipe Bodi', $vehicle->body_type],
                        ['Bahan Bakar', $vehicle->fuel_type],
                        ['Transmisi', $vehicle->transmission],
                        ['Mesin', $vehicle->engine_cc ? $vehicle->engine_cc . ' cc' : '-'],
                        ['Warna', $vehicle->color],
                        ['Kilometer', number_format($vehicle->mileage_km) . ' km'],
                        ['No. Plat', $vehicle->plate_number ?: '-'],
                        ['No. Rangka', $vehicle->chassis_number],
                        ['No. Mesin', $vehicle->engine_number],
                    ]; @endphp
                    @foreach($specs as $spec)
                    <div class="flex justify-between items-center py-1 border-b border-white/5">
                        <span class="text-xs text-gray-500">{{ $spec[0] }}</span>
                        <span class="text-xs font-medium text-gray-300">{{ $spec[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($vehicle->description)
            <div class="glass-card p-5">
                <h3 class="text-sm font-semibold text-white mb-2">Deskripsi</h3>
                <p class="text-sm text-gray-400 leading-relaxed">{{ $vehicle->description }}</p>
            </div>
            @endif

            @if($vehicle->status === 'tersedia')
            <a href="{{ route('transactions.create', ['vehicle_id' => $vehicle->id]) }}" class="btn-primary w-full justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                Buat Transaksi
            </a>
            @endif
        </div>
    </div>
</div>
@endsection

