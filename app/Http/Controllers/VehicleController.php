<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::with(['brand', 'images'])
            ->filter($request->only(['brand', 'body_type', 'condition', 'status', 'search']))
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $bodyTypes = ['SUV', 'Sedan', 'MPV', 'Hatchback', 'Pickup', 'Crossover'];

        return view('vehicles.index', compact('vehicles', 'brands', 'bodyTypes'));
    }

    public function create()
    {
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        return view('vehicles.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model' => 'required|string|max:100',
            'variant' => 'nullable|string|max:50',
            'year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'body_type' => 'required|string|max:50',
            'fuel_type' => 'required|string|max:30',
            'transmission' => 'required|string|max:30',
            'engine_cc' => 'nullable|integer',
            'color' => 'required|string|max:50',
            'plate_number' => 'nullable|string|max:20|unique:vehicles',
            'chassis_number' => 'required|string|max:50|unique:vehicles',
            'engine_number' => 'required|string|max:50|unique:vehicles',
            'condition' => 'required|in:baru,bekas',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mileage_km' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:5120',
            'images.*' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_path'] = $request->file('thumbnail')->store('vehicles/thumbnails', 'public');
        }

        $vehicle = Vehicle::create($validated);

        // Handle multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('vehicles/gallery', 'public');
                VehicleImage::create([
                    'vehicle_id' => $vehicle->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['brand', 'images', 'transactions.customer']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $vehicle->load('images');
        return view('vehicles.edit', compact('vehicle', 'brands'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model' => 'required|string|max:100',
            'variant' => 'nullable|string|max:50',
            'year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'body_type' => 'required|string|max:50',
            'fuel_type' => 'required|string|max:30',
            'transmission' => 'required|string|max:30',
            'engine_cc' => 'nullable|integer',
            'color' => 'required|string|max:50',
            'plate_number' => 'nullable|string|max:20|unique:vehicles,plate_number,' . $vehicle->id,
            'chassis_number' => 'required|string|max:50|unique:vehicles,chassis_number,' . $vehicle->id,
            'engine_number' => 'required|string|max:50|unique:vehicles,engine_number,' . $vehicle->id,
            'condition' => 'required|in:baru,bekas',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mileage_km' => 'nullable|integer|min:0',
            'status' => 'required|in:tersedia,booking,terjual,servis',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($vehicle->thumbnail_path) {
                Storage::disk('public')->delete($vehicle->thumbnail_path);
            }
            $validated['thumbnail_path'] = $request->file('thumbnail')->store('vehicles/thumbnails', 'public');
        }

        $vehicle->update($validated);

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Kendaraan berhasil diupdate!');
    }

    public function destroy(Vehicle $vehicle)
    {
        // Delete associated images
        foreach ($vehicle->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        if ($vehicle->thumbnail_path) {
            Storage::disk('public')->delete($vehicle->thumbnail_path);
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil dihapus!');
    }
}
