<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulogCommodity extends Model
{
    use HasFactory;

    protected $fillable = [
        'alias_name',
        'variant_id',
        'het',
        'key_name',
    ];

    protected $casts = [
        'het' => 'float',
    ];

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }
}
