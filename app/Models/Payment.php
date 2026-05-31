<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'sender_name', 'sender_bank',
        'amount', 'payment_proof', 'status',
        'admin_notes', 'confirmed_at',
        'gateway', 'gateway_data',
    ];

    protected function casts(): array
    {
        return [
            'confirmed_at' => 'datetime',
            'gateway_data' => 'array',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
