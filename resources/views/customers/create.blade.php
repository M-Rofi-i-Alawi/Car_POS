@extends('layouts.app')
@section('title', 'Tambah Pelanggan')
@section('page-title', 'Tambah Pelanggan')
@section('page-subtitle', 'Tambahkan data pelanggan baru')

@section('content')
<form action="{{ route('customers.store') }}" method="POST" class="max-w-2xl space-y-6">
    @csrf
    <div class="glass-card p-6">
        <h3 class="text-sm font-semibold text-white mb-4">Data Pelanggan</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                @error('name')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Telepon *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-input" required>
                @error('phone')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">NIK (KTP)</label>
                <input type="text" name="nik" value="{{ old('nik') }}" class="form-input" maxlength="20">
            </div>
            <div>
                <label class="form-label">Tipe Pelanggan *</label>
                <select name="customer_type" class="form-select" required x-data="{ type: '{{ old('customer_type', 'individu') }}' }" x-model="type">
                    <option value="individu">Individu</option>
                    <option value="perusahaan">Perusahaan</option>
                </select>
            </div>
            <div>
                <label class="form-label">Nama Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Kota</label>
                <input type="text" name="city" value="{{ old('city') }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Alamat</label>
                <textarea name="address" rows="2" class="form-input">{{ old('address') }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Simpan
        </button>
        <a href="{{ route('customers.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
@endsection
