<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\MidtransService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaymentController extends Controller
{
    public function pay(Booking $booking)
    {
        if ($booking->user_id !== Auth::id() || $booking->payment_status !== 'unpaid') {
            abort(403);
        }

        $midtrans = new MidtransService;
        $orderId = 'AH-'.$booking->booking_code.'-'.time();

        $snapToken = $midtrans->createSnapToken([
            'order_id' => $orderId,
            'amount' => $booking->total_price,
            'customer_name' => Auth::user()->name,
            'customer_email' => Auth::user()->email,
            'customer_phone' => Auth::user()->phone ?? '',
        ]);

        if (! $snapToken) {
            return redirect()->route('user.bookings.show', $booking)
                ->with('error', 'Gagal terhubung ke Midtrans. Silakan coba lagi.');
        }

        $booking->load('field');

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'status' => 'pending',
            'gateway' => 'midtrans',
            'gateway_data' => [
                'order_id' => $orderId,
                'amount' => $booking->total_price,
                'snap_token' => $snapToken,
                'status' => 'pending',
            ],
        ]);

        $booking->update(['payment_status' => 'waiting_confirmation']);

        return view('user.payments.midtrans', compact('booking', 'payment'))->with('snapToken', $snapToken);
    }

    public function midtransFinish(Request $request, Booking $booking, Payment $payment)
    {
        if ($booking->user_id !== Auth::id() || $payment->booking_id !== $booking->id) {
            abort(403);
        }

        $payment->update([
            'status' => 'valid',
            'confirmed_at' => Carbon::now(),
        ]);

        $booking->load('user', 'field');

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

        return redirect()->route('user.bookings.show', $booking)
            ->with('success', 'Pembayaran berhasil! QR Code booking telah tersedia.');
    }

    public function notification(Request $request)
    {
        $midtrans = new MidtransService;
        $orderId = $request->input('order_id');
        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');

        if (! $orderId || ! $transactionStatus) {
            return response()->json(['error' => 'Invalid notification'], 400);
        }

        $status = MidtransService::mapStatus($transactionStatus);

        if ($fraudStatus === 'challenge') {
            $status = 'pending';
        }

        $payment = Payment::where('gateway_data->order_id', $orderId)->first();

        if (! $payment) {
            return response()->json(['error' => 'Payment not found'], 404);
        }

        $payment->update(['status' => $status]);

        $booking = $payment->booking;

        if ($status === 'valid') {
            $booking->load('user', 'field');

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
        } elseif (in_array($status, ['invalid', 'deny', 'cancel', 'expire', 'failure'])) {
            $booking->update(['payment_status' => 'failed']);
        }

        return response()->json(['ok' => true]);
    }
}
