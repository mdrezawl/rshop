<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_path',
        'to_url',
        'type',
        'hits_count',
        'last_hit_at',
        'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'last_hit_at' => 'datetime',
    ];
}
