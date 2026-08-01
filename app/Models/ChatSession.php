<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'guest_token', 'guest_name', 'status', 'bot_context',
        'last_message_at', 'admin_unread_count', 'customer_unread_count',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class)->orderBy('id');
    }

    public function displayName(): string
    {
        if ($this->user) {
            return $this->user->name;
        }

        return $this->guest_name ?: 'Guest #' . $this->id;
    }

    public function isLive(): bool
    {
        return $this->status === 'live';
    }

    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }
}
