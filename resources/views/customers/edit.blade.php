@extends('layouts.app')
@section('title', 'Edit Pelanggan')
@section('page-title', 'Edit Pelanggan')
@section('page-subtitle', 'Edit data ' . $customer->name)

@section('content')
<form action="{{ route('customers.update', $customer) }}" method="POST" class="max-w-2xl space-y-6">
    @csrf @method('PUT')
    <div class="glass-card p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="form-label">Nama *</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Telepon *</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-input" required>
                @error('phone')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">NIK</label>
                <input type="text" name="nik" value="{{ old('nik', $customer->nik) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Tipe *</label>
                <select name="customer_type" class="form-select" required>
                    <option value="individu" {{ old('customer_type', $customer->customer_type) == 'individu' ? 'selected' : '' }}>Individu</option>
                    <option value="perusahaan" {{ old('customer_type', $customer->customer_type) == 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
                </select>
            </div>
            <div>
                <label class="form-label">Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name', $customer->company_name) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Kota</label>
                <input type="text" name="city" value="{{ old('city', $customer->city) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Alamat</label>
                <textarea name="address" rows="2" class="form-input">{{ old('address', $customer->address) }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Update</button>
        <a href="{{ route('customers.show', $customer) }}" class="btn-secondary">Batal</a>
    </div>
</form>
@endsection
