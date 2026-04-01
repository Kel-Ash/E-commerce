<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\DealsController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// About page route
Route::get('/about', function () {
    return view('about');
})->name('about');

// Deals page route
Route::get('/deals', [DealsController::class, 'index'])->name('deals');

// Privacy Policy page route
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy');

// Terms & Conditions page route
Route::get('/terms-conditions', function () {
    return view('terms-conditions');
})->name('terms');

// Contact page routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::get('/dashboard', function () {
    $orders = App\Models\Order::where('user_id', Auth::id())
        ->with('items.product')
        ->orderBy('created_at', 'desc')
        ->get();
    
    $totalOrders = $orders->count();
    
    // Calculate total spent from all non-canceled orders
    $totalSpent = 0;
    foreach($orders as $order) {
        if($order->status !== 'canceled') {
            $totalSpent += floatval($order->grand_total);
        }
    }
    
    // Count cart items (items in pending orders with status 'new')
    $cartItemsCount = App\Models\OrderItem::whereHas('order', function($query) {
        $query->where('user_id', Auth::id())
              ->where('status', 'new');
    })->count();
    
    $recentOrders = $orders->take(5);
    
    return view('dashboard', compact('orders', 'totalOrders', 'totalSpent', 'recentOrders', 'cartItemsCount'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    
    // Orders routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/{id}/status', [OrderController::class, 'checkStatus'])->name('orders.checkStatus');
    
    // Address routes
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::get('/addresses/{id}/edit', [AddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/addresses/{id}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{id}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::post('/addresses/{id}/set-default', [AddressController::class, 'setDefault'])->name('addresses.setDefault');
    Route::get('/api/addresses', [AddressController::class, 'getAddresses'])->name('api.addresses');
    
    // Notification routes (admin only)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unreadCount');
    
    // Checkout routes
    Route::get('/checkout/{orderId?}', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/address', [CheckoutController::class, 'saveAddress'])->name('checkout.saveAddress');
    Route::get('/checkout/payment/{orderId}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/process', [CheckoutController::class, 'processPayment'])->name('checkout.process');
});

// Cart routes (add to cart requires authentication)
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/shipping', [CartController::class, 'updateShipping'])->name('cart.shipping')->middleware('auth');

// Newsletter subscription route
Route::post('/newsletter/subscribe', function(\Illuminate\Http\Request $request) {
    // Temporary placeholder - will implement full functionality later
    $request->validate(['email' => 'required|email']);
    return response()->json([
        'success' => true,
        'message' => 'Thank you for subscribing! Please check your email to confirm.'
    ]);
})->name('newsletter.subscribe');

require __DIR__.'/auth.php';


route::get('Filament/dashboard',[HomeController::class, 'Filament.AdminPanelProvider']);