<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .notification-item {
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: all 0.3s;
            background: white;
        }
        .notification-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .notification-item.unread {
            background: #f0f9ff;
            border-left: 4px solid #3b82f6;
        }
        .notification-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .badge-new {
            background: #3b82f6;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="notification-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-bell-fill"></i> Notifications</h1>
                    <p class="mb-0">{{ $unreadCount }} unread notifications</p>
                </div>
                @if($unreadCount > 0)
                <button id="markAllRead" class="btn btn-light">
                    <i class="bi bi-check-all"></i> Mark All as Read
                </button>
                @endif
            </div>
        </div>

        @if($notifications->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-bell-slash" style="font-size: 4rem; color: #9ca3af;"></i>
                <h4 class="mt-3 text-muted">No notifications yet</h4>
                <p class="text-muted">You'll be notified when new orders are placed</p>
            </div>
        @else
            @foreach($notifications as $notification)
                <div class="notification-item {{ is_null($notification->read_at) ? 'unread' : '' }}" data-id="{{ $notification->id }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-cart-check text-primary me-2" style="font-size: 1.5rem;"></i>
                                <h5 class="mb-0">{{ $notification->data['message'] ?? 'New Order Notification' }}</h5>
                                @if(is_null($notification->read_at))
                                    <span class="badge-new ms-2">NEW</span>
                                @endif
                            </div>
                            
                            @if(isset($notification->data['order_id']))
                                <div class="ms-5">
                                    <p class="mb-1"><strong>Order ID:</strong> #{{ $notification->data['order_id'] }}</p>
                                    <p class="mb-1"><strong>Customer:</strong> {{ $notification->data['customer_name'] }}</p>
                                    <p class="mb-1"><strong>Total:</strong> GH₵{{ number_format($notification->data['total'], 2) }}</p>
                                    <p class="mb-1"><strong>Shipping:</strong> GH₵{{ number_format($notification->data['shipping'], 2) }}</p>
                                    <p class="mb-1"><strong>Items:</strong> {{ $notification->data['items_count'] }} item(s)</p>
                                    <p class="text-muted small mb-2"><i class="bi bi-clock"></i> {{ $notification->created_at->diffForHumans() }}</p>
                                    
                                    <div class="mt-3">
                                        <a href="/admin/orders/{{ $notification->data['order_id'] }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> View Order
                                        </a>
                                        @if(is_null($notification->read_at))
                                            <button class="btn btn-sm btn-outline-secondary mark-read" data-id="{{ $notification->id }}">
                                                <i class="bi bi-check"></i> Mark as Read
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mark single notification as read
        document.querySelectorAll('.mark-read').forEach(button => {
            button.addEventListener('click', function() {
                const notificationId = this.getAttribute('data-id');
                const notificationItem = document.querySelector(`.notification-item[data-id="${notificationId}"]`);
                
                fetch(`/notifications/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        notificationItem.classList.remove('unread');
                        this.remove();
                        location.reload();
                    }
                });
            });
        });

        // Mark all as read
        const markAllButton = document.getElementById('markAllRead');
        if(markAllButton) {
            markAllButton.addEventListener('click', function() {
                fetch('/notifications/read-all', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        location.reload();
                    }
                });
            });
        }
    </script>
</body>
</html>
