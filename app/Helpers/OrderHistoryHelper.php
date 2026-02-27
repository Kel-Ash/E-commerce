<?php

namespace App\Helpers;

use App\Models\Order;
use App\Models\OrderHistory;
use Illuminate\Support\Facades\Auth;

class OrderHistoryHelper
{
    /**
     * Manually log an order history entry
     * 
     * @param Order $order
     * @param string $action (e.g., 'status_changed', 'payment_received', 'shipped', etc.)
     * @param string|null $description
     * @param string|null $fieldChanged
     * @param mixed $oldValue
     * @param mixed $newValue
     * @return OrderHistory
     */
    public static function log(
        Order $order,
        string $action,
        ?string $description = null,
        ?string $fieldChanged = null,
        mixed $oldValue = null,
        mixed $newValue = null
    ): OrderHistory {
        $user = Auth::user();
        $userRole = self::getUserRole($user);

        return OrderHistory::create([
            'order_id' => $order->id,
            'user_id' => $user?->id,
            'action' => $action,
            'field_changed' => $fieldChanged,
            'old_value' => self::formatValue($oldValue),
            'new_value' => self::formatValue($newValue),
            'user_role' => $userRole,
            'ip_address' => request()->ip(),
            'description' => $description,
        ]);
    }

    /**
     * Get user role (admin, user, or system)
     */
    protected static function getUserRole($user): string
    {
        if (!$user) {
            return 'system';
        }

        // Check if user is admin (adjust based on your role system)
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
    protected static function formatValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value) || is_object($value)) {
            return json_encode($value);
        }

        return (string) $value;
    }
}
