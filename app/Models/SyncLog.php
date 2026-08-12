<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'status',
        'total_variant',
        'total_data',
        'started_at',
        'finished_at',
        'error_message',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}
