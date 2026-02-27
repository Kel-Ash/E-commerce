# Product Sale Price - Quick Guide

## ✅ What's Added

You can now set a **sale price** for any product that will display with the original price struck through.

## 🎯 How to Use in Admin Panel

1. Go to **Products**
2. Edit any product
3. In the **Price** section, you'll see:
   - **Regular Price** - Original price (required)
   - **Sale Price** - Discounted price (optional)
   - **Sale Start Date** - When sale begins (optional)
   - **Sale End Date** - When sale ends (optional)
4. Set the sale price and dates
5. Toggle **On Sale** to activate

## 💻 Display in Your Frontend

### Basic Example (Blade Template)
```blade
<div class="product-card">
    <h3>{{ $product->name }}</h3>
    
    <div class="price">
        @if($product->hasActiveSale())
            <!-- Show original price with strikethrough -->
            <span style="text-decoration: line-through; color: #999;">
                GHS {{ number_format($product->price, 2) }}
            </span>
            
            <!-- Show sale price -->
            <span style="color: #e63946; font-weight: bold; font-size: 1.2em;">
                GHS {{ number_format($product->sale_price, 2) }}
            </span>
            
            <!-- Optional: Show savings -->
            <span class="badge badge-success">
                Save GHS {{ number_format($product->price - $product->sale_price, 2) }}!
            </span>
        @else
            <!-- Regular price -->
            <span>GHS {{ number_format($product->price, 2) }}</span>
        @endif
    </div>
</div>
```

### Using getCurrentPrice() Method
```blade
<div class="product">
    <h3>{{ $product->name }}</h3>
    
    @php
        $currentPrice = $product->getCurrentPrice();
        $regularPrice = $product->price;
        $onSale = $currentPrice < $regularPrice;
    @endphp
    
    @if($onSale)
        <del class="text-muted">GHS {{ number_format($regularPrice, 2) }}</del>
        <strong class="text-danger">GHS {{ number_format($currentPrice, 2) }}</strong>
    @else
        <span>GHS {{ number_format($regularPrice, 2) }}</span>
    @endif
</div>
```

### With Bootstrap Styling
```blade
<div class="card product-card">
    <div class="card-body">
        <h5 class="card-title">{{ $product->name }}</h5>
        
        <div class="price-container mb-3">
            @if($product->hasActiveSale())
                <div class="d-flex align-items-center gap-2">
                    <span class="text-decoration-line-through text-muted">
                        GHS {{ number_format($product->price, 2) }}
                    </span>
                    <span class="text-danger fw-bold fs-4">
                        GHS {{ number_format($product->sale_price, 2) }}
                    </span>
                    <span class="badge bg-success">
                        {{ number_format((($product->price - $product->sale_price) / $product->price) * 100, 0) }}% OFF
                    </span>
                </div>
            @else
                <span class="fw-bold fs-4">
                    GHS {{ number_format($product->price, 2) }}
                </span>
            @endif
        </div>
    </div>
</div>
```

### Simple HTML/CSS
```html
<div class="product">
    <h3>Product Name</h3>
    
    <div class="price-box">
        <!-- Original Price (strikethrough) -->
        <span class="original-price">GHS 100.00</span>
        
        <!-- Sale Price -->
        <span class="sale-price">GHS 75.00</span>
        
        <!-- Sale Badge -->
        <span class="sale-badge">25% OFF</span>
    </div>
</div>

<style>
.price-box {
    display: flex;
    align-items: center;
    gap: 10px;
}

.original-price {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
}

.sale-price {
    color: #e63946;
    font-weight: bold;
    font-size: 20px;
}

.sale-badge {
    background-color: #2a9d8f;
    color: white;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 12px;
}
</style>
```

## 🔍 Example Scenarios

### Scenario 1: Simple Sale
```
Regular Price: GHS 100.00
Sale Price: GHS 75.00
Display: [GHS 100.00] GHS 75.00
```

### Scenario 2: With Dates
```
Regular Price: GHS 200.00
Sale Price: GHS 150.00
Sale Start: Dec 25, 2025
Sale End: Jan 5, 2026
Display: Shows sale price only between these dates
```

### Scenario 3: No Sale
```
Regular Price: GHS 50.00
Sale Price: (empty)
Display: GHS 50.00
```

## 📝 Quick Tips

1. **Leave sale_price empty** if product is not on sale
2. **Sale dates are optional** - if empty, sale is always active when sale_price is set
3. **Toggle "On Sale"** to quickly enable/disable without removing the sale price
4. The `hasActiveSale()` method checks:
   - If sale_price is set
   - If on_sale toggle is true
   - If current date is within sale date range (if set)

That's it! Simple product sale prices with strikethrough display. 🎉
