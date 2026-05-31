<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    protected $fillable = [
        'sport_type_id', 'name', 'description', 'location',
        'price_per_hour', 'photo', 'facilities',
        'opening_time', 'closing_time', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_active' => 'boolean',
            'price_per_hour' => 'decimal:2',
        ];
    }

    public function photoUrl(): string
    {
        if ($this->photo) {
            if (str_starts_with($this->photo, 'http')) {
                return $this->photo;
            }

            return asset('storage/'.$this->photo);
        }

        $images = [
            'Lapangan Futsal A' => 'https://images.unsplash.com/photo-1521217078329-f8fc1becab68?w=800&q=80',
            'Lapangan Futsal B' => 'https://images.unsplash.com/photo-1598026878267-1f22ae804eac?w=800&q=80',
            'Lapangan Badminton 1' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800&q=80',
            'Lapangan Badminton 2' => 'https://images.pexels.com/photos/8007082/pexels-photo-8007082.jpeg?auto=compress&cs=tinysrgb&w=800',
            'Mini Soccer Field' => 'https://images.unsplash.com/photo-1499510318569-1a3d67dc3976?w=800&q=80',
            'Lapangan Basket Indoor' => 'https://images.unsplash.com/photo-1574623452334-1e0ac2b3ccb4?w=800&q=80',
            'Lapangan Basket Outdoor' => 'https://images.pexels.com/photos/3383354/pexels-photo-3383354.jpeg?auto=compress&cs=tinysrgb&w=800',
        ];

        return $images[$this->name] ?? 'https://images.unsplash.com/photo-1521217078329-f8fc1becab68?w=800&q=80';
    }

    public function sportType(): BelongsTo
    {
        return $this->belongsTo(SportType::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
