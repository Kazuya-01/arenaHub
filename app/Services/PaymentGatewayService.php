<?php

namespace App\Services;

class PaymentGatewayService
{
    protected array $channels = [
        'virtual_account' => [
            'bca' => ['name' => 'BCA Virtual Account', 'icon' => '🏦'],
            'mandiri' => ['name' => 'Mandiri Virtual Account', 'icon' => '🏦'],
            'bri' => ['name' => 'BRI Virtual Account', 'icon' => '🏦'],
            'bni' => ['name' => 'BNI Virtual Account', 'icon' => '🏦'],
        ],
        'qris' => [
            'qris' => ['name' => 'QRIS (QR Code)', 'icon' => '📱'],
        ],
        'ewallet' => [
            'gopay' => ['name' => 'GoPay', 'icon' => '💚'],
            'ovo' => ['name' => 'OVO', 'icon' => '💜'],
            'dana' => ['name' => 'DANA', 'icon' => '💙'],
            'shopeepay' => ['name' => 'ShopeePay', 'icon' => '🧡'],
        ],
        'midtrans' => [
            'midtrans' => ['name' => 'Midtrans (VA/QRIS/E-Wallet/Kartu Kredit)', 'icon' => '🔒'],
        ],
        'manual' => [
            'manual' => ['name' => 'Transfer Manual', 'icon' => '💳'],
        ],
    ];

    public function getChannels(): array
    {
        return $this->channels;
    }

    public function createPayment(float $amount, string $channel, ?string $bank = null): array
    {
        $vaNumber = null;
        $qrisImage = null;
        $expiredAt = now()->addHours(24);

        if ($channel === 'virtual_account' && $bank) {
            $vaNumber = $bank.substr(str_replace([' ', '-', '.'], '', microtime()), -12);
            $vaNumber = strtoupper($vaNumber);
        }

        if ($channel === 'qris') {
            $qrisImage = 'data:image/png;base64,'.base64_encode(
                'QRIS:'.$amount.':'.uniqid()
            );
        }

        return [
            'order_id' => 'INV-'.strtoupper(uniqid()),
            'amount' => $amount,
            'channel' => $channel,
            'bank' => $bank,
            'va_number' => $vaNumber,
            'qris_image' => $qrisImage,
            'expired_at' => $expiredAt,
            'status' => 'pending',
        ];
    }

    public static function generateVaNumber(string $bank): string
    {
        $prefixes = ['BCA' => '880', 'MANDIRI' => '886', 'BRI' => '888', 'BNI' => '889'];
        $prefix = $prefixes[strtoupper($bank)] ?? '880';
        $random = str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);

        return $prefix.$random;
    }
}
