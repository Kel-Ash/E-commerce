<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MyShop</title>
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
                        <a class="nav-link" href="#">Deals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> Cart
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

    <!-- About Hero Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">About MyShop</h1>
                    <p class="lead text-muted">Your trusted online shopping destination since 2020</p>
                </div>
                <div class="col-lg-6">
                    <i class="bi bi-shop-window text-primary" style="font-size: 10rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="mb-4 text-center">Our Story</h2>
                    <p class="text-muted mb-4">
                        Founded in 2020, MyShop has grown from a small startup to one of the most trusted online retailers. 
                        We started with a simple mission: to provide quality products at affordable prices while delivering 
                        an exceptional shopping experience to our customers.
                    </p>
                    <p class="text-muted mb-4">
                        Today, we serve thousands of satisfied customers worldwide, offering a curated selection of products 
                        across multiple categories including electronics, fashion, home & living, and sports & outdoors. 
                        Our commitment to quality and customer satisfaction has remained unchanged since day one.
                    </p>
                    <p class="text-muted">
                        We believe that online shopping should be easy, secure, and enjoyable. That's why we've built a 
                        platform that prioritizes user experience, offers competitive prices, and provides reliable customer 
                        support whenever you need it.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="mb-5 text-center">Our Core Values</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-shield-check text-primary mb-3" style="font-size: 3rem;"></i>
                            <h4>Quality Assurance</h4>
                            <p class="text-muted">We carefully select and verify every product to ensure it meets our high standards of quality.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-heart text-danger mb-3" style="font-size: 3rem;"></i>
                            <h4>Customer First</h4>
                            <p class="text-muted">Your satisfaction is our priority. We're here to make your shopping experience exceptional.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-lightning-charge text-warning mb-3" style="font-size: 3rem;"></i>
                            <h4>Fast & Reliable</h4>
                            <p class="text-muted">Quick shipping, easy returns, and responsive support - we value your time.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-5 text-center">Why Choose MyShop?</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5>Wide Product Selection</h5>
                            <p class="text-muted mb-0">Thousands of products across multiple categories to choose from.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5>Competitive Prices</h5>
                            <p class="text-muted mb-0">Great deals and regular promotions to help you save money.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5>Secure Shopping</h5>
                            <p class="text-muted mb-0">Your payment information is protected with industry-leading security.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5>Fast Shipping</h5>
                            <p class="text-muted mb-0">Quick and reliable delivery to your doorstep.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5>Easy Returns</h5>
                            <p class="text-muted mb-0">Hassle-free return policy for your peace of mind.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5>24/7 Support</h5>
                            <p class="text-muted mb-0">Our customer support team is always ready to help you.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">10K+</h2>
                    <p class="mb-0">Happy Customers</p>
                </div>
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">5K+</h2>
                    <p class="mb-0">Products</p>
                </div>
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">50+</h2>
                    <p class="mb-0">Countries Served</p>
                </div>
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">4.8</h2>
                    <p class="mb-0">Average Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="mb-4">Ready to Start Shopping?</h2>
                    <p class="lead text-muted mb-4">Join thousands of satisfied customers and experience the best online shopping.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary btn-lg me-2">
                        <i class="bi bi-shop"></i> Shop Now
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-envelope"></i> Contact Us
                    </a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+Y6G3bW7WYE3UGW/j9F9i2D4A2X8E" crossorigin="anonymous"></script>
    
    <!-- Newsletter Subscription Script -->
    <script>
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const emailInput = document.getElementById('newsletterEmail');
                const submitBtn = document.getElementById('subscribeBtn');
                const messageDiv = document.getElementById('newsletterMessage');
                const email = emailInput.value.trim();
                
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i>';
                messageDiv.innerHTML = '';
                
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
                        messageDiv.innerHTML = '<div class="alert alert-success alert-dismissible fade show py-2 px-3" role="alert">' +
                            '<i class="bi bi-check-circle-fill"></i> ' + data.message +
                            '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" style="padding: 0.5rem;"></button></div>';
                        emailInput.value = '';
                        setTimeout(() => {
                            const alert = messageDiv.querySelector('.alert');
                            if (alert) {
                                alert.classList.remove('show');
                                setTimeout(() => messageDiv.innerHTML = '', 150);
                            }
                        }, 5000);
                    } else {
                        messageDiv.innerHTML = '<div class="alert alert-warning alert-dismissible fade show py-2 px-3" role="alert">' +
                            '<i class="bi bi-exclamation-triangle-fill"></i> ' + data.message +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.5rem;"></button></div>';
                    }
                })
                .catch(error => {
                    messageDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show py-2 px-3" role="alert">' +
                        '<i class="bi bi-x-circle-fill"></i> Something went wrong. Please try again.' +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.5rem;"></button></div>';
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-send"></i>';
                });
            });
        }
    </script>
</body>
</html>
