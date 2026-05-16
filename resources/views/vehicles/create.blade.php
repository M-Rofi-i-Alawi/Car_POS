@extends('layouts.app')
@section('title', 'Tambah Kendaraan')
@section('page-title', 'Tambah Kendaraan')
@section('page-subtitle', 'Tambahkan kendaraan baru ke inventaris')

@section('content')
<form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Informasi Kendaraan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Merek *</label>
                        <select name="brand_id" class="form-select" required>
                            <option value="">Pilih Merek</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                        @error('brand_id')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Model *</label>
                        <input type="text" name="model" value="{{ old('model') }}" class="form-input" placeholder="Avanza, Civic, X5..." required>
                        @error('model')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Varian</label>
                        <input type="text" name="variant" value="{{ old('variant') }}" class="form-input" placeholder="G, V, RS...">
                    </div>
                    <div>
                        <label class="form-label">Tahun *</label>
                        <input type="number" name="year" value="{{ old('year', date('Y')) }}" class="form-input" min="2000" max="{{ date('Y') + 1 }}" required>
                    </div>
                    <div>
                        <label class="form-label">Tipe Bodi *</label>
                        <select name="body_type" class="form-select" required>
                            <option value="">Pilih Tipe</option>
                            @foreach(['SUV', 'Sedan', 'MPV', 'Hatchback', 'Pickup', 'Crossover'] as $type)
                            <option value="{{ $type }}" {{ old('body_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Bahan Bakar *</label>
                        <select name="fuel_type" class="form-select" required>
                            @foreach(['Bensin', 'Diesel', 'Hybrid', 'Listrik'] as $fuel)
                            <option value="{{ $fuel }}" {{ old('fuel_type') == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Transmisi *</label>
                        <select name="transmission" class="form-select" required>
                            @foreach(['Manual', 'Automatic', 'CVT'] as $trans)
                            <option value="{{ $trans }}" {{ old('transmission') == $trans ? 'selected' : '' }}>{{ $trans }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Kapasitas Mesin (cc)</label>
                        <input type="number" name="engine_cc" value="{{ old('engine_cc') }}" class="form-input" placeholder="1500">
                    </div>
                    <div>
                        <label class="form-label">Warna *</label>
                        <input type="text" name="color" value="{{ old('color') }}" class="form-input" placeholder="Hitam, Putih..." required>
                    </div>
                    <div>
                        <label class="form-label">Kondisi *</label>
                        <select name="condition" class="form-select" required>
                            <option value="baru" {{ old('condition') == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="bekas" {{ old('condition') == 'bekas' ? 'selected' : '' }}>Bekas</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Identifikasi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Nomor Rangka *</label>
                        <input type="text" name="chassis_number" value="{{ old('chassis_number') }}" class="form-input" required>
                        @error('chassis_number')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Nomor Mesin *</label>
                        <input type="text" name="engine_number" value="{{ old('engine_number') }}" class="form-input" required>
                        @error('engine_number')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Nomor Plat</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number') }}" class="form-input" placeholder="B 1234 ABC">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="form-label">Kilometer Tempuh</label>
                    <input type="number" name="mileage_km" value="{{ old('mileage_km', 0) }}" class="form-input w-48" min="0">
                </div>
            </div>

            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Harga</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Harga Beli (HPP) *</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price') }}" class="form-input" min="0" required>
                    </div>
                    <div>
                        <label class="form-label">Harga Jual *</label>
                        <input type="number" name="selling_price" value="{{ old('selling_price') }}" class="form-input" min="0" required>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-input">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Sidebar - Images -->
        <div class="space-y-6">
            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Foto Thumbnail</h3>
                <div class="border-2 border-dashed border-white/10 rounded-xl p-6 text-center hover:border-cyan-400/30 transition-colors">
                    <input type="file" name="thumbnail" accept="image/*" class="hidden" id="thumbnailInput" onchange="previewThumbnail(this)">
                    <label for="thumbnailInput" class="cursor-pointer">
                        <div id="thumbnailPreview" class="hidden mb-3"><img class="w-full h-32 object-cover rounded-lg" id="thumbImg"></div>
                        <svg class="w-10 h-10 text-gray-600 mx-auto mb-2" id="thumbIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-sm text-gray-500">Klik untuk upload</p>
                        <p class="text-xs text-gray-600 mt-1">Max 5MB</p>
                    </label>
                </div>
            </div>

            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Galeri Foto</h3>
                <input type="file" name="images[]" multiple accept="image/*" class="form-input text-xs">
                <p class="text-xs text-gray-600 mt-2">Upload beberapa foto sekaligus</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary flex-1 justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
                <a href="{{ route('vehicles.index') }}" class="btn-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>

<script>
function previewThumbnail(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('thumbImg').src = e.target.result;
            document.getElementById('thumbnailPreview').classList.remove('hidden');
            document.getElementById('thumbIcon').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
