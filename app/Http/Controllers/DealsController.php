<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;
use App\Models\Promotion;
use Carbon\Carbon;

class DealsController extends Controller
{
    public function index()
    {
        // Get products that are currently on sale
        $saleProducts = Products::where('is_active', true)
            ->where('on_sale', true)
            ->where(function($query) {
                $query->whereNull('sale_end_date')
                    ->orWhere('sale_end_date', '>=', Carbon::today());
            })
            ->with(['categories', 'brands'])
            ->orderBy('discount_percentage', 'desc')
            ->get();

        // Get active promotions
        $activePromotions = Promotion::where('is_active', true)
            ->where('start_date', '<=', Carbon::today())
            ->where('end_date', '>=', Carbon::today())
            ->orderBy('created_at', 'desc')
            ->get();

        // Get featured products on sale
        $featuredDeals = Products::where('is_active', true)
            ->where('on_sale', true)
            ->where('is_featured', true)
            ->where(function($query) {
                $query->whereNull('sale_end_date')
                    ->orWhere('sale_end_date', '>=', Carbon::today());
            })
            ->with(['categories', 'brands'])
            ->take(6)
            ->get();

        // Get flash deals (ending soon)
        $flashDeals = Products::where('is_active', true)
            ->where('on_sale', true)
            ->whereNotNull('sale_end_date')
            ->where('sale_end_date', '>=', Carbon::today())
            ->where('sale_end_date', '<=', Carbon::today()->addDays(3))
            ->with(['categories', 'brands'])
            ->orderBy('sale_end_date', 'asc')
            ->take(8)
            ->get();

        // Cart count for navigation
        $cartCount = 0;
        if (Auth::check()) {
            $cartCount = \App\Models\OrderItem::whereHas('order', function($query) {
                $query->where('user_id', Auth::id())
                      ->where('status', 'new');
            })->count();
        }

        return view('deals', compact('saleProducts', 'activePromotions', 'featuredDeals', 'flashDeals', 'cartCount'));
    }
}
