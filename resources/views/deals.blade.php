<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deals & Offers - MyShop</title>
    <!-- Bootstrap CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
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
                        <a class="nav-link active" href="{{ route('deals') }}">Deals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
                
                <!-- Search Form -->
                <form class="d-flex search-box me-3" action="{{ route('home') }}" method="GET">
                    <input class="form-control" type="search" name="search" placeholder="Search products..." aria-label="Search" value="{{ request('search') }}">
                    <button class="btn btn-warning text-white" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> Cart
                            @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-5 bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container text-white text-center">
            <h1 class="display-3 fw-bold mb-3">
                <i class="bi bi-tags-fill"></i> Amazing Deals & Offers
            </h1>
            <p class="lead mb-4">Save big on your favorite products! Limited time offers.</p>
            <div class="d-flex justify-content-center gap-4 mt-4">
                <div class="text-center">
                    <h3 class="fw-bold">{{ $saleProducts->count() }}</h3>
                    <small>Products on Sale</small>
                </div>
                <div class="text-center">
                    <h3 class="fw-bold">Up to {{ $saleProducts->max('discount_percentage') ?? 0 }}%</h3>
                    <small>Maximum Discount</small>
                </div>
                <div class="text-center">
                    <h3 class="fw-bold">{{ $activePromotions->count() }}</h3>
                    <small>Active Promotions</small>
                </div>
            </div>
        </div>
    </section>

    <!-- Active Promotions -->
    @if($activePromotions->count() > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="mb-4">
                <i class="bi bi-megaphone"></i> Current Promotions
            </h2>
            <div class="row g-4">
                @foreach($activePromotions as $promotion)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h4 class="card-title mb-2">{{ $promotion->name }}</h4>
                                    <p class="text-muted mb-0">{{ $promotion->description }}</p>
                                </div>
                                <span class="badge bg-danger fs-6">
                                    @if($promotion->type === 'percentage')
                                        {{ $promotion->value }}% OFF
                                    @elseif($promotion->type === 'fixed')
                                        GH₵{{ number_format($promotion->value, 2) }} OFF
                                    @else
                                        {{ strtoupper($promotion->type) }}
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center text-small">
                                <span class="text-muted">
                                    <i class="bi bi-calendar-event"></i>
                                    Valid until {{ $promotion->end_date->format('M d, Y') }}
                                </span>
                                @if($promotion->min_purchase_amount)
                                <span class="text-muted">
                                    Min: GH₵{{ number_format($promotion->min_purchase_amount, 2) }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Flash Deals (Ending Soon) -->
    @if($flashDeals->count() > 0)
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    <i class="bi bi-lightning-fill text-warning"></i> Flash Deals - Ending Soon!
                </h2>
                <span class="badge bg-danger">Limited Time</span>
            </div>
            <div class="row g-4">
                @foreach($flashDeals as $product)
                <div class="col-md-3">
                    <div class="card product-card border-0 shadow-sm h-100">
                        @if($product->image && is_array($product->image) && count($product->image) > 0)
                        <img src="{{ asset('storage/' . $product->image[0]) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                        
                        @if($product->discount_percentage)
                        <div class="sale-badge">
                            -{{ number_format($product->discount_percentage, 0) }}%
                        </div>
                        @endif
                        
                        @if($product->sale_end_date)
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-danger">
                                <i class="bi bi-clock"></i> Ends {{ $product->sale_end_date->format('M d') }}
                            </span>
                        </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start">{{ $product->categories->name ?? 'General' }}</span>
                            <h6 class="card-title">{{ $product->name }}</h6>
                            <div class="mt-auto">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <span class="product-price">GH₵{{ number_format($product->getCurrentPrice(), 2) }}</span>
                                        @if($product->on_sale && $product->sale_price)
                                        <span class="old-price ms-2">GH₵{{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                                @auth
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                    Login to Buy
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Featured Deals -->
    @if($featuredDeals->count() > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="mb-4">
                <i class="bi bi-star-fill text-warning"></i> Featured Deals
            </h2>
            <div class="row g-4">
                @foreach($featuredDeals as $product)
                <div class="col-md-4">
                    <div class="card product-card border-0 shadow-sm h-100">
                        @if($product->image && is_array($product->image) && count($product->image) > 0)
                        <img src="{{ asset('storage/' . $product->image[0]) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 250px; object-fit: cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                        
                        @if($product->discount_percentage)
                        <div class="sale-badge">
                            -{{ number_format($product->discount_percentage, 0) }}%
                        </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Featured</span>
                                <span class="badge bg-secondary">{{ $product->categories->name ?? 'General' }}</span>
                            </div>
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                            <div class="mt-auto">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <span class="product-price">GH₵{{ number_format($product->getCurrentPrice(), 2) }}</span>
                                        @if($product->on_sale && $product->sale_price)
                                        <span class="old-price ms-2">GH₵{{ number_format($product->price, 2) }}</span>
                                        <div class="text-success small fw-bold">
                                            Save GH₵{{ number_format($product->price - $product->getCurrentPrice(), 2) }}!
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @auth
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                    Login to Buy
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- All Sale Products -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">
                <i class="bi bi-percent"></i> All Products on Sale
            </h2>
            
            @if($saleProducts->count() > 0)
            <div class="row g-4">
                @foreach($saleProducts as $product)
                <div class="col-md-3">
                    <div class="card product-card border-0 shadow-sm h-100">
                        @if($product->image && is_array($product->image) && count($product->image) > 0)
                        <img src="{{ asset('storage/' . $product->image[0]) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                        
                        @if($product->discount_percentage)
                        <div class="sale-badge">
                            -{{ number_format($product->discount_percentage, 0) }}%
                        </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start">{{ $product->categories->name ?? 'General' }}</span>
                            <h6 class="card-title">{{ $product->name }}</h6>
                            <div class="mt-auto">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <span class="product-price">GH₵{{ number_format($product->getCurrentPrice(), 2) }}</span>
                                        @if($product->on_sale && $product->sale_price)
                                        <span class="old-price ms-2">GH₵{{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                                @auth
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                    Login to Buy
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">No Deals Available Right Now</h4>
                <p class="text-muted">Check back soon for amazing offers!</p>
                <a href="{{ url('/') }}" class="btn btn-primary mt-3">Browse All Products</a>
            </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h3 class="mb-3">Never Miss a Deal!</h3>
            <p class="mb-4">Subscribe to our newsletter and get notified about exclusive offers and promotions.</p>
            <form class="row g-3 justify-content-center">
                <div class="col-auto">
                    <input type="email" class="form-control form-control-lg" placeholder="Enter your email" style="min-width: 300px;">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-warning btn-lg text-white">
                        <i class="bi bi-bell-fill"></i> Subscribe
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5><i class="bi bi-shop"></i> MyShop</h5>
                    <p class="text-muted">Your one-stop shop for quality products at amazing prices. Shop with confidence!</p>
                    <div class="mt-3">
                        <a href="#" class="me-3"><i class="bi bi-facebook" style="font-size: 1.5rem;"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-twitter" style="font-size: 1.5rem;"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-instagram" style="font-size: 1.5rem;"></i></a>
                        <a href="#"><i class="bi bi-youtube" style="font-size: 1.5rem;"></i></a>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('about') }}">About Us</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li class="mb-2"><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li class="mb-2"><a href="{{ route('terms') }}">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Electronics</a></li>
                        <li class="mb-2"><a href="#">Fashion</a></li>
                        <li class="mb-2"><a href="#">Home & Living</a></li>
                        <li class="mb-2"><a href="#">Sports & Outdoors</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Newsletter</h5>
                    <p class="text-muted small">Subscribe to get special offers and updates.</p>
                    <form id="newsletterForm">
                        <div class="input-group mb-2">
                            <input type="email" id="newsletterEmail" class="form-control" placeholder="Your email" required>
                            <button class="btn btn-warning text-white" type="submit" id="subscribeBtn">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                        <div id="newsletterMessage" class="small mt-2"></div>
                    </form>
                </div>
            </div>
            <hr class="mt-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center py-3">
                <p class="mb-0 footer-copyright">&copy; 2025 MyShop. All rights reserved. Made with <i class="bi bi-heart-fill text-danger"></i> NodgodKeli</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+Y6G3bW7WYE3UGW/j9F9i2D4A2X8E" crossorigin="anonymous"></script>
</body>
</html>
