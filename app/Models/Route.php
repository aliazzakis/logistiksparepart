<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'origin_type',
        'origin_id',
        'destination_type',
        'destination_id',
        'jarak_km',
        'waktu_tempuh_menit',
    ];

    protected $casts = [
        'jarak_km' => 'decimal:2',
    ];

    // Get origin (depot or customer_address)
    public function getOriginAttribute()
    {
        if ($this->origin_type === 'depot') {
            return Depot::find($this->origin_id);
        }
        return CustomerAddress::find($this->origin_id);
    }

    // Get destination
    public function getDestinationAttribute()
    {
        if ($this->destination_type === 'depot') {
            return Depot::find($this->destination_id);
        }
        return CustomerAddress::find($this->destination_id);
    }
}
