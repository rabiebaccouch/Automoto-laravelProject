<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarNew;
use App\Models\CarUsed;
use App\Models\User;
use App\Models\ForumTopic;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'brands'   => Brand::count(),
            'vehicles' => CarNew::count(),
            'clients'  => User::where('role', 'client')->count(),
            'listings' => CarUsed::where('status', 'approved')->count(),
        ];

        $recent = CarNew::with('brand')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
