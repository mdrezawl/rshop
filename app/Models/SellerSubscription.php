<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'plan_id',
        'start_date',
        'end_date',
        'amount_paid',
        'payment_method',
        'transaction_id',
        'status',
        'auto_renew',
        'cancelled_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'auto_renew' => 'boolean',
        'cancelled_at' => 'datetime',
        'amount_paid' => 'decimal:2',
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function isValid()
    {
        return $this->status === 'active' && $this->end_date && \Illuminate\Support\Carbon::parse($this->end_date)->endOfDay()->isFuture();
    }
}
