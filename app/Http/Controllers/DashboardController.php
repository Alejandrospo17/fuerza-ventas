<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\Vendor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_lots' => Lot::count(),
            'active_lots' => Lot::where('is_active', true)->count(),
            'total_vendors' => Vendor::count(),
            'last_vendors' => Vendor::with('lot')->latest()->take(5)->get(),
            'last_lots' => Lot::latest()->take(5)->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}
