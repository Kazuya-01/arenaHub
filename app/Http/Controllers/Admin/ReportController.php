<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('user', 'field.sportType');

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sport_type_id')) {
            $query->whereHas('field', function ($q) use ($request) {
                $q->where('sport_type_id', $request->sport_type_id);
            });
        }

        if ($request->filled('field_id')) {
            $query->where('field_id', $request->field_id);
        }

        $bookings = $query->latest()->get();
        $totalRevenue = $bookings->where('payment_status', 'paid')->sum('total_price');

        return view('admin.reports.index', compact('bookings', 'totalRevenue'));
    }

    public function exportPdf(Request $request)
    {
        $query = Booking::with('user', 'field.sportType');

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('bookings'));

        return $pdf->download('laporan-booking-'.now()->format('Y-m-d').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Booking::with('user', 'field.sportType');

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->get();

        $data = $bookings->map(function ($b) {
            return [
                'Kode Booking' => $b->booking_code,
                'User' => $b->user->name,
                'Lapangan' => $b->field->name,
                'Tanggal' => $b->booking_date->format('Y-m-d'),
                'Jam' => $b->start_time.' - '.$b->end_time,
                'Durasi' => $b->duration.' jam',
                'Total Harga' => $b->total_price,
                'Status Booking' => $b->status,
                'Status Pembayaran' => $b->payment_status,
            ];
        });

        return (new FastExcel($data))->download('laporan-booking-'.now()->format('Y-m-d').'.xlsx');
    }
}
