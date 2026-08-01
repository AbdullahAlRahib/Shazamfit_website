<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'banner_image', 'badge_label', 'badge_color',
        'discount_type', 'discount_value', 'min_order',
        'start_date', 'end_date', 'show_countdown', 'is_active',
    ];

    protected $casts = [
        'start_date'     => 'datetime',
        'end_date'       => 'datetime',
        'show_countdown' => 'boolean',
        'is_active'      => 'boolean',
        'discount_value' => 'decimal:2',
        'min_order'      => 'decimal:2',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'sale_products');
    }

    public function isActive(): bool
    {
        return $this->is_active
            && Carbon::now()->between($this->start_date, $this->end_date);
    }

    public function isUpcoming(): bool
    {
        return $this->is_active && Carbon::now()->lt($this->start_date);
    }

    public function isExpired(): bool
    {
        return Carbon::now()->gt($this->end_date);
    }

    public function getStatusAttribute(): string
    {
        if ($this->isExpired()) return 'expired';
        if ($this->isActive()) return 'active';
        if ($this->isUpcoming()) return 'upcoming';
        return 'inactive';
    }

    public function getDiscountedPrice(float $originalPrice): float
    {
        if ($this->discount_type === 'percentage') {
            return max(0, $originalPrice - ($originalPrice * $this->discount_value / 100));
        }
        return max(0, $originalPrice - $this->discount_value);
    }

    public function getDiscountLabel(float $originalPrice): string
    {
        if ($this->discount_type === 'percentage') {
            return (int)$this->discount_value . '% OFF';
        }
        return '৳' . number_format($this->discount_value) . ' OFF';
    }

    // Scope: currently running sales
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }

    // Scope: upcoming sales
    public function scopeUpcoming($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '>', Carbon::now());
    }
}
