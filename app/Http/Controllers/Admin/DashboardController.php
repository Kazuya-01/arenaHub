<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFields = Field::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalBookings = Booking::count();
        $totalRevenue = Booking::where('payment_status', 'paid')->sum('total_price');

        $todayBookings = Booking::whereDate('booking_date', today())->count();
        $pendingConfirmations = Booking::where('payment_status', 'waiting_confirmation')->count();

        $mostBookedField = Field::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->first();

        $peakHour = Booking::select(DB::raw("strftime('%H', start_time) as hour"), DB::raw('count(*) as total'))
            ->groupBy('hour')
            ->orderBy('total', 'desc')
            ->first();

        $revenuePerMonth = Booking::where('payment_status', 'paid')
            ->select(DB::raw("strftime('%Y-%m', created_at) as month"), DB::raw('sum(total_price) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $bookingsPerMonth = Booking::select(DB::raw("strftime('%Y-%m', created_at) as month"), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $sportTypeBookings = DB::table('bookings')
            ->join('fields', 'bookings.field_id', '=', 'fields.id')
            ->join('sport_types', 'fields.sport_type_id', '=', 'sport_types.id')
            ->select('sport_types.name', DB::raw('count(*) as total'))
            ->groupBy('sport_types.name')
            ->orderBy('total', 'desc')
            ->get();

        $peakHours = Booking::select(DB::raw("strftime('%H', start_time) as hour"), DB::raw('count(*) as total'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return view('admin.dashboard', compact(
            'totalFields', 'totalUsers', 'totalBookings', 'totalRevenue',
            'todayBookings', 'pendingConfirmations', 'mostBookedField',
            'peakHour', 'revenuePerMonth', 'bookingsPerMonth',
            'sportTypeBookings', 'peakHours'
        ));
    }
}
