<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardPointTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'type', 'points', 'description', 'order_id', 'review_id'];

    protected $casts = ['points' => 'integer'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function review()
    {
        return $this->belongsTo(Review::class);
    }
}
