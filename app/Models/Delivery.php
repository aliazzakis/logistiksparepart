<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'tanggal',
        'depot_id',
        'driver_id',
        'status',
        'catatan',
        'optimal_route',
        'total_jarak',
        'estimasi_waktu',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_jarak' => 'decimal:2',
        'optimal_route' => 'array',
    ];

    public function depot()
    {
        return $this->belongsTo(Depot::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items()
    {
        return $this->hasMany(DeliveryItem::class);
    }

    // Get unique customers in this delivery
    public function getCustomersAttribute()
    {
        return Customer::whereIn('id', $this->items->pluck('customer_id')->unique())->get();
    }

    // Get items grouped by customer
    public function getItemsByCustomerAttribute()
    {
        return $this->items->groupBy('customer_id');
    }

    // Generate unique delivery code
    public static function generateKode(): string
    {
        $date = now()->format('Ymd');
        $lastDelivery = self::whereDate('created_at', now())->latest()->first();
        $sequence = $lastDelivery ? (int) substr($lastDelivery->kode, -4) + 1 : 1;
        return 'DLV-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'in_progress' => 'info',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    // Get total for a specific customer
    public function getTotalForCustomer($customerId)
    {
        return $this->items->where('customer_id', $customerId)->sum(fn($item) => $item->subtotal);
    }
}
