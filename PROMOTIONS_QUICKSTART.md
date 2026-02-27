# 🎯 Promotions & Discounts - Quick Reference

## ✅ What's Been Added

### Database Tables
1. **promotions** - Site-wide sales and discounts
2. **coupons** - User-entered coupon codes
3. **products** - Added sale_price, discount_percentage, sale dates
4. **orders** - Added coupon tracking, subtotal, discount, tax fields

### Models Created
- [Promotion.php](app/Models/Promotion.php) - Manages site-wide promotions
- [Coupon.php](app/Models/Coupon.php) - Manages coupon codes with usage tracking
- [Products.php](app/Models/Products.php) - Enhanced with price calculation methods
- [Order.php](app/Models/Order.php) - Enhanced with coupon application methods

### Admin Panel
- **Marketing → Promotions** - Create and manage sales
- **Marketing → Coupons** - Create and manage coupon codes

### Controllers
- [CouponController.php](app/Http/Controllers/CouponController.php) - API for coupon operations

## 🎨 3 Types of Discounts

### 1️⃣ Promotions (Auto-Applied)
**Use for:** Site-wide sales, category discounts, flash sales

**Create in Admin:**
- Go to Marketing → Promotions → New
- Example: "20% off all Electronics"

**Features:**
- Auto-apply to eligible products
- Can target: All products / Categories / Brands / Specific products
- Percentage or fixed amount
- Date-based (auto start/stop)
- Minimum purchase requirements

### 2️⃣ Coupons (User-Entered)
**Use for:** Special offers, loyalty rewards, marketing campaigns

**Create in Admin:**
- Go to Marketing → Coupons → New
- Example: Code "WELCOME10" for 10% off

**Features:**
- User enters code at checkout
- Usage limits (total & per-user)
- Percentage or fixed amount
- Date-based validity
- Minimum purchase requirements
- Auto-uppercase codes

### 3️⃣ Product Sales (Individual)
**Use for:** Specific product discounts

**Set on Products:**
- Edit product → Set sale_price and sale dates
- Toggle "on_sale" to true

**Features:**
- Override regular price
- Date ranges for sales
- Highest priority (overrides promotions)

## 💰 Price Calculation

### Automatic Price Logic
```
1. Check if product.on_sale && within sale dates
   → Use sale_price
   
2. Else, check for active promotions
   → Calculate discount from promotion
   
3. Else, use regular price

At checkout:
   Subtotal - Coupon Discount + Tax + Shipping = Grand Total
```

### Code Example
```php
$product = Products::find(1);

// Get current price (all discounts applied)
$price = $product->getCurrentPrice();

// Check if discounted
if ($product->isOnPromotion()) {
    $saved = $product->getDiscountAmount();
    echo "Save GHS {$saved}!";
}
```

## 📋 Common Tasks

### Create Flash Sale (24 hrs)
```
Promotions → New Promotion
Name: "24 Hour Flash Sale"
Type: Percentage
Value: 50%
Applies to: All Products (or specific category)
Start Date: Today
End Date: Today
Active: ✓
```

### Create Welcome Coupon
```
Coupons → New Coupon
Code: WELCOME10
Type: Percentage
Value: 10%
Usage Limit: 100
Per User Limit: 1
Min Purchase: 50 GHS
Start Date: Today
End Date: +30 days
Active: ✓
```

### Put Product On Sale
```
Products → Edit Product
Sale Price: 75.00 (was 100.00)
Sale Start: Dec 25
Sale End: Jan 5
On Sale: ✓
```

## 🎯 Admin Panel Features

### Promotions List
- See all promotions
- Filter by active/inactive
- Filter by currently running
- View discount type and value
- Quick edit/delete

### Coupons List
- See all coupon codes
- Copy codes with one click
- View usage statistics (used/limit)
- Filter by active/valid
- Track redemptions

### Order Details
- View applied coupon (if any)
- See discount amount
- Track total savings
- Full price breakdown

## 🔍 Monitoring & Reports

### Check Promotion Performance
```php
// In admin panel, view:
- How many products affected
- Date range status
- Active/Inactive state
```

### Track Coupon Usage
```php
// Coupons show:
- Usage count / Limit
- Remaining uses
- Revenue impact
```

### Order Discount Tracking
```php
// Each order tracks:
- Coupon used (code & ID)
- Discount amount saved
- Original subtotal
- Final total
```

## 🌐 Using in Your Frontend

### Display Sale Badge
```php
@if($product->isOnPromotion())
    <span class="sale-badge">
        {{ $product->getDiscountPercentage() }}% OFF
    </span>
@endif
```

### Show Original & Sale Price
```php
@if($product->hasActiveSale())
    <del>GHS {{ $product->price }}</del>
    <strong>GHS {{ $product->getCurrentPrice() }}</strong>
@else
    <span>GHS {{ $product->price }}</span>
@endif
```

### Coupon Input
```html
<form action="/apply-coupon" method="POST">
    <input type="text" name="coupon_code" placeholder="Coupon Code">
    <button>Apply</button>
</form>
```

## 📊 Database Reference

### Key Fields

**promotions:**
- type: 'percentage' or 'fixed'
- value: discount amount
- applies_to: 'all', 'categories', 'brands', 'products'
- applicable_ids: JSON array of IDs

**coupons:**
- code: unique coupon code (auto-uppercase)
- usage_count: times used
- usage_limit: max uses
- per_user_limit: max per customer

**products:**
- sale_price: discounted price
- on_sale: enable/disable sale
- sale_start_date / sale_end_date

**orders:**
- coupon_id: which coupon used
- discount_amount: savings from coupon
- subtotal: before discounts
- grand_total: final amount

## 🚀 Next Steps

1. **Create Your First Promotion**
   - Go to Marketing → Promotions → New
   - Try a simple "10% off All Products"

2. **Create a Test Coupon**
   - Go to Marketing → Coupons → New
   - Create "TEST50" for 50% off

3. **Set a Product on Sale**
   - Edit any product
   - Add sale_price and enable on_sale

4. **Test the System**
   - View products (see discounts)
   - Add to cart
   - Apply coupon at checkout

## 📚 Full Documentation

See [PROMOTIONS_GUIDE.md](PROMOTIONS_GUIDE.md) for:
- Complete API reference
- Code examples
- Advanced customization
- Troubleshooting guide

---

**System is live!** All discounts are now automatically calculated and tracked. 🎉
