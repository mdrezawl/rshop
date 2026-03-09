<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'name',
        'sku',
        'quantity',
        'unit_price',
        'tax_amount',
        'discount_amount',
        'line_subtotal',
        'line_total',
        'selected_format',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'line_subtotal' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function getFormatAsset()
    {
        if (!$this->selected_format || !$this->product || !is_array($this->product->book_pricing)) {
            return null;
        }

        foreach ($this->product->book_pricing as $pricing) {
            if (isset($pricing['format']) && $pricing['format'] === $this->selected_format) {
                return (object)$pricing;
            }
        }

        return null;
    }
}
