<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'latitude',
        'longitude',
        'tipe',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Routes where this location is the origin
    public function outgoingRoutes()
    {
        return $this->hasMany(Route::class, 'origin_id');
    }

    // Routes where this location is the destination
    public function incomingRoutes()
    {
        return $this->hasMany(Route::class, 'destination_id');
    }

    // Deliveries originating from this location
    public function outgoingDeliveries()
    {
        return $this->hasMany(Delivery::class, 'origin_id');
    }

    // Deliveries destined to this location
    public function incomingDeliveries()
    {
        return $this->hasMany(Delivery::class, 'destination_id');
    }

    public function isDepot(): bool
    {
        return $this->tipe === 'depot';
    }
}
