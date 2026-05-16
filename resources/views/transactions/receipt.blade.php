<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $transaction->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; color: #1a1a2e; background: #fff; padding: 40px; max-width: 800px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 3px solid #00d4ff; padding-bottom: 20px; margin-bottom: 30px; }
        .logo h1 { font-size: 24px; color: #0a0e27; margin-bottom: 4px; }
        .logo p { font-size: 11px; color: #666; letter-spacing: 2px; text-transform: uppercase; }
        .invoice-info { text-align: right; }
        .invoice-info h2 { font-size: 28px; color: #00d4ff; margin-bottom: 8px; }
        .invoice-info p { font-size: 12px; color: #666; margin-bottom: 3px; }
        .parties { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .parties > div { width: 48%; }
        .parties h3 { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .parties p { font-size: 13px; margin-bottom: 3px; }
        .parties .name { font-size: 16px; font-weight: 700; color: #0a0e27; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead th { background: #0a0e27; color: #fff; padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody td { padding: 10px 12px; font-size: 13px; border-bottom: 1px solid #eee; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .text-right { text-align: right; }
        .summary { display: flex; justify-content: flex-end; margin-bottom: 30px; }
        .summary-table { width: 300px; }
        .summary-table div { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; }
        .summary-table .total { border-top: 2px solid #0a0e27; padding-top: 10px; margin-top: 5px; font-size: 18px; font-weight: 700; color: #0a0e27; }
        .footer { text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 11px; }
        @media print { body { padding: 20px; } }
        .print-btn { position: fixed; top: 20px; right: 20px; background: #00d4ff; color: #fff; border: none; padding: 10px 24px; border-radius: 8px; font-size: 14px; cursor: pointer; font-weight: 600; }
        .print-btn:hover { background: #00bce6; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ Cetak</button>

    <div class="header">
        <div class="logo">
            <h1>⚡ POS Mobil 3D</h1>
            <p>Automotive Dealership System</p>
        </div>
        <div class="invoice-info">
            <h2>INVOICE</h2>
            <p><strong>{{ $transaction->invoice_number }}</strong></p>
            <p>Tanggal: {{ $transaction->transaction_date ? $transaction->transaction_date->format('d F Y') : '-' }}</p>
            <p>Status: {{ ucfirst($transaction->payment_status) }}</p>
        </div>
    </div>

    <div class="parties">
        <div>
            <h3>Pelanggan</h3>
            <p class="name">{{ $transaction->customer->name ?? '-' }}</p>
            <p>{{ $transaction->customer->phone ?? '' }}</p>
            <p>{{ $transaction->customer->email ?? '' }}</p>
            <p>{{ $transaction->customer->address ?? '' }}</p>
        </div>
        <div>
            <h3>Sales</h3>
            <p class="name">{{ $transaction->user->name ?? '-' }}</p>
            <p>Metode: {{ ucfirst($transaction->payment_method) }}</p>
            @if($transaction->credit_provider)
            <p>Finance: {{ $transaction->credit_provider }}</p>
            @endif
            @if($transaction->credit_tenor_months)
            <p>Tenor: {{ $transaction->credit_tenor_months }} bulan</p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Item</th>
                <th>Tipe</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $item->item_name }}</strong></td>
                <td>{{ ucfirst($item->item_type) }}</td>
                <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <div class="summary-table">
            <div><span>Subtotal</span><span>Rp {{ number_format($transaction->vehicle_price, 0, ',', '.') }}</span></div>
            @if($transaction->discount_amount > 0)
            <div><span>Diskon</span><span style="color: #e53e3e;">-Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span></div>
            @endif
            @if($transaction->tax_amount > 0)
            <div><span>Pajak</span><span>Rp {{ number_format($transaction->tax_amount, 0, ',', '.') }}</span></div>
            @endif
            @if($transaction->admin_fee > 0)
            <div><span>Biaya Admin</span><span>Rp {{ number_format($transaction->admin_fee, 0, ',', '.') }}</span></div>
            @endif
            <div class="total"><span>TOTAL</span><span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span></div>
            <div><span>Dibayar</span><span>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span></div>
            @if($transaction->change_amount > 0)
            <div><span>Kembalian</span><span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span></div>
            @endif
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda!</p>
        <p style="margin-top: 5px;">POS Mobil 3D — Automotive Dealership System</p>
    </div>
</body>
</html>
