<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerStyleHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'prompt',
        'custom_css',
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
