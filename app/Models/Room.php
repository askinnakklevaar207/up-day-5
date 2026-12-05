<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'name',
        'type',
        'capacity',
        'price_per_hour',
        'description'
    ];

    public function bookings(): HasMany {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany {
        return $this->hasMany(Review::class);
    }
    
    
}
