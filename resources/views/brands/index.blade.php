@extends('layouts.app')
@section('title', 'Merek')
@section('page-title', 'Merek Kendaraan')
@section('page-subtitle', 'Kelola merek kendaraan')

@section('content')
<div class="space-y-6" x-data="{ showAdd: false, editBrand: null }">
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-400">{{ $brands->count() }} merek terdaftar</p>
        <button @click="showAdd = !showAdd" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Merek
        </button>
    </div>

    <!-- Add Form -->
    <div x-show="showAdd" x-transition class="glass-card p-5">
        <form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data" class="flex items-end gap-4 flex-wrap">
            @csrf
            <div class="flex-1 min-w-48">
                <label class="form-label">Nama Merek</label>
                <input type="text" name="name" class="form-input" placeholder="Toyota, Honda..." required>
            </div>
            <div>
                <label class="form-label">Logo</label>
                <input type="file" name="logo" accept="image/*" class="form-input text-xs">
            </div>
            <button type="submit" class="btn-primary">Simpan</button>
            <button type="button" @click="showAdd = false" class="btn-secondary">Batal</button>
        </form>
    </div>

    <!-- Brands Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($brands as $brand)
        <div class="glass-card p-5 animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.05 }}s">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    @if($brand->logo_path)
                    <img src="{{ Storage::url($brand->logo_path) }}" class="w-10 h-10 rounded-lg object-contain bg-white/10 p-1">
                    @else
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-400/20 to-purple-500/20 flex items-center justify-center text-cyan-400 font-bold">
                        {{ substr($brand->name, 0, 1) }}
                    </div>
                    @endif
                    <div>
                        <h3 class="text-sm font-bold text-white">{{ $brand->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $brand->vehicles_count }} kendaraan</p>
                    </div>
                </div>
                <span class="w-2 h-2 rounded-full {{ $brand->is_active ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
            </div>
            <div class="flex gap-2 mt-3">
                <form action="{{ route('brands.update', $brand) }}" method="POST" class="inline" enctype="multipart/form-data"
                      x-data="{ editing: false }">
                    @csrf @method('PUT')
                    <template x-if="!editing">
                        <button type="button" @click="editing = true" class="text-xs text-gray-500 hover:text-cyan-400 transition-colors">Edit</button>
                    </template>
                    <template x-if="editing">
                        <div class="flex gap-2 items-center mt-2">
                            <input type="text" name="name" value="{{ $brand->name }}" class="form-input text-xs py-1" required>
                            <label class="flex items-center gap-1 text-xs text-gray-500">
                                <input type="checkbox" name="is_active" value="1" {{ $brand->is_active ? 'checked' : '' }} class="rounded bg-white/10 border-white/20">
                                Aktif
                            </label>
                            <button type="submit" class="text-xs text-cyan-400">Simpan</button>
                            <button type="button" @click="editing = false" class="text-xs text-gray-500">Batal</button>
                        </div>
                    </template>
                </form>
                @if($brand->vehicles_count == 0)
                <form action="{{ route('brands.destroy', $brand) }}" method="POST" onsubmit="return confirm('Hapus merek ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-400 hover:text-red-300">Hapus</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
