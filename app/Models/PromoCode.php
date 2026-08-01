<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'discount_type', 'discount_value',
        'min_order', 'max_uses', 'used_count',
        'expires_at', 'is_active',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order'      => 'integer',
        'max_uses'       => 'integer',
        'used_count'     => 'integer',
        'expires_at'     => 'date',
        'is_active'      => 'boolean',
    ];

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->lt(Carbon::today());
    }

    public function isMaxedOut(): bool
    {
        return $this->max_uses !== null && $this->used_count >= $this->max_uses;
    }

    /**
     * Validate this promo code against an order amount.
     * Returns ['valid' => bool, 'message' => string]
     */
    public function validateFor(float $orderAmount): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'This promo code is no longer active.'];
        }
        if ($this->isExpired()) {
            return ['valid' => false, 'message' => 'This promo code has expired.'];
        }
        if ($this->isMaxedOut()) {
            return ['valid' => false, 'message' => 'This promo code has reached its usage limit.'];
        }
        if ($orderAmount < $this->min_order) {
            return ['valid' => false, 'message' => 'Minimum order amount for this code is ৳' . number_format($this->min_order) . '.'];
        }
        return ['valid' => true, 'message' => 'Promo code applied!'];
    }

    public function calculateDiscount(float $orderAmount): float
    {
        $discount = $this->discount_type === 'percentage'
            ? $orderAmount * ((float) $this->discount_value / 100)
            : (float) $this->discount_value;

        // Never let the discount exceed the order amount
        return round(min($discount, $orderAmount), 2);
    }

    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }
}
