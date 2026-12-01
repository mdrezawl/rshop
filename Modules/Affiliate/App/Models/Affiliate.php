<?php

namespace Modules\Affiliate\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Affiliate extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'username',
        'profile_image',
        'affiliate_code',
        'status',
        'commission_rate',
        'total_earnings',
        'pending_earnings',
        'paid_earnings',
        'total_clicks',
        'total_conversions',
        'payment_details',
        'bank_name',
        'account_number',
        'routing_code',
        'paypal_email',
        'payoneer_email',
        'country',
        'city',
        'address',
        'approved_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'pending_earnings' => 'decimal:2',
        'paid_earnings' => 'decimal:2',
        'approved_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Boot method to generate unique affiliate code
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($affiliate) {
            if (empty($affiliate->affiliate_code)) {
                $affiliate->affiliate_code = static::generateUniqueCode();
            }

            if (empty($affiliate->commission_rate)) {
                $settings = \App\Models\Setting::getInstance();
                $affiliate->commission_rate = $settings->default_affiliate_commission_rate ?? 10.00;
            }
        });
    }

    /**
     * Generate a unique affiliate code
     */
    public static function generateUniqueCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (static::where('affiliate_code', $code)->exists());

        return $code;
    }

    /**
     * Get all clicks for this affiliate
     */
    public function clicks()
    {
        return $this->hasMany(AffiliateClick::class);
    }

    /**
     * Get all commissions for this affiliate
     */
    public function commissions()
    {
        return $this->hasMany(AffiliateCommission::class);
    }

    /**
     * Get all payouts for this affiliate
     */
    public function payouts()
    {
        return $this->hasMany(AffiliatePayout::class);
    }

    /**
     * Get orders referred by this affiliate
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Check if affiliate is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get conversion rate
     */
    public function getConversionRateAttribute(): float
    {
        if ($this->total_clicks == 0) {
            return 0;
        }
        return round(($this->total_conversions / $this->total_clicks) * 100, 2);
    }

    /**
     * Get affiliate link for a product
     */
    public function getAffiliateLink($productSlug): string
    {
        return route('product.show', ['slug' => $productSlug, 'ref' => $this->affiliate_code]);
    }

    /**
     * Increment click count
     */
    public function incrementClicks(): void
    {
        $this->increment('total_clicks');
    }

    /**
     * Increment conversion count
     */
    public function incrementConversions(): void
    {
        $this->increment('total_conversions');
    }

    /**
     * Add earnings
     */
    public function addEarnings(float $amount, string $type = 'pending'): void
    {
        $this->increment('total_earnings', $amount);

        if ($type === 'pending') {
            $this->increment('pending_earnings', $amount);
        } elseif ($type === 'paid') {
            $this->increment('paid_earnings', $amount);
        }
    }

    /**
     * Move pending to paid
     */
    public function movePendingToPaid(float $amount): void
    {
        $this->decrement('pending_earnings', $amount);
        $this->increment('paid_earnings', $amount);
    }
    /**
     * Get profile image URL
     */
    public function getProfileImageUrl(): string
    {
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=3b82f6&color=fff';
    }
}
