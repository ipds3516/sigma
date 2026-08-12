<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IphIndex extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'periode_mulai',
        'periode_akhir',
        'minggu',
        'nilai_iph',
        'status',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_akhir' => 'date',
        'nilai_iph' => 'decimal:4',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
