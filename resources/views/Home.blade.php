<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Your Premier Online Store</title>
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
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('deals') }}">Deals</a>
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
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Welcome to MyShop</h1>
                    <p>Discover amazing products at unbeatable prices. Shop the latest trends and enjoy fast, free shipping on orders over $50!</p>
                    <a href="#products" class="btn btn-warning btn-lg text-white">
                        <i class="bi bi-bag-check"></i> Shop Now
                    </a>
                    <a href="#categories" class="btn btn-outline-light btn-lg ms-3">
                        Browse Categories
                    </a>
                </div>
                <div class="col-lg-6 text-center d-none d-lg-block">
                    <i class="bi bi-cart4" style="font-size: 15rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="container mb-5">
        <div class="text-center mb-5">
            <h2 class="section-title">Shop by Category</h2>
        </div>
        <div class="row g-3">
            <!-- All Products Category -->
            <div class="col-lg col-md-4 col-sm-6">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <div class="card category-card {{ !request('category') ? 'border-primary border-3' : '' }}">
                        <div class="card-body" style="background:var(--secondary-color);">
                            <div class="category-icon">
                                <i class="bi bi-grid-fill text-white"></i>
                            </div>
                            <h4 class="text-white">All Products</h4>
                            <p class="mb-0 text-white">View everything</p>
                        </div>
                    </div>
                </a>
            </div>
            @forelse($categories as $category)
            <div class="col-lg col-md-4 col-sm-6">
                <a href="{{ route('home', ['category' => $category->slug]) }}#products" class="text-decoration-none">
                    <div class="card category-card {{ request('category') == $category->slug ? 'border-primary border-3' : '' }}">
                        @if($category->image)
                        <!-- Category with image background -->
                        <div class="card-body" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ asset('storage/' . $category->image) }}'); background-size: cover; background-position: center;">
                            <div class="category-icon">
                                <i class="bi bi-tag"></i>
                            </div>
                            <h4 class="text-white">{{ $category->name }}</h4>
                            <p class="mb-0 text-white">{{ $category->description ?? 'Explore our collection' }}</p>
                        </div>
                        @else
                        <!-- Category without image -->
                        <div class="card-body">
                            <div class="category-icon">
                                <i class="bi bi-tag"></i>
                            </div>
                            <h4>{{ $category->name }}</h4>
                            <p class="mb-0">{{ $category->description ?? 'Explore our collection' }}</p>
                        </div>
                        @endif
                    </div>
                </a>
            </div>
            @empty
            <!-- Fallback categories if database is empty -->
            <div class="col-lg col-md-4 col-sm-6">
                <div class="card category-card">
                    <div class="card-body">
                        <div class="category-icon">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h4>Electronics</h4>
                        <p class="mb-0">Latest gadgets & tech</p>
                    </div>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6">
                <div class="card category-card">
                    <div class="card-body" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="category-icon">
                            <i class="bi bi-handbag"></i>
                        </div>
                        <h4>Fashion</h4>
                        <p class="mb-0">Trendy clothing & accessories</p>
                    </div>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6">
                <div class="card category-card">
                    <div class="card-body" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="category-icon">
                            <i class="bi bi-house-door"></i>
                        </div>
                        <h4>Home & Living</h4>
                        <p class="mb-0">Beautiful home essentials</p>
                    </div>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6">
                <div class="card category-card">
                    <div class="card-body" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <div class="category-icon">
                            <i class="bi bi-controller"></i>
                        </div>
                        <h4>Sports</h4>
                        <p class="mb-0">Gear for active lifestyle</p>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="products" class="container mb-5">
        <div class="text-center mb-5">
            <h2 class="section-title">
                @if(request('category'))
                    {{ ucfirst(str_replace('-', ' ', request('category'))) }} Products
                @else
                    Featured Products
                @endif
            </h2>
            <p class="text-muted">
                @if(request('category'))
                    Showing all products in {{ ucfirst(str_replace('-', ' ', request('category'))) }} category
                @else
                    Check out our best-selling items
                @endif
            </p>
        </div>
        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-lg col-md-4 col-sm-6">
                <div class="card product-card">
                    <div class="position-relative">
                        @if(!$product->in_stock)
                        <span class="badge-sale" style="background: #dc3545;">OUT OF STOCK</span>
                        @elseif($product->on_sale)
                        <span class="badge-sale">SALE</span>
                        @elseif($product->is_featured)
                        <span class="badge-sale">NEW</span>
                        @endif
                        <div class="product-img {{ !$product->in_stock ? 'opacity-50' : '' }}">
                            @if($product->image && is_array($product->image) && count($product->image) > 0)
                                <img src="{{ asset('storage/' . $product->image[0]) }}" alt="{{ $product->name }}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                            @else
                                <i class="bi bi-box-seam"></i>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 50) }}</p>
                        <div class="mb-3">
                            <span class="price">GH₵{{ number_format($product->price, 2) }}</span>
                            @if($product->on_sale && $product->sale_price)
                                <span class="old-price ms-2">GH₵{{ number_format($product->sale_price, 2) }}</span>
                            @endif
                            @if(!$product->in_stock)
                                <span class="badge bg-danger ms-2">Not Available</span>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            @if($product->in_stock)
                            <button class="btn btn-primary flex-fill add-to-cart-btn" 
                                data-product-id="{{ $product->id }}" 
                                data-product-name="{{ $product->name }}" 
                                data-product-price="{{ $product->price }}">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                            @else
                            <button class="btn btn-secondary flex-fill" disabled>
                                <i class="bi bi-x-circle"></i> Out of Stock
                            </button>
                            @endif
                            <button class="btn btn-outline-secondary">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <!-- Fallback message if no products -->
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
                <h4 class="mt-3 text-muted">No Products Available</h4>
                <p class="text-muted">Products will appear here once they are added to the store.</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Features Section -->
    <section class="container mb-5">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4">
                    <i class="bi bi-truck" style="font-size: 3rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">Free Shipping</h5>
                    <p class="text-muted small">On orders over $50</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <i class="bi bi-arrow-clockwise" style="font-size: 3rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">Easy Returns</h5>
                    <p class="text-muted small">30-day return policy</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <i class="bi bi-shield-check" style="font-size: 3rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">Secure Payment</h5>
                    <p class="text-muted small">100% secure transactions</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <i class="bi bi-headset" style="font-size: 3rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">24/7 Support</h5>
                    <p class="text-muted small">Dedicated customer service</p>
                </div>
            </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <!-- Add to Cart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
            
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = this.getAttribute('data-product-price');
                    
                    // Show loading state
                    const originalContent = this.innerHTML;
                    this.disabled = true;
                    this.innerHTML = '<i class="bi bi-hourglass-split"></i> Adding...';
                    
                    // Send AJAX request to add to cart
                    fetch('{{ route('cart.add') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            product_name: productName,
                            product_price: productPrice,
                            quantity: 1
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            this.innerHTML = '<i class="bi bi-check-circle"></i> Added!';
                            this.classList.remove('btn-primary');
                            this.classList.add('btn-success');
                            
                            // Update cart badge
                            const cartBadges = document.querySelectorAll('.cart-badge');
                            cartBadges.forEach(badge => {
                                badge.textContent = data.cart_count;
                            });
                            
                            // Reset button after 2 seconds
                            setTimeout(() => {
                                this.innerHTML = originalContent;
                                this.classList.remove('btn-success');
                                this.classList.add('btn-primary');
                                this.disabled = false;
                            }, 2000);
                        } else {
                            // Show error message
                            alert(data.message);
                            this.innerHTML = originalContent;
                            this.disabled = false;
                        }
                    })
                    .catch(error => {
                        // Handle authentication error (401)
                        if (error.message.includes('401')) {
                            // Show modal or redirect to login
                            if (confirm('Please login or register to add items to your cart. Would you like to login now?')) {
                                window.location.href = '{{ route('login') }}';
                            } else {
                                this.innerHTML = originalContent;
                                this.disabled = false;
                            }
                        } else {
                            // Network or other error
                            fetch('{{ route('cart.add') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    product_id: productId,
                                    product_name: productName,
                                    product_price: productPrice,
                                    quantity: 1
                                })
                            })
                            .then(response => {
                                if (response.status === 401) {
                                    return response.json().then(data => {
                                        if (confirm(data.message + '. Would you like to login now?')) {
                                            window.location.href = data.redirect;
                                        } else {
                                            this.innerHTML = originalContent;
                                            this.disabled = false;
                                        }
                                    });
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data && data.success) {
                                    this.innerHTML = '<i class="bi bi-check-circle"></i> Added!';
                                    this.classList.remove('btn-primary');
                                    this.classList.add('btn-success');
                                    
                                    const cartBadges = document.querySelectorAll('.cart-badge');
                                    cartBadges.forEach(badge => {
                                        badge.textContent = data.cart_count;
                                    });
                                    
                                    setTimeout(() => {
                                        this.innerHTML = originalContent;
                                        this.classList.remove('btn-success');
                                        this.classList.add('btn-primary');
                                        this.disabled = false;
                                    }, 2000);
                                }
                            })
                            .catch(() => {
                                this.innerHTML = originalContent;
                                this.disabled = false;
                            });
                        }
                    });
                });
            });
        });

        // Newsletter Subscription
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const emailInput = document.getElementById('newsletterEmail');
                const submitBtn = document.getElementById('subscribeBtn');
                const messageDiv = document.getElementById('newsletterMessage');
                const email = emailInput.value.trim();
                
                // Disable button and show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i>';
                messageDiv.innerHTML = '';
                
                // Send AJAX request
                fetch('{{ route('newsletter.subscribe') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Success message
                        messageDiv.innerHTML = '<div class="alert alert-success alert-dismissible fade show py-2 px-3" role="alert">' +
                            '<i class="bi bi-check-circle-fill"></i> ' + data.message +
                            '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" style="padding: 0.5rem;"></button>' +
                            '</div>';
                        emailInput.value = '';
                        
                        // Auto-hide after 5 seconds
                        setTimeout(() => {
                            const alert = messageDiv.querySelector('.alert');
                            if (alert) {
                                alert.classList.remove('show');
                                setTimeout(() => messageDiv.innerHTML = '', 150);
                            }
                        }, 5000);
                    } else {
                        // Error message
                        messageDiv.innerHTML = '<div class="alert alert-warning alert-dismissible fade show py-2 px-3" role="alert">' +
                            '<i class="bi bi-exclamation-triangle-fill"></i> ' + data.message +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.5rem;"></button>' +
                            '</div>';
                    }
                })
                .catch(error => {
                    // Network error
                    messageDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show py-2 px-3" role="alert">' +
                        '<i class="bi bi-x-circle-fill"></i> Something went wrong. Please try again.' +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.5rem;"></button>' +
                        '</div>';
                })
                .finally(() => {
                    // Reset button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-send"></i>';
                });
            });
        }
    </script>
</body>
</html>