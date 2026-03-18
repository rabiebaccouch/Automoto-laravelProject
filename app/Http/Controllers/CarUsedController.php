<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CarUsed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CarUsedController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::orderBy('name')->get();
        $query  = CarUsed::with(['brand', 'user'])->where('status', 'approved');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('model', 'like', '%' . $request->search . '%')
                  ->orWhereHas('brand', fn($b) => $b->where('name', 'like', '%' . $request->search . '%'));
            });
        }
        if ($request->filled('brand'))  $query->where('brand_id', $request->brand);
        if ($request->filled('budget')) $query->where('price', '<=', $request->budget);

        $listings = $query->latest()->paginate(9);

        return view('occasions.index', compact('listings', 'brands'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        return view('occasions.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_id'    => 'required|exists:brands,id',
            'model'       => 'required|string|max:100',
            'year'        => 'required|integer|min:1990|max:' . date('Y'),
            'mileage'     => 'required|integer|min:0',
            'price'       => 'required|numeric|min:500',
            'fuel_type'   => 'required|in:Essence,Diesel,Hybride,Électrique,GPL',
            'description' => 'nullable|string|max:2000',
            'city'        => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:20',
            'seller_name' => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['main_image'] = $request->file('image')->store('occasions', 'public');
        }

        $data['user_id'] = Auth::id();
        $data['status']  = 'pending';

        CarUsed::create($data);

        return redirect()->route('occasions.index')
            ->with('success', 'Votre annonce a été soumise et sera publiée après validation.');
    }

    public function destroy(CarUsed $carUsed)
    {
        abort_unless(Auth::id() === $carUsed->user_id || Auth::user()->isAdmin(), 403);

        if ($carUsed->main_image) {
            Storage::disk('public')->delete($carUsed->main_image);
        }
        $carUsed->delete();

        return back()->with('success', 'Annonce supprimée.');
    }
}
