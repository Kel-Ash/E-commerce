<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Models\Order;
use App\Models\Address;
use App\Models\User;
use App\Notifications\NewOrderNotification;

class CheckoutController extends Controller
{
    /**
     * Show checkout page with address form
     */
    public function index($orderId = null)
    {
        // Get specific order or user's pending order
        if ($orderId) {
            $order = Order::where('user_id', Auth::id())
                ->where('id', $orderId)
                ->with('items.product')
                ->firstOrFail();
        } else {
            $order = Order::where('user_id', Auth::id())
                ->where('status', 'new')
                ->with('items.product')
                ->first();
        }

        if (!$order || $order->items->count() === 0) {
            return redirect()->route('home')->with('error', 'Your cart is empty');
        }

        // Get existing address if any
        $address = $order->address;

        return view('checkout.index', compact('order', 'address'));
    }

    /**
     * Save address and proceed to payment
     */
    public function saveAddress(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street_address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'order_id' => 'required|exists:orders,id',
        ]);

        // Get the specific order
        $order = Order::where('user_id', Auth::id())
            ->where('id', $validated['order_id'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        // Delete old address if exists
        if ($order->address) {
            $order->address->delete();
        }

        // Create new address for this order
        Address::create([
            'order_id' => $order->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'street_address' => $validated['street_address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'zip_code' => $validated['zip_code'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Address saved successfully!',
            'redirect' => route('checkout.payment', $order->id)
        ]);
    }

    /**
     * Show payment page
     */
    public function payment($orderId)
    {
        // Get specific order
        $order = Order::where('user_id', Auth::id())
            ->where('id', $orderId)
            ->with(['items.product', 'address'])
            ->firstOrFail();

        // Check if address exists
        if (!$order->address) {
            return redirect()->route('checkout.index', $orderId)->with('error', 'Please add your shipping address first');
        }

        return view('checkout.payment', compact('order'));
    }

    /**
     * Process payment and complete order
     */
    public function processPayment(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:cash,card,mobile_money',
            'order_id' => 'required|exists:orders,id',
            'mobile_provider' => 'required_if:payment_method,mobile_money|nullable|string',
            'mobile_number' => 'required_if:payment_method,mobile_money|nullable|string',
        ]);

        $order = Order::where('user_id', Auth::id())
            ->where('id', $validated['order_id'])
            ->first();

        if (!$order || !$order->address) {
            return response()->json([
                'success' => false,
                'message' => 'Order or address not found'
            ], 404);
        }

        // Update order with payment info
        $order->payment_method = $validated['payment_method'];
        $order->payment_status = 'pending';
        $order->status = 'processing';
        
        // Store mobile money details if provided
        if ($validated['payment_method'] === 'mobile_money') {
            $order->notes = json_encode([
                'provider' => $validated['mobile_provider'],
                'mobile_number' => $validated['mobile_number'],
            ]);
        }
        
        $order->save();

        // Clear session cart
        session()->forget('cart');

        // Notify admins about new order
        $admins = User::where('usertype', 'admin')->get();
        if ($admins->count() > 0) {
            Notification::send($admins, new NewOrderNotification($order));
        }

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully!',
            'order_id' => $order->id,
            'redirect' => route('orders.show', $order->id)
        ]);
    }
}
