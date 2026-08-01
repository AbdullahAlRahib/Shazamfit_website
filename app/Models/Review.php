<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'product_id', 'order_id', 'rating', 'comment',
        'images', 'admin_reply', 'admin_replied_at', 'points_awarded',
    ];

    protected $casts = [
        'images'           => 'array',
        'admin_replied_at' => 'datetime',
        'points_awarded'   => 'boolean',
        'rating'           => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function hasReply(): bool
    {
        return !empty($this->admin_reply);
    }
}
