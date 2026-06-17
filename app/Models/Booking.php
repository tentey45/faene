<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'booking_date',
        'booking_time',
        'number_of_people',
        'special_request',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
