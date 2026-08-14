<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IphIndex extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'tahun',
        'bulan',
        'minggu',
        'perubahan_iph',
        'status',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'minggu' => 'integer',
        'perubahan_iph' => 'decimal:4',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function commodities(): HasMany
    {
        return $this->hasMany(IphCommodity::class);
    }
}
