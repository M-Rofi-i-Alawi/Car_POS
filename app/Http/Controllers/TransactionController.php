<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with(['customer', 'vehicle.brand', 'user'])
            ->when($request->search, function ($q, $s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$s}%"));
            })
            ->when($request->payment_method, fn($q, $m) => $q->where('payment_method', $m))
            ->when($request->payment_status, fn($q, $s) => $q->where('payment_status', $s))
            ->when($request->date_from, fn($q, $d) => $q->whereDate('transaction_date', '>=', $d))
            ->when($request->date_to, fn($q, $d) => $q->whereDate('transaction_date', '<=', $d))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $vehicles = Vehicle::with('brand')->where('status', 'tersedia')->orderBy('model')->get();
        $customers = Customer::orderBy('name')->get();
        return view('transactions.create', compact('vehicles', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'vehicle_price' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'admin_fee' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer,kredit',
            'amount_paid' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'credit_provider' => 'nullable|string|max:100',
            'credit_tenor_months' => 'nullable|integer|min:1',
            'notes' => 'nullable|string',
            'additional_items' => 'nullable|array',
            'additional_items.*.name' => 'required_with:additional_items|string',
            'additional_items.*.price' => 'required_with:additional_items|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

            // Calculate payment status
            $paymentStatus = 'lunas';
            if ($validated['payment_method'] === 'kredit') {
                $paymentStatus = $validated['down_payment'] > 0 ? 'dp' : 'cicilan';
            }

            // Calculate change
            $changeAmount = 0;
            if ($validated['payment_method'] === 'cash') {
                $changeAmount = max(0, $validated['amount_paid'] - $validated['total_amount']);
            }

            $transaction = Transaction::create([
                'invoice_number' => Transaction::generateInvoiceNumber(),
                'user_id' => auth()->id(),
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'vehicle_price' => $validated['vehicle_price'],
                'discount_amount' => $validated['discount_amount'] ?? 0,
                'tax_amount' => $validated['tax_amount'] ?? 0,
                'admin_fee' => $validated['admin_fee'] ?? 0,
                'total_amount' => $validated['total_amount'],
                'down_payment' => $validated['down_payment'] ?? 0,
                'amount_paid' => $validated['amount_paid'],
                'change_amount' => $changeAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
                'credit_provider' => $validated['credit_provider'],
                'credit_tenor_months' => $validated['credit_tenor_months'],
                'notes' => $validated['notes'],
                'transaction_date' => now(),
            ]);

            // Main vehicle item
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'item_type' => 'vehicle',
                'item_name' => $vehicle->full_name,
                'price' => $validated['vehicle_price'],
                'quantity' => 1,
                'subtotal' => $validated['vehicle_price'],
            ]);

            // Additional items (accessories, services)
            if (!empty($validated['additional_items'])) {
                foreach ($validated['additional_items'] as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'item_type' => 'accessory',
                        'item_name' => $item['name'],
                        'price' => $item['price'],
                        'quantity' => 1,
                        'subtotal' => $item['price'],
                    ]);
                }
            }

            // Update vehicle status
            $vehicle->update(['status' => 'terjual']);

            DB::commit();

            return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat transaksi: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'vehicle.brand', 'user', 'items']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load(['customer', 'vehicle.brand', 'items']);
        $customers = Customer::orderBy('name')->get();
        return view('transactions.edit', compact('transaction', 'customers'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:lunas,dp,cicilan',
            'amount_paid' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $changeAmount = 0;
        if ($transaction->payment_method === 'cash') {
            $changeAmount = max(0, $validated['amount_paid'] - $transaction->total_amount);
        }

        $transaction->update([
            'payment_status' => $validated['payment_status'],
            'amount_paid' => $validated['amount_paid'],
            'change_amount' => $changeAmount,
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi berhasil diupdate!');
    }

    public function destroy(Transaction $transaction)
    {
        DB::beginTransaction();
        try {
            // Restore vehicle status
            $transaction->vehicle->update(['status' => 'tersedia']);
            $transaction->items()->delete();
            $transaction->delete();
            DB::commit();

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus transaksi.');
        }
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['customer', 'vehicle.brand', 'user', 'items']);
        return view('transactions.receipt', compact('transaction'));
    }

    public function searchVehicles(Request $request)
    {
        $vehicles = Vehicle::with('brand')
            ->where('status', 'tersedia')
            ->where(function ($q) use ($request) {
                $q->where('model', 'like', "%{$request->q}%")
                  ->orWhere('variant', 'like', "%{$request->q}%")
                  ->orWhereHas('brand', fn($q) => $q->where('name', 'like', "%{$request->q}%"));
            })
            ->take(10)
            ->get();

        return response()->json($vehicles);
    }
}
