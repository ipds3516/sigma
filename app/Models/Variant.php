<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Variant extends Model
{
    use HasFactory;

    protected $fillable = [
        'sp2kp_variant_id',
        'nama',
        'kode',
        'komoditas',
        'satuan',
        'icon_path',
        'is_public',
        'is_active',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function dailyPrices(): HasMany
    {
        return $this->hasMany(DailyPrice::class);
    }
}
