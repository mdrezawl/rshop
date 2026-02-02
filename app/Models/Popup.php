<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Popup extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'mobile_image',
        'link',
        'mobile_link',
        'page_route',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function views()
    {
        return $this->hasMany(UserPopupView::class);
    }
}
