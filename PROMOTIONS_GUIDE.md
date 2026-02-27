# 🎉 Promotions & Discounts System

Complete promotion and discount management system with support for sales, coupons, and automatic price calculations.

## 🚀 Features

### 1. **Promotions (Site-wide Sales)**
- Percentage or fixed amount discounts
- Apply to all products, specific categories, brands, or individual products
- Time-based (start and end dates)
- Minimum purchase requirements
- Maximum discount caps
- Auto-apply to eligible products

### 2. **Coupon Codes**
- User-entered discount codes
- Percentage or fixed amount discounts
- Usage limits (total and per-user)
- Time-based validity
- Minimum purchase requirements
- Maximum discount caps
- Automatic usage tracking

### 3. **Product-Level Sales**
- Individual product sale prices
- Sale date ranges
- Automatic "on sale" badge
- Priority over general promotions

## 📊 How It Works

### Price Calculation Hierarchy
1. **Product Sale Price** (highest priority)
   - If product has active sale → use sale_price
2. **Active Promotions**
   - If no sale → check for applicable promotions
3. **Regular Price**
   - If no discounts → use regular price

### Coupon Application
- Applied at checkout to order subtotal
- Separate from product-level discounts
- Tracked in order history
- Automatic usage counting

## 🎯 Admin Panel Usage

### Creating a Promotion

1. Navigate to **Marketing → Promotions**
2. Click **New Promotion**
3. Fill in details:
   - **Name**: "Black Friday Sale"
   - **Type**: Percentage (20%) or Fixed (50 GHS)
   - **Dates**: Start & end dates
   - **Applies to**: All products / Specific categories / Brands / Products
   - **Restrictions**: Minimum purchase, max discount

**Example: Category Sale**
```
Name: Electronics Sale
Type: Percentage
Value: 15%
Applies to: Categories → Select "Electronics"
Start Date: 2025-12-25
End Date: 2025-12-31
Min Purchase: 100 GHS
```

### Creating a Coupon

1. Navigate to **Marketing → Coupons**
2. Click **New Coupon**
3. Fill in details:
   - **Code**: "NEWYEAR2026" (auto-uppercase)
   - **Type**: Percentage or Fixed
   - **Value**: Discount amount
   - **Usage Limit**: Total uses allowed
   - **Per User Limit**: Uses per customer

**Example: Limited Coupon**
```
Code: WELCOME10
Type: Percentage
Value: 10%
Usage Limit: 100
Per User Limit: 1
Min Purchase: 50 GHS
Valid: Jan 1 - Jan 31
```

### Setting Product Sale

1. Go to **Products**
2. Edit a product
3. Set:
   - **Sale Price**: Discounted price
   - **Sale Start Date**: When sale begins
   - **Sale End Date**: When sale ends
   - **On Sale**: Toggle ON

## 💻 Code Examples

### Get Product Current Price
```php
use App\Models\Products;

$product = Products::find(1);

// Get current price (with all discounts applied)
$currentPrice = $product->getCurrentPrice();

// Check if on promotion
$isOnPromotion = $product->isOnPromotion();

// Get discount amount
$discount = $product->getDiscountAmount();

// Get discount percentage
$discountPercent = $product->getDiscountPercentage();
```

### Apply Coupon to Order
```php
use App\Models\Order;

$order = Order::find(1);

// Apply coupon
$result = $order->applyCoupon('WELCOME10', $userId);

if ($result['success']) {
    echo "Saved: GHS {$result['discount']}";
} else {
    echo $result['message']; // Error message
}

// Remove coupon
$order->removeCoupon();
```

### Calculate Order Totals
```php
$order = Order::find(1);

// Recalculate everything
$order->recalculateTotal();

// Get total savings
$savings = $order->getTotalSavings();

// Breakdown:
// - Subtotal: Sum of item prices
// - Discount: Coupon discount
// - Tax: Tax amount
// - Shipping: Shipping cost
// - Grand Total: Final amount
```

### Check Active Promotions
```php
use App\Models\Promotion;

// Get all active promotions
$activePromotions = Promotion::active()->get();

// Get promotions for specific category
$categoryPromotions = Promotion::active()
    ->where(function($q) use ($categoryId) {
        $q->where('applies_to', 'all')
          ->orWhere(function($query) use ($categoryId) {
              $query->where('applies_to', 'categories')
                    ->whereJsonContains('applicable_ids', $categoryId);
          });
    })
    ->get();
```

### Validate Coupon
```php
use App\Models\Coupon;

$coupon = Coupon::findByCode('WELCOME10');

if ($coupon && $coupon->isValid()) {
    $discount = $coupon->calculateDiscount($subtotal);
    echo "Discount: GHS {$discount}";
}

// Check user-specific validity
if ($coupon->canBeUsedByUser($userId)) {
    // User can use this coupon
}
```

## 🌐 API Endpoints (CouponController)

### Apply Coupon
```http
POST /api/coupon/apply
Content-Type: application/json

{
    "coupon_code": "WELCOME10",
    "order_id": 123
}
```

**Response:**
```json
{
    "success": true,
    "message": "Coupon applied successfully",
    "discount": 10.50
}
```

### Validate Coupon
```http
POST /api/coupon/validate
Content-Type: application/json

{
    "coupon_code": "WELCOME10",
    "subtotal": 100.00
}
```

