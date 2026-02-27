<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Promotion extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'value',
        'start_date',
        'end_date',
        'is_active',
        'applies_to',
        'applicable_ids',
        'min_purchase_amount',
        'max_discount_amount',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'applicable_ids' => 'array',
        'value' => 'decimal:2',
        'min_purchase_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
    ];

    /**
     * Check if promotion is currently active
     */
    public function isCurrentlyActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = Carbon::now();
        return $now->between($this->start_date, $this->end_date);
    }

    /**
     * Calculate discount amount for a given price
     */
    public function calculateDiscount(float $price): float
    {
        if (!$this->isCurrentlyActive()) {
            return 0;
        }

        $discount = 0;

        if ($this->type === 'percentage') {
            $discount = ($price * $this->value) / 100;
        } else {
            $discount = $this->value;
        }

        // Apply max discount cap if set
        if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
            $discount = $this->max_discount_amount;
        }

        return round($discount, 2);
    }

    /**
     * Check if promotion applies to a specific product
     */
    public function appliesToProduct(int $productId): bool
    {
        if ($this->applies_to === 'all') {
            return true;
        }

        if ($this->applies_to === 'products' && $this->applicable_ids) {
            return in_array($productId, $this->applicable_ids);
        }

        return false;
    }

    /**
     * Check if promotion applies to a category
     */
    public function appliesToCategory(int $categoryId): bool
    {
        if ($this->applies_to === 'all') {
            return true;
        }

        if ($this->applies_to === 'categories' && $this->applicable_ids) {
            return in_array($categoryId, $this->applicable_ids);
        }

        return false;
    }

    /**
     * Check if promotion applies to a brand
     */
    public function appliesToBrand(int $brandId): bool
    {
        if ($this->applies_to === 'all') {
            return true;
        }

        if ($this->applies_to === 'brands' && $this->applicable_ids) {
            return in_array($brandId, $this->applicable_ids);
        }

        return false;
    }

    /**
     * Scope for active promotions
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }
}
