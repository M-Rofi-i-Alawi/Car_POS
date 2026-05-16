@extends('layouts.app')
@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')
@section('page-subtitle', $transaction->invoice_number)

@section('content')
<form action="{{ route('transactions.update', $transaction) }}" method="POST" class="max-w-2xl space-y-6">
    @csrf @method('PUT')
    <div class="glass-card p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-cyan-400/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-lg font-bold text-cyan-400 font-mono">{{ $transaction->invoice_number }}</p>
                <p class="text-xs text-gray-500">{{ $transaction->vehicle->brand->name ?? '' }} {{ $transaction->vehicle->model ?? '' }} • {{ $transaction->customer->name ?? '' }}</p>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="form-label">Status Pembayaran *</label>
                <select name="payment_status" class="form-select" required>
                    <option value="lunas" {{ old('payment_status', $transaction->payment_status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="dp" {{ old('payment_status', $transaction->payment_status) == 'dp' ? 'selected' : '' }}>DP</option>
                    <option value="cicilan" {{ old('payment_status', $transaction->payment_status) == 'cicilan' ? 'selected' : '' }}>Cicilan</option>
                </select>
            </div>
            <div>
                <label class="form-label">Jumlah Dibayar *</label>
                <input type="number" name="amount_paid" value="{{ old('amount_paid', $transaction->amount_paid) }}" class="form-input" min="0" required>
                <p class="text-xs text-gray-500 mt-1">Total: Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
            </div>
            <div>
                <label class="form-label">Catatan</label>
                <textarea name="notes" rows="3" class="form-input">{{ old('notes', $transaction->notes) }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Update</button>
        <a href="{{ route('transactions.show', $transaction) }}" class="btn-secondary">Batal</a>
    </div>
</form>
@endsection
