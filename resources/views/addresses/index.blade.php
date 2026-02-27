<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Addresses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .address-card {
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s;
            position: relative;
        }
        .address-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .address-card.default {
            border-color: #3b82f6;
            background: #f0f9ff;
        }
        .default-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #3b82f6;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .type-badge {
            background: #6366f1;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            display: inline-block;
            margin-bottom: 10px;
        }
        .page-header {
            background:  #6366f1;
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="mb-3">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-geo-alt-fill"></i> My Addresses</h1>
                    <p class="mb-0">Manage your shipping and billing addresses</p>
                </div>
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                    <i class="bi bi-plus-circle"></i> Add New Address
                </button>
            </div>
        </div>

        @if($addresses->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-house-slash" style="font-size: 4rem; color: #9ca3af;"></i>
                <h4 class="mt-3 text-muted">No addresses yet</h4>
                <p class="text-muted">Add your first address to get started</p>
                <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                    <i class="bi bi-plus-circle"></i> Add Address
                </button>
            </div>
        @else
            <div class="row">
                @foreach($addresses as $address)
                    <div class="col-md-6 mb-4">
                        <div class="address-card {{ $address->is_default ? 'default' : '' }}">
                            @if($address->is_default)
                                <span class="default-badge"><i class="bi bi-star-fill"></i> Default</span>
                            @endif
                            
                            <span class="type-badge">
                                <i class="bi bi-{{ $address->address_type == 'shipping' ? 'truck' : 'credit-card' }}"></i>
                                {{ ucfirst($address->address_type) }}
                            </span>

                            <h5 class="mb-3">{{ $address->fullname }}</h5>
                            
                            <p class="mb-1"><i class="bi bi-telephone-fill text-primary"></i> {{ $address->phone }}</p>
                            <p class="mb-1"><i class="bi bi-geo-alt-fill text-primary"></i> {{ $address->street_address }}</p>
                            <p class="mb-3"><i class="bi bi-pin-map-fill text-primary"></i> {{ $address->city }}, {{ $address->state }} {{ $address->zip_code }}</p>

                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary edit-address" data-id="{{ $address->id }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                
                                @if(!$address->is_default)
                                    <button class="btn btn-sm btn-outline-success set-default" data-id="{{ $address->id }}">
                                        <i class="bi bi-star"></i> Set Default
                                    </button>
                                @endif
                                
                                <button class="btn btn-sm btn-outline-danger delete-address" data-id="{{ $address->id }}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addAddressForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address Type *</label>
                                <select name="address_type" class="form-control" required>
                                    <option value="shipping">Shipping</option>
                                    <option value="billing">Billing</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Street Address *</label>
                                <textarea name="street_address" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State *</label>
                                <input type="text" name="state" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Zip Code *</label>
                                <input type="text" name="zip_code" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_default" class="form-check-input" id="is_default">
                                    <label class="form-check-label" for="is_default">
                                        Set as default address
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveAddress">Save Address</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Address Modal -->
    <div class="modal fade" id="editAddressModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editAddressForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_address_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" id="edit_first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" id="edit_last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" id="edit_phone" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address Type *</label>
                                <select name="address_type" id="edit_address_type" class="form-control" required>
                                    <option value="shipping">Shipping</option>
                                    <option value="billing">Billing</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Street Address *</label>
                                <textarea name="street_address" id="edit_street_address" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" id="edit_city" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State *</label>
                                <input type="text" name="state" id="edit_state" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Zip Code *</label>
                                <input type="text" name="zip_code" id="edit_zip_code" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_default" class="form-check-input" id="edit_is_default">
                                    <label class="form-check-label" for="edit_is_default">
                                        Set as default address
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="updateAddress">Update Address</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Save new address
        document.getElementById('saveAddress').addEventListener('click', function() {
            const formData = new FormData(document.getElementById('addAddressForm'));
            
            fetch('{{ route("addresses.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert(data.message);
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save address');
            });
        });

        // Edit address
        document.querySelectorAll('.edit-address').forEach(button => {
            button.addEventListener('click', function() {
                const addressId = this.getAttribute('data-id');
                
                fetch(`/addresses/${addressId}/edit`)
                    .then(response => response.text())
                    .then(html => {
                        // For now, we'll use the API to get address data
                        fetch('/api/addresses')
                            .then(res => res.json())
                            .then(data => {
                                const address = data.addresses.find(a => a.id == addressId);
                                if(address) {
                                    document.getElementById('edit_address_id').value = address.id;
                                    document.getElementById('edit_first_name').value = address.first_name;
                                    document.getElementById('edit_last_name').value = address.last_name;
                                    document.getElementById('edit_phone').value = address.phone;
                                    document.getElementById('edit_address_type').value = address.address_type;
                                    document.getElementById('edit_street_address').value = address.street_address;
                                    document.getElementById('edit_city').value = address.city;
                                    document.getElementById('edit_state').value = address.state;
                                    document.getElementById('edit_zip_code').value = address.zip_code;
                                    document.getElementById('edit_is_default').checked = address.is_default;
                                    
                                    new bootstrap.Modal(document.getElementById('editAddressModal')).show();
                                }
                            });
                    });
            });
        });

        // Update address
        document.getElementById('updateAddress').addEventListener('click', function() {
            const addressId = document.getElementById('edit_address_id').value;
            const formData = new FormData(document.getElementById('editAddressForm'));
            
            fetch(`/addresses/${addressId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert(data.message);
                    location.reload();
                }
            });
        });

        // Set as default
        document.querySelectorAll('.set-default').forEach(button => {
            button.addEventListener('click', function() {
                const addressId = this.getAttribute('data-id');
                
                fetch(`/addresses/${addressId}/set-default`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        location.reload();
                    }
                });
            });
        });

        // Delete address
        document.querySelectorAll('.delete-address').forEach(button => {
            button.addEventListener('click', function() {
                if(confirm('Are you sure you want to delete this address?')) {
                    const addressId = this.getAttribute('data-id');
                    
                    fetch(`/addresses/${addressId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            alert(data.message);
                            location.reload();
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
