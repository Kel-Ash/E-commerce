<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment - Complete Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 15px;
        }
        .checkout-header {
            background: var(--bs-primary);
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
        .step.completed .step-number {
            background: #10b981;
            color: white;
        }
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .payment-method {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-method:hover {
            border-color: #3b82f6;
            background: #f0f9ff;
        }
        .payment-method input[type="radio"] {
            width: 20px;
            height: 20px;
        }
        .payment-method.selected {
            border-color: #3b82f6;
            background: #f0f9ff;
        }
        .address-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }
    </style>
</head>
<body class="bg-light">
    <div class="checkout-container">
        <div class="checkout-header">
            <h1><i class="bi bi-credit-card"></i> Payment</h1>
            <p class="mb-0">Choose your payment method and complete your order</p>
        </div>

        <div class="checkout-step">
            <div class="step completed">
                <div class="step-number"><i class="bi bi-check"></i></div>
                <span>Shipping Address</span>
            </div>
            <div class="step active">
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
                <!-- Shipping Address Review -->
                <div class="form-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="bi bi-geo-alt-fill text-primary"></i> Shipping Address</h5>
                        <a href="{{ route('checkout.index', $order->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </div>
                    <div class="address-box">
                        <strong>{{ $order->address->fullname }}</strong>
                        <p class="mb-1 mt-2">{{ $order->address->phone }}</p>
                        <p class="mb-0">{{ $order->address->full_address }}</p>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="form-card">
                    <h5 class="mb-4"><i class="bi bi-wallet2 text-primary"></i> Payment Method</h5>
                    
                    <form id="paymentForm">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        
                        <div class="payment-method" data-method="cash">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="payment_method" value="cash" id="cash" required>
                                <label class="ms-3 flex-grow-1" for="cash">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-cash-coin fs-2 text-success me-3"></i>
                                        <div>
                                            <strong>Cash on Delivery</strong>
                                            <div class="text-muted small">Pay when you receive your order</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="payment-method" data-method="card">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="payment_method" value="card" id="card">
                                <label class="ms-3 flex-grow-1" for="card">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-credit-card fs-2 text-primary me-3"></i>
                                        <div>
                                            <strong>Credit/Debit Card</strong>
                                            <div class="text-muted small">Visa, Mastercard, Verve</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="payment-method" data-method="mobile_money">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="payment_method" value="mobile_money" id="mobile_money">
                                <label class="ms-3 flex-grow-1" for="mobile_money">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-phone fs-2 text-warning me-3"></i>
                                        <div>
                                            <strong>Mobile Money</strong>
                                            <div class="text-muted small">MTN, Vodafone, AirtelTigo</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- Mobile Money Details (Hidden by default) -->
                            <div id="mobileMoneyDetails" style="display: none;" class="mt-3 ps-5">
                                <div class="mb-3">
                                    <label class="form-label">Select Provider</label>
                                    <select name="mobile_provider" id="mobileProvider" class="form-select">
                                        <option value="">Choose provider...</option>
                                        <option value="mtn">MTN Mobile Money</option>
                                        <option value="vodafone">Vodafone Cash</option>
                                        <option value="airteltigo">AirtelTigo Money</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="tel" name="mobile_number" id="mobileNumber" class="form-control" placeholder="e.g. 0244123456">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Place Order - GH₵{{ number_format($order->grand_total, 2) }}
                            </button>
                            <a href="{{ route('checkout.index', $order->id) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Address
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="form-card">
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
                        <div class="d-flex justify-content-between border-top pt-3 mt-3">
                            <strong class="h5">Total:</strong>
                            <strong class="h5 text-success">GH₵{{ number_format($order->grand_total, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Highlight selected payment method
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;
                
                // Show/hide mobile money details
                const mobileMoneyDetails = document.getElementById('mobileMoneyDetails');
                if (this.dataset.method === 'mobile_money') {
                    mobileMoneyDetails.style.display = 'block';
                } else {
                    mobileMoneyDetails.style.display = 'none';
                }
            });
        });

        // Submit payment
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (!paymentMethod) {
                alert('Please select a payment method');
                return;
            }
            
            // Validate mobile money fields if selected
            if (paymentMethod.value === 'mobile_money') {
                const provider = document.getElementById('mobileProvider').value;
                const mobileNumber = document.getElementById('mobileNumber').value;
                
                if (!provider) {
                    alert('Please select a mobile money provider');
                    return;
                }
                
                if (!mobileNumber || mobileNumber.length < 10) {
                    alert('Please enter a valid mobile number');
                    return;
                }
                
                // Show mobile money prompt
                const providerName = document.getElementById('mobileProvider').selectedOptions[0].text;
                const totalAmount = '{{ number_format($order->grand_total, 2) }}';
                
                if (confirm(`A payment prompt will be sent to ${mobileNumber} via ${providerName}.\n\nAmount: GH₵${totalAmount}\n\nPlease approve the transaction on your phone to complete the order.`)) {
                    processOrder(this);
                }
                return;
            }
            
            // Process other payment methods
            processOrder(this);
        });
        
        function processOrder(form) {
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing Order...';
            
            fetch('{{ route("checkout.process") }}', {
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
                    const paymentMethod = formData.get('payment_method');
                    
                    if (paymentMethod === 'mobile_money') {
                        alert('✅ ' + data.message + '\n\n📱 Please check your phone and approve the payment prompt to complete your order.');
                    } else {
                        alert(data.message);
                    }
                    
                    window.location.href = data.redirect;
                } else {
                    alert(data.message || 'Error processing order');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Place Order - GH₵{{ number_format($order->grand_total, 2) }}';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error processing order. Please try again.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Place Order - GH₵{{ number_format($order->grand_total, 2) }}';
            });
        }
    </script>
</body>
</html>
