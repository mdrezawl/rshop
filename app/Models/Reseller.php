<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Reseller extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'address',
        'image',
        'social_media',
        'social_link',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function wallet()
    {
        return $this->hasOne(ResellerWallet::class);
    }

    public function invoices()
    {
        return $this->hasMany(ResellerInvoice::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'reseller_orders');
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }
}
