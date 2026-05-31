<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function index()
    {
        $approvedBookings = Booking::with('user', 'field')
            ->where('status', 'approved')
            ->where('payment_status', 'paid')
            ->whereDate('booking_date', today())
            ->whereNull('checked_in_at')
            ->get();

        return view('admin.check-ins.index', compact('approvedBookings'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'booking_code' => 'required|string',
        ]);

        $booking = Booking::with('user', 'field')
            ->where('booking_code', $request->booking_code)
            ->first();

        if (! $booking) {
            return back()->withErrors(['booking_code' => 'Kode booking tidak ditemukan.']);
        }

        if ($booking->status !== 'approved') {
            return back()->withErrors(['booking_code' => 'Booking belum disetujui.']);
        }

        if ($booking->payment_status !== 'paid') {
            return back()->withErrors(['booking_code' => 'Pembayaran booking belum valid.']);
        }

        if ($booking->booking_date->format('Y-m-d') !== now()->format('Y-m-d')) {
            return back()->withErrors(['booking_code' => 'Tanggal booking tidak sesuai dengan hari ini.']);
        }

        if ($booking->checked_in_at) {
            return back()->withErrors(['booking_code' => 'Booking sudah pernah check-in.']);
        }

        $booking->update([
            'checked_in_at' => Carbon::now(),
            'status' => 'completed',
        ]);

        return redirect()->route('admin.check-ins.index')
            ->with('success', 'Check-in berhasil untuk booking '.$booking->booking_code);
    }
}
