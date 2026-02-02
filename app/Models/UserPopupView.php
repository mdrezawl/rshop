<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPopupView extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'popup_id',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function popup()
    {
        return $this->belongsTo(Popup::class);
    }
}
