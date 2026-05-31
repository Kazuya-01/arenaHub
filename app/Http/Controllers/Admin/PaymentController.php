<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.user', 'booking.field')
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('booking.user', 'booking.field');

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment)
    {
        $payment->update([
            'status' => 'valid',
            'confirmed_at' => Carbon::now(),
        ]);

        $booking = $payment->booking;

        $qrData = json_encode([
            'booking_code' => $booking->booking_code,
            'user' => $booking->user->name,
            'field' => $booking->field->name,
            'date' => $booking->booking_date->format('Y-m-d'),
            'time' => $booking->start_time.' - '.$booking->end_time,
            'payment_status' => 'paid',
        ]);

        $qrCode = base64_encode(QrCode::format('svg')->size(300)->generate($qrData));

        $booking->update([
            'status' => 'approved',
            'payment_status' => 'paid',
            'qr_code' => $qrCode,
        ]);

        $wa = new WhatsAppService;
        $wa->sendPaymentConfirmation($booking);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil disetujui. QR Code booking telah dibuat. Notifikasi WA telah dikirim.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        $payment->update([
            'status' => 'invalid',
            'admin_notes' => $request->admin_notes,
            'confirmed_at' => Carbon::now(),
        ]);

        $payment->booking->update([
            'payment_status' => 'failed',
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran ditolak.');
    }
}
