<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    /**
     * Validate and apply coupon to an order
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);
        
        // Check if user owns this order
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to order'
            ], 403);
        }

        $result = $order->applyCoupon($request->coupon_code, Auth::id());

        if ($result['success']) {
            // Increment coupon usage
            $coupon = Coupon::findByCode($request->coupon_code);
            $coupon->incrementUsage();
        }

        return response()->json($result);
    }

    /**
     * Remove coupon from order
     */
    public function removeCoupon(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);
        
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to order'
            ], 403);
        }

        // Decrement usage count if coupon was applied
        if ($order->coupon_id) {
            $coupon = Coupon::find($order->coupon_id);
            if ($coupon) {
                $coupon->decrement('usage_count');
            }
        }

        $order->removeCoupon();

        return response()->json([
            'success' => true,
            'message' => 'Coupon removed successfully'
        ]);
    }

    /**
     * Validate coupon without applying
     */
    public function validateCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::findByCode($request->coupon_code);

        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid coupon code'
            ]);
        }

        if (!$coupon->canBeUsedByUser(Auth::id())) {
            return response()->json([
                'valid' => false,
                'message' => 'This coupon cannot be used'
            ]);
        }

        $discount = $coupon->calculateDiscount($request->subtotal);

        return response()->json([
            'valid' => true,
            'coupon' => [
                'code' => $coupon->code,
                'type' => $coupon->type,
                'value' => $coupon->value,
                'discount_amount' => $discount,
                'final_amount' => max(0, $request->subtotal - $discount),
            ]
        ]);
    }

    /**
     * Get all active coupons (for promotional display)
     */
    public function getActiveCoupons()
    {
        $coupons = Coupon::active()
            ->select(['code', 'description', 'type', 'value', 'end_date'])
            ->get();

        return response()->json($coupons);
    }
}
