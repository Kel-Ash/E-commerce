<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - Add Shipping Address</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 15px;
        }
        .checkout-header {
            background:var(--bs-primary);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .checkout-step {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        .step {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .step.active .step-number {
            background: #3b82f6;
            color: white;
        }
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .order-summary {
            background: #f9fafb;
            border-radius: 15px;
            padding: 25px;
            border: 2px solid #e5e7eb;
        }
    </style>
</head>
<body class="bg-light">
    <div class="checkout-container">
        <div class="checkout-header">
            <h1><i class="bi bi-cart-check"></i> Checkout</h1>
            <p class="mb-0">Complete your order by providing shipping details</p>
        </div>

        <div class="checkout-step">
            <div class="step active">
                <div class="step-number">1</div>
                <span>Shipping Address</span>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <span>Payment</span>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <span>Confirmation</span>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="form-card">
                    <h4 class="mb-4"><i class="bi bi-geo-alt-fill text-primary"></i> Shipping Address</h4>
                    
                    <form id="addressForm">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control" 
                                       value="{{ $address->first_name ?? '' }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" 
                                       value="{{ $address->last_name ?? '' }}" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" 
                                       value="{{ $address->phone ?? '' }}" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Street Address *</label>
                                <textarea name="street_address" class="form-control" rows="2" required>{{ $address->street_address ?? '' }}</textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" 
                                       value="{{ $address->city ?? '' }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State/Region *</label>
                                <input type="text" name="state" class="form-control" 
                                       value="{{ $address->state ?? '' }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Zip/Postal Code</label>
                                <input type="text" name="zip_code" class="form-control" 
                                       value="{{ $address->zip_code ?? '' }}">
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-arrow-right-circle"></i> Continue to Payment
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Shopping
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="order-summary">
                    <h5 class="mb-4"><i class="bi bi-receipt"></i> Order Summary</h5>
                    
                    <div class="mb-3">
                        @foreach($order->items as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <div>
                                <strong>{{ $item->product->name ?? 'Product' }}</strong>
                                <div class="text-muted small">Qty: {{ $item->quantity }}</div>
                            </div>
                            <div>GH₵{{ number_format($item->total_amount, 2) }}</div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>GH₵{{ number_format($order->items->sum('total_amount'), 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>GH₵{{ number_format($order->shipping_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> 
                                Free shipping on orders over GH₵100
                            </small>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3 mt-3">
                            <strong class="h5">Total:</strong>
                            <strong class="h5 text-primary">GH₵{{ number_format($order->grand_total, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('addressForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
            
            fetch('{{ route("checkout.saveAddress") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message || 'Error saving address');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-arrow-right-circle"></i> Continue to Payment';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error saving address. Please try again.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-arrow-right-circle"></i> Continue to Payment';
            });
        });
    </script>
</body>
</html>
