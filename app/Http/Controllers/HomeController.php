<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CarNew;

class HomeController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('carsNew')->orderByDesc('cars_new_count')->get();

        return view('home', compact('brands'));
    }
}
