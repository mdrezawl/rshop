<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'sender_role',
        'sender_id',
        'message',
        'attachment',
        'attachment_type',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        if ($this->sender_role === 'user') {
            return $this->belongsTo(User::class, 'sender_id');
        } elseif ($this->sender_role === 'seller') {
            return $this->belongsTo(Seller::class, 'sender_id');
        } elseif ($this->sender_role === 'admin') {
            return $this->belongsTo(Admin::class, 'sender_id');
        }
    }
}
