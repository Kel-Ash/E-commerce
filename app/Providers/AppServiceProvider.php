<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderItem;
use App\Models\Order;
use App\Observers\OrderObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register the Order observer
        Order::observe(OrderObserver::class);

        // Share cart count with all views
        View::composer('*', function ($view) {
            $cartCount = 0;
            
            if (Auth::check()) {
                // Count items in pending orders (status 'new')
                $cartCount = OrderItem::whereHas('order', function($query) {
                    $query->where('user_id', Auth::id())
                          ->where('status', 'new');
                })->count();
            }
            
            $view->with('cartCount', $cartCount);
        });
    }
}
