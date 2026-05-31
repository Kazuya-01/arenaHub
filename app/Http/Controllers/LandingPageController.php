<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\SportType;

class LandingPageController extends Controller
{
    public function index()
    {
        $sportTypes = SportType::all();
        $popularFields = Field::with('sportType')
            ->where('is_active', true)
            ->withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(6)
            ->get();

        return view('landing', compact('sportTypes', 'popularFields'));
    }
}
