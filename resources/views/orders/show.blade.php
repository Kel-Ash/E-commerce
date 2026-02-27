<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #{{ $order->id }} - MyShop</title>
    <!-- Bootstrap CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
    <style>
        .order-detail-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 25px;
        }
        
        .order-header {
            background: var(--primary-color);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .info-item {
            padding: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        
        .info-label {
            font-size: 0.85rem;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            font-weight: bold;
        }
        
        .badge-status {
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .badge-new {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .badge-processing {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-shipped {
            background: #e0e7ff;
            color: #3730a3;
        }
        
        .badge-delivered {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .product-item {
            display: flex;
            align-items: center;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .product-item:hover {
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102,126,234,0.1);
        }
        
        .product-image {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-image i {
            font-size: 3rem;
            color: #667eea;
        }
        
        .product-details {
            flex: 1;
        }
        
        .product-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }
        
        .product-price {
            color: #6b7280;
            margin-bottom: 5px;
        }
        
        .product-quantity {
            color: #2563eb;
            font-weight: 600;
        }
        
        .product-total {
            text-align: right;
            font-size: 1.3rem;
            font-weight: bold;
            color: #2563eb;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .summary-row:last-child {
            border-bottom: none;
            font-size: 1.3rem;
            font-weight: bold;
            color: #2563eb;
            padding-top: 20px;
            margin-top: 10px;
            border-top: 2px solid #e5e7eb;
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline-item {
            position: relative;
            padding-bottom: 30px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -23px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #667eea;
            border: 3px solid white;
            box-shadow: 0 0 0 3px #667eea;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: -18px;
            top: 17px;
            width: 2px;
            height: calc(100% - 12px);
            background: #e5e7eb;
        }
        
        .timeline-item:last-child::after {
            display: none;
        }
        
        .timeline-content {
            background: #f9fafb;
            padding: 15px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
   
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-shop"></i> MyShop
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Home</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> Cart
                            <span class="cart-badge">{{ $cartCount }}</span>
                        </a>
                    </li>
                    
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                @if(auth()->user()->profile_picture)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ auth()->user()->name }}" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; margin-right: 8px; border: 2px solid white;">
                                @else
                                    <i class="bi bi-person-circle"></i>
                                @endif
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-box-seam"></i> Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Order Details -->
    <div class="container my-5">
        <!-- Back Button -->
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>

        <!-- Order Header -->
        <div class="order-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1><i class="bi bi-receipt"></i> Order {{ $order->id }}</h1>
                    <p class="mb-0 mt-2">
                        <i class="bi bi-calendar"></i> Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}
                    </p>
                </div>
                <div>
                    <span class="badge-status badge-{{ strtolower($order->status) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="order-info-grid">
                <div class="info-item">
                    <div class="info-label">Order Total</div>
                    <div class="info-value">GH₵{{ number_format($order->grand_total, 2) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Payment Method</div>
                    <div class="info-value">{{ ucfirst($order->payment_method) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Payment Status</div>
                    <div class="info-value">{{ ucfirst($order->payment_status) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Shipping Method</div>
                    <div class="info-value">{{ ucfirst($order->shipping_method) }}</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Order Items -->
            <div class="col-lg-8">
                <div class="order-detail-card">
                    <h4 class="mb-4"><i class="bi bi-box-seam"></i> Order Items</h4>
                    
                    @foreach($order->items as $item)
                        <div class="product-item">
                            <div class="product-image">
                                @if($item->product && $item->product->image && is_array($item->product->image) && count($item->product->image) > 0)
                                    <img src="{{ asset('storage/' . $item->product->image[0]) }}" alt="{{ $item->product->name }}">
                                @else
                                    <i class="bi bi-box"></i>
                                @endif
                            </div>
                            <div class="product-details">
                                <div class="product-name">{{ $item->product->name ?? 'Product' }}</div>
                                <div class="product-price">Unit Price: GH₵{{ number_format($item->unit_amount, 2) }}</div>
                                <div class="product-quantity">
                                    <i class="bi bi-cart"></i> Quantity: {{ $item->quantity }}
                                </div>
                            </div>
                            <div class="product-total">
                                GH₵{{ number_format($item->total_amount, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary & Timeline -->
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="order-detail-card">
                    <h5 class="mb-4"><i class="bi bi-calculator"></i> Order Summary</h5>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>GH₵{{ number_format($order->items->sum('total_amount'), 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>GH₵{{ number_format($order->shipping_amount, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Total</span>
                        <span>GH₵{{ number_format($order->grand_total, 2) }}</span>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="order-detail-card">
                    <h5 class="mb-4"><i class="bi bi-clock-history"></i> Order Timeline</h5>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <strong>Order Placed</strong>
                                <div class="text-muted small">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                            </div>
                        </div>
                        @if($order->status != 'new')
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <strong>Order {{ ucfirst($order->status) }}</strong>
                                <div class="text-muted small">{{ $order->updated_at->format('M d, Y h:i A') }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Notes -->
                @if($order->notes)
                <div class="order-detail-card">
                    <h5 class="mb-3"><i class="bi bi-sticky"></i> Notes</h5>
                    <p class="text-muted mb-0">{{ $order->notes }}</p>
                </div>
                @endif

                <!-- Actions -->
                <div class="order-detail-card">
                    <h5 class="mb-3"><i class="bi bi-gear"></i> Actions</h5>
                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-x-circle"></i> Cancel Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="text-center py-3">
                <p class="mb-0 text-muted">&copy; 2025 MyShop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <!-- Auto-refresh when order is delivered -->
    <script>
        // Current order status
        let currentStatus = '{{ $order->status }}';
        
        // Only start polling if order is not yet delivered or cancelled
        if (currentStatus !== 'delivered' && currentStatus !== 'cancelled') {
            // Check order status every 10 seconds
            const statusCheckInterval = setInterval(function() {
                fetch('{{ route("orders.checkStatus", $order->id) }}', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // If status changed to delivered, show notification and refresh
                    if (data.status === 'delivered' && currentStatus !== 'delivered') {
                        // Clear the interval
                        clearInterval(statusCheckInterval);
                        
                        // Show success notification
                        alert('🎉 Great news! Your order has been delivered!\n\nThe page will refresh to show the updated status.');
                        
                        // Refresh the page
                        location.reload();
                    }
                    // Update current status for next check
                    else if (data.status !== currentStatus) {
                        currentStatus = data.status;
                        
                        // Show notification for status change
                        const statusMessages = {
                            'processing': '📦 Your order is now being processed!',
                            'shipped': '🚚 Your order has been shipped!',
                            'cancelled': '❌ Your order has been cancelled.'
                        };
                        
                        if (statusMessages[data.status]) {
                            alert(statusMessages[data.status] + '\n\nThe page will refresh to show the updated status.');
                            location.reload();
                        }
                    }
                })
                .catch(error => {
                    console.error('Error checking order status:', error);
                });
            }, 10000); // Check every 10 seconds
            
            // Add visual indicator that status is being monitored
            const statusBadge = document.querySelector('.badge-status');
            if (statusBadge && currentStatus !== 'delivered') {
                const indicator = document.createElement('span');
                indicator.innerHTML = ' <i class="bi bi-arrow-clockwise" style="animation: spin 2s linear infinite;"></i>';
                indicator.title = 'Auto-updating status';
                statusBadge.appendChild(indicator);
                
                // Add CSS animation for spinning icon
                const style = document.createElement('style');
                style.textContent = '@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }';
                document.head.appendChild(style);
            }
        }
    </script>
</body>
</html>
