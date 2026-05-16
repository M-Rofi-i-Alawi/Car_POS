@extends('layouts.app')
@section('title', 'Edit Kendaraan')
@section('page-title', 'Edit Kendaraan')
@section('page-subtitle', 'Edit ' . $vehicle->brand->name . ' ' . $vehicle->model)

@section('content')
<form action="{{ route('vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Informasi Kendaraan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Merek *</label>
                        <select name="brand_id" class="form-select" required>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $vehicle->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Model *</label>
                        <input type="text" name="model" value="{{ old('model', $vehicle->model) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Varian</label>
                        <input type="text" name="variant" value="{{ old('variant', $vehicle->variant) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Tahun *</label>
                        <input type="number" name="year" value="{{ old('year', $vehicle->year) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Tipe Bodi *</label>
                        <select name="body_type" class="form-select" required>
                            @foreach(['SUV', 'Sedan', 'MPV', 'Hatchback', 'Pickup', 'Crossover'] as $type)
                            <option value="{{ $type }}" {{ old('body_type', $vehicle->body_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Bahan Bakar *</label>
                        <select name="fuel_type" class="form-select" required>
                            @foreach(['Bensin', 'Diesel', 'Hybrid', 'Listrik'] as $fuel)
                            <option value="{{ $fuel }}" {{ old('fuel_type', $vehicle->fuel_type) == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Transmisi *</label>
                        <select name="transmission" class="form-select" required>
                            @foreach(['Manual', 'Automatic', 'CVT'] as $trans)
                            <option value="{{ $trans }}" {{ old('transmission', $vehicle->transmission) == $trans ? 'selected' : '' }}>{{ $trans }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Kapasitas Mesin (cc)</label>
                        <input type="number" name="engine_cc" value="{{ old('engine_cc', $vehicle->engine_cc) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Warna *</label>
                        <input type="text" name="color" value="{{ old('color', $vehicle->color) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Kondisi *</label>
                        <select name="condition" class="form-select" required>
                            <option value="baru" {{ old('condition', $vehicle->condition) == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="bekas" {{ old('condition', $vehicle->condition) == 'bekas' ? 'selected' : '' }}>Bekas</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-select" required>
                            @foreach(['tersedia', 'booking', 'terjual', 'servis'] as $s)
                            <option value="{{ $s }}" {{ old('status', $vehicle->status) == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Identifikasi & Harga</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Nomor Rangka *</label>
                        <input type="text" name="chassis_number" value="{{ old('chassis_number', $vehicle->chassis_number) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Nomor Mesin *</label>
                        <input type="text" name="engine_number" value="{{ old('engine_number', $vehicle->engine_number) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Nomor Plat</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" class="form-input">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                    <div>
                        <label class="form-label">Harga Beli *</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price', $vehicle->purchase_price) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Harga Jual *</label>
                        <input type="number" name="selling_price" value="{{ old('selling_price', $vehicle->selling_price) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Kilometer</label>
                        <input type="number" name="mileage_km" value="{{ old('mileage_km', $vehicle->mileage_km) }}" class="form-input">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-input">{{ old('description', $vehicle->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Foto Thumbnail</h3>
                @if($vehicle->thumbnail_path)
                <img src="{{ Storage::url($vehicle->thumbnail_path) }}" class="w-full h-32 object-cover rounded-lg mb-3">
                @endif
                <input type="file" name="thumbnail" accept="image/*" class="form-input text-xs">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-primary flex-1 justify-center">Update</button>
                <a href="{{ route('vehicles.show', $vehicle) }}" class="btn-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection
