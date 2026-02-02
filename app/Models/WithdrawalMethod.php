<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawalMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'required_fields',
        'min_amount',
        'max_amount',
        'fee_percentage',
        'fee_fixed',
        'is_active',
        'processing_days',
    ];

    protected $casts = [
        'required_fields' => 'array',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'fee_percentage' => 'decimal:2',
        'fee_fixed' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function withdrawals()
    {
        return $this->hasMany(SellerWithdrawal::class);
    }

    public function calculateFee($amount)
    {
        $percentageFee = ($amount * $this->fee_percentage) / 100;

        return $percentageFee + $this->fee_fixed;
    }

    public function calculateNetAmount($amount)
    {
        return $amount - $this->calculateFee($amount);
    }
}
