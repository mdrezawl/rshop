<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Seller extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'shop_name',
        'email',
        'phone',
        'password',
        'address',
        'description',
        'logo',
        'banner',
        'status',
        'balance',
        'pending_balance',
        'commission_rate',
        'business_tax_id',
        'business_entity_classification',
        'non_us_entity_type',
        'gs1_company_prefix',
        'personal_id',
        'account_type',
        'is_commission_enabled',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'is_commission_enabled' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(SellerWithdrawal::class);
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function getAvailableBalanceAttribute()
    {
        return $this->balance - $this->pending_balance;
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(SellerSubscription::class);
    }

    public function subscription()
    {
        return $this->hasOne(SellerSubscription::class)->latest();
    }

    public function hasActiveSubscription()
    {
        return $this->subscription && $this->subscription->isValid();
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'seller_followers', 'seller_id', 'user_id');
    }

    public function shopSetting()
    {
        return $this->hasOne(SellerShopSetting::class);
    }

    public function banners()
    {
        return $this->hasMany(SellerBanner::class)->orderBy('sort_order', 'asc');
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }

    public function styleHistories()
    {
        return $this->hasMany(SellerStyleHistory::class);
    }
}
