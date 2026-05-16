<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::withCount('transactions')
            ->when($request->search, fn($q, $s) => $q->search($s))
            ->when($request->type, fn($q, $t) => $q->where('customer_type', $t))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:customers',
            'email' => 'nullable|email|max:255',
            'nik' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'customer_type' => 'required|in:individu,perusahaan',
            'company_name' => 'nullable|required_if:customer_type,perusahaan|string|max:255',
        ]);

        Customer::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'customer' => Customer::latest()->first()]);
        }

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function show(Customer $customer)
    {
        $customer->load(['transactions' => fn($q) => $q->with(['vehicle.brand'])->latest()->take(10)]);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:customers,phone,' . $customer->id,
            'email' => 'nullable|email|max:255',
            'nik' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'customer_type' => 'required|in:individu,perusahaan',
            'company_name' => 'nullable|string|max:255',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.show', $customer)->with('success', 'Pelanggan berhasil diupdate!');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->transactions()->count() > 0) {
            return redirect()->route('customers.index')->with('error', 'Pelanggan masih memiliki transaksi!');
        }

        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus!');
    }

    public function search(Request $request)
    {
        $customers = Customer::search($request->q)->take(10)->get();
        return response()->json($customers);
    }
}
