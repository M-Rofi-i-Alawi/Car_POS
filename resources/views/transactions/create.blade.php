@extends('layouts.app')
@section('title', 'Buat Transaksi')
@section('page-title', 'Buat Transaksi Baru')
@section('page-subtitle', 'Point of Sale — Penjualan Kendaraan')

@section('content')
<form action="{{ route('transactions.store') }}" method="POST" x-data="posForm()" @submit.prevent="submitForm($event)">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Vehicle & Customer Selection -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Vehicle Selection -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-semibold text-white mb-4">Pilih Kendaraan</h3>
                <select name="vehicle_id" x-model="selectedVehicleId" @change="onVehicleChange($event)" class="form-select" required>
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach($vehicles as $v)
                    <option value="{{ $v->id }}" data-price="{{ $v->selling_price }}" data-name="{{ $v->brand->name }} {{ $v->model }} {{ $v->variant }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>
                        {{ $v->brand->name }} {{ $v->model }} {{ $v->variant }} ({{ $v->year }}) — Rp {{ number_format($v->selling_price, 0, ',', '.') }}
                    </option>
                    @endforeach
                </select>

                <!-- 3D Preview of Selected Vehicle -->
                <div x-show="selectedVehicleId" x-transition class="mt-4">
                    <div id="pos-3d-viewer" class="viewer-3d" style="height: 280px;">
                        <div class="absolute inset-0 flex items-center justify-center" id="pos-viewer-loading">
                            <div class="w-10 h-10 border-2 border-cyan-400/30 border-t-cyan-400 rounded-full animate-spin"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Selection -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-semibold text-white mb-4">Pilih Pelanggan</h3>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                    @endforeach
                </select>
                <a href="{{ route('customers.create') }}" class="text-xs text-cyan-400 hover:underline mt-2 inline-block">+ Tambah Pelanggan Baru</a>
            </div>

            <!-- Additional Items -->
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-white">Item Tambahan (Opsional)</h3>
                    <button type="button" @click="addItem()" class="text-xs text-cyan-400 hover:underline">+ Tambah Item</button>
                </div>
                <template x-for="(item, index) in additionalItems" :key="index">
                    <div class="flex gap-3 mb-2 items-center">
                        <input type="text" :name="'additional_items['+index+'][name]'" x-model="item.name" class="form-input flex-1 text-sm" placeholder="Nama item (coating, kaca film...)">
                        <input type="number" :name="'additional_items['+index+'][price]'" x-model="item.price" @input="calculate()" class="form-input w-40 text-sm" placeholder="Harga" min="0">
                        <button type="button" @click="removeItem(index)" class="text-red-400 hover:text-red-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
            </div>

            <!-- Notes -->
            <div class="glass-card p-5">
                <label class="form-label">Catatan</label>
                <textarea name="notes" rows="2" class="form-input" placeholder="Catatan tambahan..."></textarea>
            </div>
        </div>

        <!-- Right: Payment Summary -->
        <div class="space-y-6">
            <div class="glass-card p-5 sticky top-20">
                <h3 class="text-sm font-semibold text-white mb-4">Ringkasan Pembayaran</h3>

                <div class="space-y-3 mb-5">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Harga Kendaraan</span>
                        <span class="text-white font-semibold" x-text="formatRp(vehiclePrice)"></span>
                    </div>
                    <template x-for="(item, i) in additionalItems" :key="i">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400" x-text="item.name || 'Item tambahan'"></span>
                            <span class="text-white" x-text="formatRp(item.price || 0)"></span>
                        </div>
                    </template>
                    <div class="border-t border-white/10 pt-3">
                        <label class="form-label">Diskon</label>
                        <input type="number" name="discount_amount" x-model="discount" @input="calculate()" class="form-input" min="0" value="0">
                    </div>
                    <div>
                        <label class="form-label">Pajak (PPN 11%)</label>
                        <input type="number" name="tax_amount" x-model="tax" class="form-input" readonly>
                    </div>
                    <div>
                        <label class="form-label">Biaya Admin</label>
                        <input type="number" name="admin_fee" x-model="adminFee" @input="calculate()" class="form-input" min="0" value="0">
                    </div>
                </div>

                <div class="border-t border-white/10 pt-4 mb-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold text-gray-300">TOTAL</span>
                        <span class="text-2xl font-bold text-emerald-400" x-text="formatRp(total)"></span>
                    </div>
                </div>

                <input type="hidden" name="vehicle_price" :value="vehiclePrice">
                <input type="hidden" name="total_amount" :value="total">

                <div class="space-y-3">
                    <div>
                        <label class="form-label">Metode Pembayaran *</label>
                        <select name="payment_method" x-model="paymentMethod" class="form-select" required>
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="kredit">Kredit / Cicilan</option>
                        </select>
                    </div>

                    <template x-if="paymentMethod === 'kredit'">
                        <div class="space-y-3">
                            <div>
                                <label class="form-label">Finance Provider</label>
                                <select name="credit_provider" class="form-select">
                                    <option value="">Pilih Provider</option>
                                    <option value="BCA Finance">BCA Finance</option>
                                    <option value="Adira Finance">Adira Finance</option>
                                    <option value="Toyota Astra Finance">Toyota Astra Finance</option>
                                    <option value="Mandiri Tunas Finance">Mandiri Tunas Finance</option>
                                    <option value="ACC (Astra Credit)">ACC (Astra Credit)</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Tenor (bulan)</label>
                                <select name="credit_tenor_months" class="form-select">
                                    @foreach([12, 24, 36, 48, 60] as $t)
                                    <option value="{{ $t }}">{{ $t }} bulan</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Uang Muka (DP)</label>
                                <input type="number" name="down_payment" x-model="downPayment" class="form-input" min="0">
                            </div>
                        </div>
                    </template>

                    <div>
                        <label class="form-label">Jumlah Dibayar *</label>
                        <input type="number" name="amount_paid" x-model="amountPaid" class="form-input" min="0" required>
                    </div>

                    <template x-if="paymentMethod === 'cash' && amountPaid > total">
                        <div class="glass-card p-3 border-emerald-400/30">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-400">Kembalian</span>
                                <span class="text-sm font-bold text-emerald-400" x-text="formatRp(amountPaid - total)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <button type="submit" class="btn-primary w-full justify-center mt-5 py-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Proses Transaksi
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function posForm() {
    return {
        selectedVehicleId: '{{ request("vehicle_id") }}',
        vehiclePrice: 0,
        discount: 0,
        tax: 0,
        adminFee: 0,
        total: 0,
        paymentMethod: 'cash',
        amountPaid: 0,
        downPayment: 0,
        additionalItems: [],

        init() {
            // If vehicle is pre-selected
            const sel = this.$el.querySelector('select[name="vehicle_id"]');
            if (sel && sel.value) {
                const opt = sel.selectedOptions[0];
                if (opt) {
                    this.vehiclePrice = parseFloat(opt.dataset.price) || 0;
                    this.calculate();
                }
            }
        },

        onVehicleChange(e) {
            const opt = e.target.selectedOptions[0];
            this.vehiclePrice = parseFloat(opt?.dataset?.price) || 0;
            this.calculate();
        },

        addItem() {
            this.additionalItems.push({ name: '', price: 0 });
        },

        removeItem(index) {
            this.additionalItems.splice(index, 1);
            this.calculate();
        },

        calculate() {
            const itemsTotal = this.additionalItems.reduce((sum, item) => sum + (parseFloat(item.price) || 0), 0);
            const subtotal = this.vehiclePrice + itemsTotal - (parseFloat(this.discount) || 0);
            this.tax = Math.round(subtotal * 0.11);
            this.total = subtotal + this.tax + (parseFloat(this.adminFee) || 0);
        },

        formatRp(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
        },

        submitForm(e) {
            e.target.submit();
        }
    };
}
</script>
@endpush

