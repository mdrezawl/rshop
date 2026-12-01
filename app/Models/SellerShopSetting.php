<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SellerShopSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'ai_provider',
        'ai_api_key',
        'primary_color',
        'secondary_color',
        'font_family',
        'font_size',
        'custom_css',
        'shop_layout',
        'shipping_type',
        'shipping_fee',
        'inside_city_shipping_fee',
        'outside_city_shipping_fee',
        'free_shipping_min_amount',
        'estimated_delivery_days',
        'location_shipping_rates',
    ];

    protected $casts = [
        'shop_layout' => 'array',
        'location_shipping_rates' => 'array',
        'shipping_fee' => 'decimal:2',
        'inside_city_shipping_fee' => 'decimal:2',
        'outside_city_shipping_fee' => 'decimal:2',
        'free_shipping_min_amount' => 'decimal:2',
    ];

    public function setAiApiKeyAttribute($value)
    {
        $this->attributes['ai_api_key'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getAiApiKeyAttribute($value)
    {
        try {
            return $value ? Crypt::decryptString($value) : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
