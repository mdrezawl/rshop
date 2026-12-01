<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsProperty extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'location',
        'price',
        'type',
        'beds',
        'baths',
        'sqft',
        'specs',
        'image',
        'description',
        'status',
        'views',
    ];

    protected $casts = [
        'price' => 'float',
    ];
}
