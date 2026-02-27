<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;






class Products extends Model
{
     use HasFactory;

    protected $fillable = [

        'categories_id',
        'brands_id',
        'name',
        'slug',
        'image',
        'description',
        'price',
        'sale_price',
        'discount_percentage',
        'sale_start_date',
        'sale_end_date',
        'is_active',
        'is_featured',
        'in_stock',
        'on_sale',
    ];

    protected $casts = [
        'image' => 'array',
        'sale_start_date' => 'date',
        'sale_end_date' => 'date',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
    ];

    public function categories() {

        return $this->belongsTo(Categories::class);
    }

    public function brands() {
        return $this->belongsTo(Brands::class);
    }

    public function orderItems() {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * Check if product has an active sale
     */
    public function hasActiveSale(): bool
    {
        if (!$this->on_sale || !$this->sale_price) {
            return false;
        }

        $now = now();

        if ($this->sale_start_date && $now->lt($this->sale_start_date)) {
            return false;
        }

        if ($this->sale_end_date && $now->gt($this->sale_end_date)) {
            return false;
        }

        return true;
    }

    /**
     * Get the current selling price (considering promotions)
     */
    public function getCurrentPrice(): float
    {
        // Check product-specific sale first
        if ($this->hasActiveSale()) {
            return (float) $this->sale_price;
        }

        // Check for active promotions
        $activePromotion = $this->getActivePromotion();
        if ($activePromotion) {
            $discount = $activePromotion->calculateDiscount((float) $this->price);
            return max(0, $this->price - $discount);
        }

        return (float) $this->price;
    }

    /**
     * Get active promotion for this product
     */
    public function getActivePromotion(): ?Promotion
    {
        return Promotion::active()
            ->where(function($query) {
                $query->where('applies_to', 'all')
                    ->orWhere(function($q) {
                        $q->where('applies_to', 'products')
                          ->whereJsonContains('applicable_ids', $this->id);
                    })
                    ->orWhere(function($q) {
                        $q->where('applies_to', 'categories')
                          ->whereJsonContains('applicable_ids', $this->categories_id);
                    })
                    ->orWhere(function($q) {
                        $q->where('applies_to', 'brands')
                          ->whereJsonContains('applicable_ids', $this->brands_id);
                    });
            })
            ->first();
    }

    /**
     * Get discount amount
     */
    public function getDiscountAmount(): float
    {
        return (float) $this->price - $this->getCurrentPrice();
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentage(): float
    {
        if ($this->price <= 0) {
            return 0;
        }

        $discount = $this->getDiscountAmount();
        return round(($discount / $this->price) * 100, 2);
    }

    /**
     * Check if product is on promotion
     */
    public function isOnPromotion(): bool
    {
        return $this->hasActiveSale() || $this->getActivePromotion() !== null;
    }
}
