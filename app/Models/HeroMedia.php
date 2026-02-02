<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'slot',
        'image',
        'mobile_image',
        'image_2',
        'image_3',
        'title',
        'subtitle',
        'description',
        'badge_1_text',
        'badge_2_text',
        'link_url',
        'video_url',
        'bg_color',
        'background_image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public const SLOT_LEFT = 'left';

    public const SLOT_CENTER = 'center';

    public const SLOT_RIGHT = 'right';

    public const SLOT_SLIDER = 'slider';
}
