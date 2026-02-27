<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\OrderHistory;
use Illuminate\Support\Facades\Auth;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        $this->logHistory($order, 'created', null, null, null, 'Order created');
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Get the changed attributes
        $changes = $order->getChanges();
        $original = $order->getOriginal();

        // Track each changed field
        foreach ($changes as $field => $newValue) {
            // Skip timestamps and irrelevant fields
            if (in_array($field, ['updated_at', 'created_at'])) {
                continue;
            }

            $oldValue = $original[$field] ?? null;
            
            // Create a description based on the field
            $description = $this->getChangeDescription($field, $oldValue, $newValue);

            $this->logHistory(
                $order,
                'updated',
                $field,
                $oldValue,
                $newValue,
                $description
            );
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        $this->logHistory($order, 'deleted', null, null, null, 'Order deleted');
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        $this->logHistory($order, 'restored', null, null, null, 'Order restored');
    }

    /**
     * Log the history entry
     */
    protected function logHistory(
        Order $order,
        string $action,
        ?string $fieldChanged = null,
        mixed $oldValue = null,
        mixed $newValue = null,
        ?string $description = null
    ): void {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        OrderHistory::create([
            'order_id' => $order->id,
            'user_id' => $user?->id,
            'action' => $action,
            'field_changed' => $fieldChanged,
            'old_value' => $this->formatValue($oldValue),
            'new_value' => $this->formatValue($newValue),
            'user_role' => $userRole,
            'ip_address' => request()->ip(),
            'description' => $description,
        ]);
    }

    /**
     * Get user role (admin, user, or system)
     */
    protected function getUserRole($user): string
    {
        if (!$user) {
            return 'system';
        }

        // Check if user is admin (you may need to adjust this based on your role system)
        // Common methods: checking email, role field, or using a package like Spatie Permission
        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole('admin')) {
                return 'admin';
            }
        } elseif (isset($user->is_admin) && $user->is_admin) {
            return 'admin';
        } elseif (isset($user->role) && $user->role === 'admin') {
            return 'admin';
        }

        return 'user';
    }

    /**
     * Format value for storage
     */
    protected function formatValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value) || is_object($value)) {
            return json_encode($value);
        }

        return (string) $value;
    }

    /**
     * Get human-readable description of the change
     */
    protected function getChangeDescription(string $field, mixed $oldValue, mixed $newValue): string
    {
        $userName = Auth::user()?->name ?? 'System';
        $userRole = $this->getUserRole(Auth::user());
        $roleLabel = $userRole === 'admin' ? '[Admin]' : '[User]';

        $fieldLabels = [
            'status' => 'Order Status',
            'payment_status' => 'Payment Status',
            'payment_method' => 'Payment Method',
            'grand_total' => 'Grand Total',
            'shipping_amount' => 'Shipping Amount',
            'shipping_method' => 'Shipping Method',
            'notes' => 'Notes',
        ];

        $fieldLabel = $fieldLabels[$field] ?? ucfirst(str_replace('_', ' ', $field));

        return "{$roleLabel} {$userName} changed {$fieldLabel} from '{$oldValue}' to '{$newValue}'";
    }
}
