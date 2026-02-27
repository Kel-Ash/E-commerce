<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Helpers\OrderHistoryHelper;
use Illuminate\Http\Request;

class OrderHistoryExampleController extends Controller
{
    /**
     * Example: Update order status and see automatic history tracking
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        // Update the order status
        // This will automatically create a history entry via the Observer
        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Order updated successfully',
            'order' => $order,
            'latest_history' => $order->histories->first() // Get the latest history entry
        ]);
    }

    /**
     * Example: Manually log a custom event
     */
    public function processPayment(Order $order)
    {
        // Your payment processing logic here...
        
        // Manually log a custom event
        OrderHistoryHelper::log(
            order: $order,
            action: 'payment_processed',
            description: 'Payment successfully processed via Stripe',
            fieldChanged: 'payment_status',
            oldValue: $order->payment_status,
            newValue: 'paid'
        );

        $order->payment_status = 'paid';
        $order->save(); // This will also create another history entry automatically

        return response()->json(['message' => 'Payment processed']);
    }

    /**
     * Example: View order history
     */
    public function viewOrderHistory(Order $order)
    {
        return response()->json([
            'order_id' => $order->id,
            'customer' => $order->user->name,
            'history' => $order->histories->map(function($history) {
                return [
                    'action' => $history->action,
                    'description' => $history->formatted_description,
                    'changed_by' => $history->user?->name ?? 'System',
                    'role' => $history->user_role,
                    'timestamp' => $history->created_at->format('Y-m-d H:i:s'),
                ];
            })
        ]);
    }

    /**
     * Example: Get all changes made by admins
     */
    public function getAdminChanges()
    {
        $adminChanges = \App\Models\OrderHistory::where('user_role', 'admin')
            ->with(['order', 'user'])
            ->latest()
            ->paginate(20);

        return response()->json($adminChanges);
    }

    /**
     * Example: Get all changes made by regular users
     */
    public function getUserChanges()
    {
        $userChanges = \App\Models\OrderHistory::where('user_role', 'user')
            ->with(['order', 'user'])
            ->latest()
            ->paginate(20);

        return response()->json($userChanges);
    }

    /**
     * Example: Track when an order is cancelled
     */
    public function cancelOrder(Order $order, Request $request)
    {
        $reason = $request->input('reason', 'Customer requested cancellation');

        // Log the cancellation with a custom description
        OrderHistoryHelper::log(
            order: $order,
            action: 'cancelled',
            description: "Order cancelled: {$reason}"
        );

        $order->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Order cancelled successfully']);
    }

    /**
     * Example: Get statistics on who makes changes
     */
    public function getChangeStatistics()
    {
        $stats = [
            'total_changes' => \App\Models\OrderHistory::count(),
            'by_admin' => \App\Models\OrderHistory::where('user_role', 'admin')->count(),
            'by_user' => \App\Models\OrderHistory::where('user_role', 'user')->count(),
            'by_system' => \App\Models\OrderHistory::where('user_role', 'system')->count(),
            'actions' => \App\Models\OrderHistory::select('action', \DB::raw('count(*) as total'))
                ->groupBy('action')
                ->get()
        ];

        return response()->json($stats);
    }
}
