<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Field $field)
    {
        $field->load('sportType');

        return view('user.bookings.create', compact('field'));
    }

    public function store(Request $request, Field $field)
    {
        $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:1',
        ]);

        $startTime = $request->start_time;
        $duration = (int) $request->duration;
        $endTime = date('H:i', strtotime($startTime) + ($duration * 3600));

        $opening = $field->opening_time;
        $closing = $field->closing_time;

        if ($startTime < $opening || $endTime > $closing) {
            return back()->withErrors(['start_time' => 'Jam booking harus sesuai jam operasional lapangan ('.$opening.' - '.$closing.').']);
        }

        if ($startTime >= $endTime) {
            return back()->withErrors(['start_time' => 'Jam selesai harus lebih besar dari jam mulai.']);
        }

        if ($request->booking_date === now()->format('Y-m-d') && $startTime <= now()->format('H:i')) {
            return back()->withErrors(['start_time' => 'Waktu sudah terlewat. Silakan pilih jam yang belum berlalu.']);
        }

        $conflict = Booking::where('field_id', $field->id)
            ->where('booking_date', $request->booking_date)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q2) use ($startTime, $endTime) {
                        $q2->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'Jam tersebut sudah dibooking oleh pengguna lain. Silakan pilih jam lain.']);
        }

        $totalPrice = $field->price_per_hour * $duration;
        $bookingCode = 'AH-'.strtoupper(Str::random(8));

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'field_id' => $field->id,
            'booking_code' => $bookingCode,
            'booking_date' => $request->booking_date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration' => $duration,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('user.payments.pay', $booking);
    }

    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->with('field.sportType')
            ->latest()
            ->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->load('field.sportType', 'payment');

        return view('user.bookings.show', compact('booking'));
    }

    public function getAvailableSlots(Request $request, Field $field)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $date = $request->date;
        $opening = strtotime($field->opening_time);
        $closing = strtotime($field->closing_time);

        $bookedSlots = Booking::where('field_id', $field->id)
            ->where('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->get(['start_time', 'end_time']);

        $slots = [];
        $current = $opening;

        while ($current < $closing) {
            $slotStart = date('H:i', $current);
            $slotEnd = date('H:i', $current + 3600);

            $isBooked = $bookedSlots->contains(function ($b) use ($slotStart, $slotEnd) {
                return $b->start_time < $slotEnd && $b->end_time > $slotStart;
            });

            $isPast = ! $isBooked && $date === now()->format('Y-m-d') && $slotStart <= now()->format('H:i');
            if ($isPast) {
                $isBooked = true;
            }

            $bookingsCount = Booking::where('field_id', $field->id)
                ->where('booking_date', $date)
                ->where('status', '!=', 'cancelled')
                ->where(function ($q) use ($slotStart, $slotEnd) {
                    $q->whereBetween('start_time', [$slotStart, $slotEnd])
                        ->orWhereBetween('end_time', [$slotStart, $slotEnd])
                        ->orWhere(function ($q2) use ($slotStart, $slotEnd) {
                            $q2->where('start_time', '<=', $slotStart)
                                ->where('end_time', '>=', $slotEnd);
                        });
                })
                ->count();

            $busyPercentage = $bookingsCount > 0 ? min(($bookingsCount / 3) * 100, 100) : 0;
            $recommendationScore = $isBooked ? 0 : max(0, 100 - $busyPercentage);

            $slots[] = [
                'time' => $slotStart.'-'.$slotEnd,
                'start' => $slotStart,
                'end' => $slotEnd,
                'is_booked' => $isBooked,
                'recommendation_score' => round($recommendationScore),
                'label' => $isPast ? 'Sudah Terlewat' :
                          ($recommendationScore >= 80 ? 'Sangat Direkomendasikan' :
                          ($recommendationScore >= 50 ? 'Direkomendasikan' :
                          ($recommendationScore > 0 ? 'Tersedia' : 'Jam Ramai'))),
            ];

            $current += 3600;
        }

        return response()->json(['slots' => $slots]);
    }
}
