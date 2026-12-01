<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'seller_id',
        'product_id',
        'order_number',
        'quantity',
        'total_price',
        'shipping_cost',
        'discount_total',
        'tax_total',
        'payment_method',
        'payment_status',
        'order_status',
        'delivery_address',
        'billing_address_id',
        'shipping_address_id',
        'phone_number',
        'transaction_id',
        'coupon_id',
        'coupon_discount',
        'delivery_option_id',
        'delivery_cost',
        'admin_bonus',
        'commission_amount',
        'affiliate_id',
        'affiliate_code',
        'tracking_number',
        'consignment_id',
        'courier_name',
        'courier_status',
        'tracking_url',
        'shipping_notes',
        'courier_response',
        'shipped_at',
        'delivered_at',
        'dispatched_to_courier_at',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'coupon_discount' => 'decimal:2',
        'delivery_cost' => 'decimal:2',
        'admin_bonus' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'dispatched_to_courier_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function trackingUpdates()
    {
        return $this->hasMany(OrderTrackingUpdate::class)->latest();
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function billingAddress()
    {
        return $this->belongsTo(Address::class, 'billing_address_id');
    }

    public function shippingAddress()
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function deliveryOption()
    {
        return $this->belongsTo(DeliveryOption::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function resellers()
    {
        return $this->belongsToMany(Reseller::class, 'reseller_orders');
    }

    // Generate order number
    public static function generateOrderNumber()
    {
        do {
            $number = 'ORD-' . strtoupper(bin2hex(random_bytes(6)));
        } while (self::where('order_number', $number)->exists());

        return $number;
    }
    // Distribute revenue to sellers
    public function distributeRevenue()
    {
        // Avoid double calculation if already done (check commission_amount or new flag)
        // For simplicity, we assume this is called only once upon payment confirmation.

        $totalCommission = 0;

        // Group items by seller
        $itemsBySeller = $this->items->groupBy(fn($item) => $item->product?->seller_id);

        foreach ($itemsBySeller as $sellerId => $items) {
            if (!$sellerId)
                continue;

            $seller = Seller::find($sellerId);
            if (!$seller)
                continue;

            $sellerTotal = $items->sum('line_total');
            $commission = 0;

            if ($seller->is_commission_enabled) {
                $rate = $seller->commission_rate ?? 0;
                $commission = $sellerTotal * ($rate / 100);
            }

            $totalCommission += $commission;
            // $earnings = $sellerTotal - $commission;

            // Credit Seller Pending Balance (Funds held until delivery/period)
            // Note: We credit the FULL amount (minus commission) to pending. 
            // Logic for moving Pending -> Available should be in Order Status Change to 'Delivered'.
            // But for now, we just track it.
            // Actually, if we use pending_balance logic, we should ensure we don't add it multiple times.
            // Ideally we need a 'SellerOrder' table to track this distribution but we are simplifying.

            $earnings = $sellerTotal - $commission;
            $seller->increment('pending_balance', $earnings);
        }

        $this->update([
            'commission_amount' => $totalCommission,
        ]);
    }
}
