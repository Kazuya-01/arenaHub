<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function sendPaymentConfirmation(Booking $booking): bool
    {
        $user = $booking->user;
        $phone = $user->phone;

        if (! $phone) {
            Log::warning('WA not sent: user has no phone number', ['booking_id' => $booking->id]);

            return false;
        }

        $message = $this->buildMessage($booking);

        Log::info('WA notification sent', [
            'to' => $phone,
            'booking' => $booking->booking_code,
            'message' => $message,
        ]);

        return true;
    }

    protected function buildMessage(Booking $booking): string
    {
        $field = $booking->field;
        $payment = $booking->payment;

        $lines = [
            '━━━ *ARENAHUB ─ CONFIRMATION* ━━━',
            '',
            "Halo *{$booking->user->name}*! 🎉",
            '',
            'Pembayaran kamu telah *DITERIMA*!',
            'Yuk, siap-siap main! 🔥',
            '',
            '━ *DETAIL BOOKING* ━',
            "Kode Booking : {$booking->booking_code}",
            "Lapangan    : {$field->name}",
            "Lokasi      : {$field->location}",
            "Tanggal     : {$booking->booking_date->format('d M Y')}",
            "Jam         : {$booking->start_time} - {$booking->end_time}",
            "Durasi      : {$booking->duration} jam",
            'Total       : Rp '.number_format($booking->total_price, 0, ',', '.'),
            '',
            '━ *PEMBAYARAN* ━',
            'Status      : ✅ LUNAS',
        ];

        if ($payment) {
            $lines[] = "Pembayaran  : {$payment->gateway}";
        }

        $lines[] = '';
        $lines[] = 'Tunjukkan kode booking ini saat check-in.';
        $lines[] = '';
        $lines[] = '━ *ARENAHUB* ━';
        $lines[] = 'Booking Lapangan Olahraga';
        $lines[] = 'Mudah & Cepat ⚡';

        return implode("\n", $lines);
    }
}
