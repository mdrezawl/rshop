<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'archetype',
        'name',
        'email',
        'phone',
        'subject',
        'reference_title',
        'message',
        'status',
    ];
}
