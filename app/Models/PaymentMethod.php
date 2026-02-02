<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type', // manual, automated
        'label',
        'instructions',
        'account_number',
        'account_name',
        'bank_name',
        'image',
        'client_id',
        'client_secret',
        'mode',
        'is_active',
        'requires_transaction_details',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'requires_transaction_details' => 'boolean',
    ];
}
