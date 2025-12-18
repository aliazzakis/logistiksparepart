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
        'origin_id',
        'destination_id',
        'driver_id',
        'status',
        'catatan',
        'total_jarak',
        'estimasi_waktu',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_jarak' => 'decimal:2',
    ];

    public function origin()
    {
        return $this->belongsTo(Location::class, 'origin_id');
    }

    public function destination()
    {
        return $this->belongsTo(Location::class, 'destination_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items()
    {
        return $this->hasMany(DeliveryItem::class);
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
}
