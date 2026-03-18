<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarNew;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::orderBy('name')->get();
        $query  = CarNew::with('brand');

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        $vehicles = $query->latest()->paginate(12);

        return view('admin.vehicles.index', compact('vehicles', 'brands'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.vehicles.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_id'       => 'required|exists:brands,id',
            'model'          => 'required|string|max:100',
            'year'           => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'fuel_type'      => 'required|in:Essence,Diesel,Hybride,Électrique,GPL',
            'horsepower'     => 'required|integer|min:50',
            'price'          => 'required|numeric|min:1000',
            'description'    => 'nullable|string',
            'consumption'    => 'nullable|numeric',
            'torque'         => 'nullable|integer',
            'transmission'   => 'required|in:Manuelle,Automatique',
            'doors'          => 'nullable|integer',
            'seats'          => 'nullable|integer',
            'trunk_volume'   => 'nullable|integer',
            'color'          => 'nullable|string|max:100',
            'mileage'        => 'nullable|integer',
            'warranty_years' => 'nullable|integer',
            'options'        => 'nullable|array',
            'main_image'     => 'nullable|image|max:2048',
            'gallery.*'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('vehicles', 'public');
        }

        $car = CarNew::create($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $i => $img) {
                CarImage::create([
                    'car_new_id' => $car->id,
                    'path'       => $img->store('vehicles/gallery', 'public'),
                    'order'      => $i,
                ]);
            }
        }

        return redirect()->route('admin.vehicles.index')->with('success', 'Véhicule ajouté.');
    }

    public function edit(CarNew $vehicle)
    {
        $brands = Brand::orderBy('name')->get();
        $vehicle->load('brand', 'images');
        return view('admin.vehicles.edit', compact('vehicle', 'brands'));
    }

    public function update(Request $request, CarNew $vehicle)
    {
        $data = $request->validate([
            'brand_id'       => 'required|exists:brands,id',
            'model'          => 'required|string|max:100',
            'year'           => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'fuel_type'      => 'required|in:Essence,Diesel,Hybride,Électrique,GPL',
            'horsepower'     => 'required|integer|min:50',
            'price'          => 'required|numeric|min:1000',
            'description'    => 'nullable|string',
            'consumption'    => 'nullable|numeric',
            'torque'         => 'nullable|integer',
            'transmission'   => 'required|in:Manuelle,Automatique',
            'doors'          => 'nullable|integer',
            'seats'          => 'nullable|integer',
            'trunk_volume'   => 'nullable|integer',
            'color'          => 'nullable|string|max:100',
            'mileage'        => 'nullable|integer',
            'warranty_years' => 'nullable|integer',
            'options'        => 'nullable|array',
            'main_image'     => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('main_image')) {
            if ($vehicle->main_image) Storage::disk('public')->delete($vehicle->main_image);
            $data['main_image'] = $request->file('main_image')->store('vehicles', 'public');
        }

        $vehicle->update($data);

        return redirect()->route('admin.vehicles.index')->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(CarNew $vehicle)
    {
        if ($vehicle->main_image) Storage::disk('public')->delete($vehicle->main_image);
        $vehicle->images->each(fn($img) => Storage::disk('public')->delete($img->path));
        $vehicle->delete();

        return back()->with('success', 'Véhicule supprimé.');
    }

    // Approve used car listing
    public function approveUsed(\App\Models\CarUsed $carUsed)
    {
        $carUsed->update(['status' => 'approved']);
        return back()->with('success', 'Annonce approuvée.');
    }

    public function rejectUsed(\App\Models\CarUsed $carUsed)
    {
        $carUsed->update(['status' => 'rejected']);
        return back()->with('success', 'Annonce refusée.');
    }
}
