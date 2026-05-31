<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MidtransService
{
    protected string $serverKey;

    protected string $snapUrl;

    protected string $apiUrl;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $isProduction = config('services.midtrans.is_production', false);
        $this->snapUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
        $this->apiUrl = $isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    public function createSnapToken(array $params): ?string
    {
        if (empty($this->serverKey)) {
            return null;
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $params['order_id'],
                'gross_amount' => (int) $params['amount'],
            ],
            'credit_card' => ['secure' => true],
            'customer_details' => [
                'first_name' => $params['customer_name'] ?? 'Customer',
                'email' => $params['customer_email'] ?? '',
                'phone' => $params['customer_phone'] ?? '',
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
            ->post($this->snapUrl, $payload);

        if ($response->successful()) {
            return $response->json('token');
        }

        return null;
    }

    public function getTransactionStatus(string $orderId): ?array
    {
        if (empty($this->serverKey)) {
            return null;
        }

        $response = Http::withBasicAuth($this->serverKey, '')
            ->withHeaders(['Accept' => 'application/json'])
            ->get($this->apiUrl.'/'.$orderId.'/status');

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    public static function mapStatus(string $midtransStatus): string
    {
        return match ($midtransStatus) {
            'settlement', 'capture' => 'valid',
            'pending', 'authorize' => 'pending',
            'deny', 'cancel', 'expire', 'failure' => 'invalid',
            default => 'pending',
        };
    }
}
