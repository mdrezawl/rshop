<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StyleHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_css',
        'description',
    ];
}
