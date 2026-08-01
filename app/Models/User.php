<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'image',
        'otp',
        'otp_expires_at',
        'is_otp_verified',
        'login_otp',
        'login_otp_expires_at',
        'is_admin',
        'reward_points_balance',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp',
        'login_otp',
    ];

    protected $casts = [
        'email_verified_at'    => 'datetime',
        'otp_expires_at'       => 'datetime',
        'login_otp_expires_at' => 'datetime',
        'password'             => 'hashed',
        'is_otp_verified'      => 'boolean',
        'is_admin'             => 'boolean',
        'reward_points_balance' => 'integer',
    ];

    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function rewardPointTransactions()
    {
        return $this->hasMany(RewardPointTransaction::class)->latest();
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
