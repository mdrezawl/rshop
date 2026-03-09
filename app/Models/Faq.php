<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'category',
        'slug',
        'helpful_count',
        'not_helpful_count',
        'view_count',
        'is_active',
        'sort_order'
    ];
}
