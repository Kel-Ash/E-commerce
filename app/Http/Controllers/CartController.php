<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Products;
use App\Models\User;
use App\Notifications\NewOrderNotification;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login or register to add items to cart',
                'redirect' => route('login')
            ], 401);
        }

        $productId = $request->input('product_id');
        $productName = $request->input('product_name');
        $productPrice = $request->input('product_price');
        $quantity = $request->input('quantity', 1);

        // Check if there's already a pending order with this product for this user
        $existingOrderItem = OrderItem::whereHas('order', function($query) {
            $query->where('user_id', Auth::id())
                  ->where('status', 'new');
        })->where('product_id', $productId)->first();

        if ($existingOrderItem) {
            // Update existing order item quantity
            $existingOrderItem->quantity += $quantity;
            $existingOrderItem->total_amount = $existingOrderItem->quantity * $existingOrderItem->unit_amount;
            $existingOrderItem->save();

            // Update the order grand total with shipping
            $order = $existingOrderItem->order;
            $subtotal = $order->items->sum('total_amount');
            $order->shipping_amount = $order->calculateShipping($subtotal, $order->shipping_method);
            $order->grand_total = $subtotal + $order->shipping_amount;
            $order->save();

            $message = 'Product quantity updated in your order!';
        } else {
            // Check if user has any pending order
            $order = Order::where('user_id', Auth::id())
                ->where('status', 'new')
                ->first();

            if (!$order) {
                // Create new order if none exists
                $subtotal = $productPrice * $quantity;
                $shippingMethod = 'standard';
                $shippingAmount = (new Order())->calculateShipping($subtotal, $shippingMethod);
                
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'grand_total' => $subtotal + $shippingAmount,
                    'payment_method' => 'pending',
                    'payment_status' => 'pending',
                    'status' => 'new',
                    'currency' => 'GHS',
                    'shipping_amount' => $shippingAmount,
                    'shipping_method' => $shippingMethod,
                    'notes' => 'Order created from cart'
                ]);
            }

            // Create new order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $quantity,
                'unit_amount' => $productPrice,
                'total_amount' => $productPrice * $quantity
            ]);

            // Update order grand total with shipping
            $subtotal = $order->items->sum('total_amount');
            $order->shipping_amount = $order->calculateShipping($subtotal, $order->shipping_method);
            $order->grand_total = $subtotal + $order->shipping_amount;
            $order->save();

            $message = 'Product added to cart and order created!';
        }

        // Also keep in session for cart display
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'name' => $productName,
                'price' => $productPrice,
                'quantity' => $quantity
            ];
        }
        session()->put('cart', $cart);
        
        // Get actual cart count from database
        $cartCount = OrderItem::whereHas('order', function($query) {
            $query->where('user_id', Auth::id())
                  ->where('status', 'new');
        })->count();

        return response()->json([
            'success' => true,
            'message' => $message,
            'cart_count' => $cartCount
        ]);
    }

    public function remove(Request $request)
    {
        $productId = $request->input('product_id');
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        // Also remove from database order if user is authenticated
        if (Auth::check()) {
            $orderItem = OrderItem::whereHas('order', function($query) {
                $query->where('user_id', Auth::id())
                      ->where('status', 'new');
            })->where('product_id', $productId)->first();

            if ($orderItem) {
                $order = $orderItem->order;
                $orderItem->delete();
                
                // Recalculate shipping and total
                if ($order->items()->count() > 0) {
                    $subtotal = $order->items->sum('total_amount');
                    $order->shipping_amount = $order->calculateShipping($subtotal, $order->shipping_method);
                    $order->grand_total = $subtotal + $order->shipping_amount;
                    $order->save();
                } else {
                    // Delete order if no items left
                    $order->delete();
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart',
            'cart_count' => count($cart)
        ]);
    }

    public function update(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        $cart = session()->get('cart', []);

        if (isset($cart[$productId]) && $quantity > 0) {
            $cart[$productId]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }

        // Also update database order if user is authenticated
        if (Auth::check() && $quantity > 0) {
            $orderItem = OrderItem::whereHas('order', function($query) {
                $query->where('user_id', Auth::id())
                      ->where('status', 'new');
            })->where('product_id', $productId)->first();

            if ($orderItem) {
                $orderItem->quantity = $quantity;
                $orderItem->total_amount = $orderItem->unit_amount * $quantity;
                $orderItem->save();

                // Recalculate shipping and total
                $order = $orderItem->order;
                $subtotal = $order->items->sum('total_amount');
                $order->shipping_amount = $order->calculateShipping($subtotal, $order->shipping_method);
                $order->grand_total = $subtotal + $order->shipping_amount;
                $order->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully'
        ]);
    }

    public function clear()
    {
        session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully'
        ]);
    }

    /**
     * Update shipping method for the order
     */
    public function updateShipping(Request $request)
    {
        $request->validate([
            'shipping_method' => 'required|in:standard,express,overnight'
        ]);

        $order = Order::where('user_id', Auth::id())
            ->where('status', 'new')
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'No active order found'
            ], 404);
        }

        $subtotal = $order->items->sum('total_amount');
        $order->shipping_method = $request->shipping_method;
        $order->shipping_amount = $order->calculateShipping($subtotal, $request->shipping_method);
        $order->grand_total = $subtotal + $order->shipping_amount;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Shipping method updated',
            'shipping_amount' => $order->shipping_amount,
            'grand_total' => $order->grand_total
        ]);
    }
}
