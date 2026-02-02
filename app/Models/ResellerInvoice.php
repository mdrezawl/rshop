<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResellerInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'reseller_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'invoice_number',
        'total_amount',
        'delivery_charge',
        'payment_method',
        'account_number',
        'transaction_id',
        'notes',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
    ];

    public function reseller()
    {
        return $this->belongsTo(Reseller::class);
    }

    public function items()
    {
        return $this->hasMany(ResellerInvoiceItem::class);
    }

    public static function generateInvoiceNumber()
    {
        do {
            $number = 'INV-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(4)));
        } while (self::where('invoice_number', $number)->exists());

        return $number;
    }
}
