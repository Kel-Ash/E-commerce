<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MyShop</title>
    <!-- Bootstrap CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
    <style>
        .dashboard-sidebar {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            height: 100%;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 10px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 15px;
            color: #374151;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--primary-color);;
            color: white;
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 15px;
            height: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
        
        .stat-icon.orders {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stat-icon.cart {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .stat-icon.wishlist {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        
        .stat-icon.wallet {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
            word-break: break-word;
            overflow-wrap: break-word;
            line-height: 1.2;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 0.85rem;
        }
        
        .recent-orders {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 25px;
        }
        
        .order-item {
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 0;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .badge-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .badge-shipped {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-delivered {
            background: #d1fae5;
            color: #065f46;
        }
        
        .page-header {
            background: var(--primary-color);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 15px;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 15px;
            overflow: hidden;
        }
        
        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .navbar-profile-pic {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
            border: 2px solid white;
        }
        
        .nav-link .bi-person-circle {
            font-size: 1.5rem;
            margin-right: 5px;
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
                    <li class="nav-item">
                        <a class="nav-link" href="#">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Deals</a>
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
                                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ auth()->user()->name }}" class="navbar-profile-pic">
                                @else
                                    <i class="bi bi-person-circle"></i>
                                @endif
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-box-seam"></i> Orders</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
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
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container my-5">
        <!-- Welcome Header -->
        <div class="page-header">
            <div class="container text-center">
                <div class="user-avatar mx-auto">
                    @if(auth()->user()->profile_picture)
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ auth()->user()->name }}">
                    @else
                        <i class="bi bi-person-fill"></i>
                    @endif
                </div>
                <h1>Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="mb-0">Manage your orders, wishlist, and account settings</p>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="dashboard-sidebar">
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('dashboard') }}" class="active">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('orders.index') }}">
                                <i class="bi bi-box-seam"></i> My Orders
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="bi bi-heart"></i> Wishlist
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('addresses.index') }}">
                                <i class="bi bi-geo-alt"></i> Addresses
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i> Profile Settings
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.edit') }}#change-password">
                                <i class="bi bi-lock"></i> Change Password
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" style="all: unset; width: 100%;">
                                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </a>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="dashboard-card">
                            <div class="stat-icon orders">
                                <i class="bi bi-bag-check"></i>
                            </div>
                            <div class="stat-value">{{ $totalOrders }}</div>
                            <div class="stat-label">Total Orders</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="dashboard-card">
                            <div class="stat-icon cart">
                                <i class="bi bi-cart4"></i>
                            </div>
                            <div class="stat-value">{{ $cartItemsCount }}</div>
                            <div class="stat-label">Cart Items</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="dashboard-card">
                            <div class="stat-icon wishlist">
                                <i class="bi bi-heart-fill"></i>
                            </div>
                            <div class="stat-value">0</div>
                            <div class="stat-label">Wishlist</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="dashboard-card">
                            <div class="stat-icon wallet">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div class="stat-value">GH₵{{ number_format($totalSpent, 2) }}</div>
                            <div class="stat-label">Total Spent</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="recent-orders">
                    <h4 class="mb-4">
                        <i class="bi bi-clock-history"></i> Recent Orders
                    </h4>
                    
                    @if($recentOrders->count() > 0)
                        @foreach($recentOrders as $order)
                        <div class="order-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Order #{{ $order->id }}</h6>
                                <small class="text-muted">Placed on {{ $order->created_at->format('M d, Y') }}</small>
                                <div class="mt-1">
                                    <small class="text-muted">{{ $order->items->count() }} item(s)</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge-status badge-{{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span>
                                <div class="mt-2"><strong>GH₵{{ number_format($order->grand_total, 2) }}</strong></div>
                                <div class="mt-2">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        @if($orders->count() > 5)
                        <div class="text-center mt-4">
                            <a href="{{ route('orders.index') }}" class="btn btn-primary">
                                <i class="bi bi-box-seam"></i> View All Orders
                            </a>
                        </div>
                        @endif
                    @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #d1d5db;"></i>
                        <p class="text-muted mt-3">No orders yet</p>
                        <a href="{{ url('/') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-bag-plus"></i> Start Shopping
                        </a>
                    </div>
                    @endif
                    -->
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="dashboard-card text-center">
                            <i class="bi bi-geo-alt" style="font-size: 3rem; color: var(--primary-color);"></i>
                            <h5 class="mt-3">Manage Addresses</h5>
                            <p class="text-muted small">Add or edit your delivery addresses</p>
                            <button class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-plus-circle"></i> Add Address
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="dashboard-card text-center">
                            <i class="bi bi-person-circle" style="font-size: 3rem; color: var(--primary-color);"></i>
                            <h5 class="mt-3">Account Settings</h5>
                            <p class="text-muted small">Update your profile and preferences</p>
                            <button class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-gear"></i> Edit Profile
                            </button>
                        </div>
                    </div>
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
</body>
</html>
