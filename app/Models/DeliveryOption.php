<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'logo',
        'inside_price',
        'outside_price',
        'is_active',
    ];

    protected $casts = [
        'inside_price' => 'decimal:2',
        'outside_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getPrice($location)
    {
        return $location === 'inside' ? $this->inside_price : $this->outside_price;
    }
}
