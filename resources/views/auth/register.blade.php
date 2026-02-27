<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MyShop</title>
    <!-- Bootstrap CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
    <style>
        .register-container {
            min-height: 100vh;
            background: whitesmoke;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }
        
        .register-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            padding: 20px;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 15px;
        }
        
        .register-header h1 {
            color: #2563eb;
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .register-header p {
            color: #6b7280;
            font-size: 0.75rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 4px;
            font-size: 0.75rem;
        }
        
        .form-control {
            border-radius: 6px;
            padding: 6px 10px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s;
            font-size: 0.8rem;
        }
        
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            font-size: 0.8rem;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(37, 99, 235, 0.3);
        }
        
        .divider {
            text-align: center;
            margin: 12px 0;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e5e7eb;
        }
        
        .divider span {
            background: white;
            padding: 0 10px;
            position: relative;
            color: #6b7280;
            font-size: 0.7rem;
        }
        
        .alert {
            border-radius: 6px;
            border: none;
            font-size: 0.75rem;
            padding: 8px;
            margin-bottom: 12px;
        }
        
        .input-group-text {
            background: transparent;
            border: 2px solid #e5e7eb;
            border-right: none;
            border-radius: 6px 0 0 6px;
            font-size: 0.8rem;
            padding: 6px 10px;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 6px 6px 0;
        }
        
        .input-group:focus-within .input-group-text {
            border-color: #2563eb;
        }
        
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            z-index: 10;
            font-size: 0.8rem;
        }
        
        .password-field {
            position: relative;
        }
        
        .mb-3 {
            margin-bottom: 0.6rem !important;
        }
        
        .mb-4 {
            margin-bottom: 0.8rem !important;
        }
        
        a {
            font-size: 0.8rem;
        }
        
        .btn-outline-primary {
            font-size: 0.8rem;
            padding: 8px 20px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1><i class="bi bi-shop"></i> MyShop</h1>
                <p>Create your account to start shopping</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="bi bi-person"></i> Full Name
                    </label>
                    <input 
                        id="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        placeholder="Enter your full name"
                    />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="bi bi-envelope"></i> Email Address
                    </label>
                    <input 
                        id="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="username"
                        placeholder="your.email@example.com"
                    />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock"></i> Password
                    </label>
                    <div class="password-field">
                        <input 
                            id="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            type="password" 
                            name="password" 
                            required 
                            autocomplete="new-password"
                            placeholder="Create a strong password"
                        />
                        <i class="bi bi-eye password-toggle" id="togglePassword"></i>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Minimum 8 characters</small>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        <i class="bi bi-lock-fill"></i> Confirm Password
                    </label>
                    <div class="password-field">
                        <input 
                            id="password_confirmation" 
                            class="form-control" 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password"
                            placeholder="Re-enter your password"
                        />
                        <i class="bi bi-eye password-toggle" id="togglePasswordConfirm"></i>
                    </div>
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn btn-primary btn-register">
                    <i class="bi bi-person-plus"></i> Create Account
                </button>

                <!-- Divider -->
                <div class="divider">
                    <span>Already have an account?</span>
                </div>

                <!-- Login Link -->
                <div class="text-center">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary w-100" style="border-radius: 10px;">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </a>
                </div>

                <!-- Back to Home -->
                <div class="text-center mt-3">
                    <a href="{{ url('/') }}" class="text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Back to Home
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <!-- Password Toggle Script -->
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
            const passwordInput = document.getElementById('password_confirmation');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>
