# Order History Tracking System

This system automatically tracks all changes made to orders in your application, including:
- Who made the change (Admin, User, or System)
- What was changed (field name, old value, new value)
- When the change occurred
- IP address of the user making the change

## Features

### 1. **Automatic Tracking**
The system automatically logs all order changes using Laravel's Observer pattern. No manual intervention needed for basic tracking.

### 2. **User Role Differentiation**
Each history entry includes the role of the user who made the change:
- **Admin**: Users with admin privileges
- **User**: Regular users/customers
- **System**: Automated changes

### 3. **Comprehensive Logging**
Tracks:
- Order creation
- Order updates (any field change)
- Order deletion
- Order restoration
- Custom events (using the helper)

## Usage

### Viewing Order History

#### In Filament Admin Panel

1. **Via Order Details Page:**
   - Navigate to Orders
   - Click on any order to view details
   - Scroll down to see the "Order History" tab
   - View all changes made to that specific order

2. **Via Order History Resource:**
   - Navigate to "Order History" in the sidebar
   - View all order changes across the entire system
   - Filter by:
     - Action type (created, updated, deleted)
     - User role (admin, user, system)
     - Date range

### Programmatic Access

#### Get History for an Order
```php
use App\Models\Order;

$order = Order::find(1);
$histories = $order->histories; // Get all history entries
$latestHistory = $order->histories->first(); // Get most recent entry
```

#### Manual Logging (Optional)
For custom events or manual logging:

```php
use App\Helpers\OrderHistoryHelper;
use App\Models\Order;

$order = Order::find(1);

// Log a custom event
OrderHistoryHelper::log(
    order: $order,
    action: 'payment_confirmed',
    description: 'Payment confirmed by payment gateway',
    fieldChanged: 'payment_status',
    oldValue: 'pending',
    newValue: 'paid'
);

// Simple event logging
OrderHistoryHelper::log(
    order: $order,
    action: 'shipped',
    description: 'Order shipped via FedEx'
);
```

## Database Schema

The `order_histories` table stores:
- `order_id` - Reference to the order
- `user_id` - User who made the change (nullable)
- `action` - Type of action (created, updated, deleted, etc.)
- `field_changed` - Which field was modified
- `old_value` - Previous value
- `new_value` - New value
- `user_role` - Role of the user (admin/user/system)
- `ip_address` - IP address of the user
- `description` - Human-readable description
- `created_at` - When the change occurred

## Customization

### Adjusting Admin Detection

The system attempts to detect admin users in several ways. Update the `getUserRole()` method in both:
- `app/Observers/OrderObserver.php`
- `app/Helpers/OrderHistoryHelper.php`

```php
protected function getUserRole($user): string
{
    if (!$user) {
        return 'system';
    }

    // Add your custom admin detection logic here
    // Examples:
    
    // Using Spatie Permission package:
    if ($user->hasRole('admin')) {
        return 'admin';
    }
    
    // Using a user field:
    if ($user->is_admin) {
        return 'admin';
    }
    
    // Using email check:
    if (in_array($user->email, ['admin@example.com'])) {
        return 'admin';
    }

    return 'user';
}
```

### Adding Custom Actions

You can track custom actions by using the helper:

```php
// In your controller or service
OrderHistoryHelper::log(
    order: $order,
    action: 'refund_processed',
    description: 'Refund of $50 processed by admin',
    fieldChanged: 'refund_amount',
    newValue: '50.00'
);
```

## Security Considerations

- History entries are read-only in the admin panel (cannot be edited)
- IP addresses are captured for audit purposes
- All changes are timestamped
- Deleted orders retain their history (cascade delete)

## Performance

- History tracking happens synchronously during order updates
- For high-volume applications, consider:
  - Moving history logging to a queue
  - Adding indexes to the `order_histories` table
  - Archiving old history entries

## Troubleshooting

### History not appearing?
1. Ensure the migration was run: `php artisan migrate`
2. Check that the Observer is registered in `AppServiceProvider`
3. Verify the relationship exists in the Order model

### Admin/User role not detected?
Update the `getUserRole()` method to match your authentication system.
