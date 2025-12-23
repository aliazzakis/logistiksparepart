<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'telepon', 'email', 'alamat'];

    public function spareparts()
    {
        return $this->hasMany(Sparepart::class);
    }
}
