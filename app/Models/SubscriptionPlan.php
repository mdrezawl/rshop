<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'billing_cycle',
        'price',
        'description',
        'features',
        'is_active',
        'sort_order',
        'new_sellers_only',
        'one_time_use',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'new_sellers_only' => 'boolean',
        'one_time_use' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function subscriptions()
    {
        return $this->hasMany(SellerSubscription::class, 'plan_id');
    }
}
