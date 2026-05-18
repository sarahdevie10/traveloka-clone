<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'city', 'country', 'price', 'image_url', 'description', 'rating', 'is_popular'
    ];

    protected $casts = [
        'price' => 'integer',
        'rating' => 'integer',
        'is_popular' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getFormattedPriceAttribute()
    {
        return 'IDR ' . number_format($this->price, 0, ',', '.');
    }

    public function getImageUrlAttribute($value)
    {
        if ($value) {
            return asset('storage/' . $value);
        }
        return 'https://picsum.photos/400/300?random=' . $this->id;
    }
}