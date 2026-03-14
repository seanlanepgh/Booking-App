<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
     use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * A client can have many bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
