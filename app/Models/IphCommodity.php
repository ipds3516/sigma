<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IphCommodity extends Model
{
    use HasFactory;

    protected $fillable = [
        'iph_index_id',
        'nama_komoditas',
        'andil',
        'harga',
        'urutan',
        'variant_id',
    ];

    protected $casts = [
        'andil'  => 'decimal:4',
        'harga'  => 'decimal:2',
        'urutan' => 'integer',
    ];

    public function iphIndex(): BelongsTo
    {
        return $this->belongsTo(IphIndex::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }
}
