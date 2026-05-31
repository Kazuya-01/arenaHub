<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bookings = $user->bookings()->with('field.sportType')->latest()->take(5)->get();

        $totalBookings = $user->bookings()->count();
        $activeBookings = $user->bookings()->where('status', 'approved')->count();
        $pendingPayments = $user->bookings()->where('payment_status', 'unpaid')->count();
        $completedBookings = $user->bookings()->where('status', 'completed')->count();

        return view('user.dashboard', compact(
            'bookings', 'totalBookings', 'activeBookings',
            'pendingPayments', 'completedBookings'
        ));
    }
}
