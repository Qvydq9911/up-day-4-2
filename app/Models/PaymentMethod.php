<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'title',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