**Response:**
```json
{
    "valid": true,
    "coupon": {
        "code": "WELCOME10",
        "type": "percentage",
        "value": 10,
        "discount_amount": 10.00,
        "final_amount": 90.00
    }
}
```

### Get Active Coupons
```http
GET /api/coupons/active
```

**Response:**
```json
[
    {
        "code": "WELCOME10",
        "description": "10% off your first order",
        "type": "percentage",
        "value": 10,
        "end_date": "2026-01-31"
    }
]
```

## 📋 Database Schema

### Promotions Table
```
- id
- name
- description
- type (percentage/fixed)
- value
- start_date
- end_date
- is_active
- applies_to (all/categories/brands/products)
- applicable_ids (JSON array)
- min_purchase_amount
- max_discount_amount
- timestamps
```

### Coupons Table
```
- id
- code (unique, uppercase)
- description
- type (percentage/fixed)
- value
- start_date
- end_date
- is_active
- usage_limit
- usage_count
- per_user_limit
- min_purchase_amount
- max_discount_amount
- timestamps
```

### Products Table (Updated)
```
+ sale_price
+ discount_percentage
+ sale_start_date
+ sale_end_date
```

### Orders Table (Updated)
```
+ coupon_id
+ coupon_code
+ subtotal
+ discount_amount
+ tax_amount
```

## 🎨 Frontend Display Examples

### Show Product with Discount
```php
@php
    $product = App\Models\Products::find(1);
    $currentPrice = $product->getCurrentPrice();
    $isOnSale = $product->isOnPromotion();
@endphp

<div class="product">
    <h3>{{ $product->name }}</h3>
    
    @if($isOnSale)
        <span class="original-price" style="text-decoration: line-through;">
            GHS {{ $product->price }}
        </span>
        <span class="sale-price">
            GHS {{ $currentPrice }}
        </span>
        <span class="badge">
            Save {{ $product->getDiscountPercentage() }}%
        </span>
    @else
        <span class="price">GHS {{ $product->price }}</span>
    @endif
</div>
```

### Coupon Input Form
```html
<form id="apply-coupon">
    <input type="text" name="coupon_code" placeholder="Enter coupon code">
    <button type="submit">Apply</button>
</form>

<script>
document.getElementById('apply-coupon').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const code = e.target.coupon_code.value;
    const response = await fetch('/api/coupon/apply', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            coupon_code: code, 
            order_id: currentOrderId 
        })
    });
    
    const result = await response.json();
    
    if (result.success) {
        alert(`Saved GHS ${result.discount}!`);
        location.reload();
    } else {
        alert(result.message);
    }
});
</script>
```

## 🔧 Customization

### Auto-Apply Best Promotion
Add this to your Product model:
```php
public function getBestPromotion(): ?Promotion
{
    return Promotion::active()
        ->where(/* applicable conditions */)
        ->orderBy('value', 'desc')
        ->first();
}
```

### Email Coupon to Users
```php
use App\Models\Coupon;
use Illuminate\Support\Facades\Mail;

$coupon = Coupon::create([
    'code' => 'BIRTHDAY' . rand(1000, 9999),
    'type' => 'percentage',
    'value' => 20,
    'start_date' => now(),
    'end_date' => now()->addDays(7),
    'per_user_limit' => 1,
]);

Mail::to($user)->send(new BirthdayCouponMail($coupon));
```

## ⚡ Performance Tips

1. **Cache Active Promotions**
```php
$promotions = Cache::remember('active_promotions', 3600, function () {
    return Promotion::active()->get();
});
```

2. **Index Database Columns**
```php
$table->index(['start_date', 'end_date', 'is_active']);
```

3. **Eager Load Relationships**
```php
$products = Products::with('categories', 'brands')->get();
```

## 🎯 Use Cases

### Flash Sale (24 Hours)
```
Promotion:
- Name: "Flash Sale - 50% Off Electronics"
- Type: Percentage, 50%
- Applies to: Categories → Electronics
- Start: Today 00:00
- End: Today 23:59
```

### New Customer Welcome
```
Coupon:
- Code: "WELCOME15"
- Type: Percentage, 15%
- Per User Limit: 1
- Min Purchase: 50 GHS
```

### Seasonal Sale
```
Promotion:
- Name: "Summer Sale"
- Type: Percentage, 25%
- Applies to: All Products
- Start: Jun 1
- End: Aug 31
```

### Buy More Save More
```
Multiple Coupons:
- SAVE5: 5% off orders > 50 GHS
- SAVE10: 10% off orders > 100 GHS
- SAVE20: 20% off orders > 200 GHS
```

## 🆘 Troubleshooting

**Promotion not applying?**
- Check is_active is true
- Verify dates are correct
- Ensure product matches applies_to criteria

**Coupon rejected?**
- Check usage limits reached
- Verify user hasn't exceeded per_user_limit
- Confirm minimum purchase met

**Prices not updating?**
- Clear cache: `php artisan cache:clear`
- Check date ranges
- Verify on_sale toggle

## ✅ Complete!

Your promotion system is ready! You can now:
- ✅ Create site-wide promotions
- ✅ Generate coupon codes
- ✅ Set product-specific sales
- ✅ Track discount usage
- ✅ Automatically calculate prices
- ✅ Apply coupons at checkout
