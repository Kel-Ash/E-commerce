<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Get all orders for the authenticated user (including unpaid/new orders)
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product', 'address')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        // Get specific order details
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->with('items.product')
            ->firstOrFail();
        
        return view('orders.show', compact('order'));
    }

    public function destroy($id)
    {
        // Find and delete the order
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
        
        // Delete order items first
        $order->items()->delete();
        
        // Delete the order
        $order->delete();
        
        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully!');
    }
    
    public function checkStatus($id)
    {
        // Check order status for auto-refresh
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
        
        return response()->json([
            'status' => $order->status,
            'payment_status' => $order->payment_status,
        ]);
    }
}
