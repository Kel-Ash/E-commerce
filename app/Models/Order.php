<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Order extends Model
{
    use HasFactory;

    protected $fillable = 
    [
        'user_id',
        'coupon_id',
        'coupon_code',
        'grand_total',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'payment_method',
        'payment_status',
        'status',
        'currency',
        'shipping_amount',
        'shipping_method',
        'notes',
    ];
    //

    public function user() {
        return $this-> belongsTo(User::class);
    }

    
    public function items() {
        return $this-> hasMany(OrderItem::class);
    }

    
    public function address() {
        return $this-> hasOne(Address::class);
    }

    /**
     * Get the coupon used for this order
     */
    public function coupon() {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Get all history entries for this order
     */
    public function histories() {
        return $this->hasMany(OrderHistory::class)->orderBy('created_at', 'desc');
    }

    /**
     * Calculate shipping fee based on subtotal and method
     */
    public function calculateShipping($subtotal, $method = 'standard')
    {
        // Free shipping for orders over 100 GHS
        if ($subtotal >= 100) {
            return 0;
        }

        // Shipping rates based on method
        $rates = [
            'standard' => 5.00,
            'express' => 12.00,
            'overnight' => 25.00,
        ];

        return $rates[$method] ?? $rates['standard'];
    }

    /**
     * Update grand total including shipping
     */
    public function updateGrandTotal()
    {
        $subtotal = $this->items->sum('total_amount');
        $shipping = $this->shipping_amount ?? 0;
        $this->grand_total = $subtotal + $shipping;
        $this->save();
    }

    /**
     * Apply coupon to order
     */
    public function applyCoupon(string $couponCode, int $userId): array
    {
        $coupon = Coupon::findByCode($couponCode);

        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid coupon code'];
        }

        if (!$coupon->canBeUsedByUser($userId)) {
            return ['success' => false, 'message' => 'This coupon cannot be used'];
        }

        $subtotal = $this->calculateSubtotal();

        if ($coupon->min_purchase_amount && $subtotal < $coupon->min_purchase_amount) {
            return [
                'success' => false, 
                'message' => "Minimum purchase of {$coupon->min_purchase_amount} required"
            ];
        }

        $discount = $coupon->calculateDiscount($subtotal);

        $this->coupon_id = $coupon->id;
        $this->coupon_code = $coupon->code;
        $this->discount_amount = $discount;
        $this->recalculateTotal();

        return [
            'success' => true, 
            'message' => 'Coupon applied successfully',
            'discount' => $discount
        ];
    }

    /**
     * Remove coupon from order
     */
    public function removeCoupon(): void
    {
        $this->coupon_id = null;
        $this->coupon_code = null;
        $this->discount_amount = 0;
        $this->recalculateTotal();
    }

    /**
     * Calculate subtotal from items
     */
    public function calculateSubtotal(): float
    {
        return $this->items->sum('total_amount');
    }

    /**
     * Recalculate order totals
     */
    public function recalculateTotal(): void
    {
        $this->subtotal = $this->calculateSubtotal();
        $this->grand_total = $this->subtotal - $this->discount_amount + ($this->tax_amount ?? 0) + ($this->shipping_amount ?? 0);
        $this->save();
    }

    /**
     * Get savings amount (discount + any item-level promotions)
     */
    public function getTotalSavings(): float
    {
        $itemSavings = $this->items->sum(function($item) {
            $product = $item->product;
            if ($product) {
                return ($product->price - $product->getCurrentPrice()) * $item->quantity;
            }
            return 0;
        });

        return $itemSavings + ($this->discount_amount ?? 0);
    }
}
  