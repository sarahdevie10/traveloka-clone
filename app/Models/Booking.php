<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code', 'customer_name', 'customer_email', 'customer_phone',
        'destination_id', 'package_name', 'total_people', 'travel_date',
        'total_price', 'status', 'notes'
    ];

    protected $casts = [
        'travel_date' => 'date',
        'total_price' => 'integer',
        'total_people' => 'integer',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public static function generateBookingCode()
    {
        return 'TRV-' . strtoupper(uniqid()) . '-' . date('Ymd');
    }
}