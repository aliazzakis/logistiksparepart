<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryItem extends Model
{
    use HasFactory;

    protected $fillable = ['delivery_id', 'customer_id', 'sparepart_id', 'qty', 'harga_satuan'];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }

    // Subtotal for this item
    public function getSubtotalAttribute()
    {
        return $this->qty * $this->harga_satuan;
    }
}
