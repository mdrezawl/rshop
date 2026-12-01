<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'provider',
        'logo',
        'inside_price',
        'outside_price',
        'delivery_days',
        'api_key',
        'api_secret',
        'api_endpoint',
        'api_environment',
        'api_credentials',
        'auto_send_order',
        'auto_send_status',
        'webhook_token',
        'is_active',
    ];

    protected $casts = [
        'inside_price' => 'decimal:2',
        'outside_price' => 'decimal:2',
        'is_active' => 'boolean',
        'auto_send_order' => 'boolean',
        'api_credentials' => 'array',
    ];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getPrice($location)
    {
        return $location === 'inside' ? $this->inside_price : $this->outside_price;
    }

    public function getProviderLabelAttribute(): string
    {
        return match ($this->provider) {
            'steadfast' => 'Steadfast Courier API',
            'pathao' => 'Pathao Courier API',
            'redx' => 'RedX Courier API',
            'paperfly' => 'Paperfly Courier API',
            'ecourier' => 'eCourier API',
            'custom_api' => 'Custom REST API / Webhook',
            default => 'Manual Courier',
        };
    }

    public function getWebhookUrlAttribute(): string
    {
        $provider = $this->provider ?: 'courier';
        $token = $this->webhook_token;
        return url("/api/webhook/delivery/{$provider}" . ($token ? "?token={$token}" : ''));
    }

    public function getIsAutomatedAttribute(): bool
    {
        return !empty($this->provider) && $this->provider !== 'manual';
    }
}
