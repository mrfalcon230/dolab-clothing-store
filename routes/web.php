<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\Admin\TaxonomyController as AdminTaxonomyController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\SandboxPaymentController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\OrderTrackingController;
use App\Http\Controllers\Storefront\PageController;
use App\Http\Controllers\Storefront\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
Route::get('/shop/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->middleware('throttle:cart')->name('cart.store');
Route::patch('/cart/{variant}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{variant}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->middleware('throttle:coupon')->name('cart.coupon');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:checkout')->name('checkout.store');
Route::get('/checkout/quote', [CheckoutController::class, 'quote'])->name('checkout.quote');

Route::get('/orders/{order:number}', [CheckoutController::class, 'show'])->name('orders.show');

Route::get('/track', [OrderTrackingController::class, 'index'])->name('orders.track');
Route::post('/track', [OrderTrackingController::class, 'lookup'])->middleware('throttle:tracking')->name('orders.track.lookup');
Route::get('/track/{number}', [OrderTrackingController::class, 'show'])->name('orders.track.show');

Route::get('/shipping', [PageController::class, 'shipping'])->name('pages.shipping');
Route::get('/returns', [PageController::class, 'returns'])->name('pages.returns');
Route::get('/size-guide', [PageController::class, 'sizes'])->name('pages.sizes');

// Payment provider notifications (signature verified in the controller).
Route::post('/webhooks/payments/{gateway}', PaymentWebhookController::class)->name('webhooks.payments');

// Sandbox only: stands in for the provider's confirmation screen.
Route::post('/payments/{order:number}/simulate', SandboxPaymentController::class)
    ->middleware('throttle:10,1')
    ->name('payments.sandbox.simulate');

/*
 |--------------------------------------------------------------------------
 | Admin
 |--------------------------------------------------------------------------
 | A separate session-authenticated area. Nothing here is loaded by the
 | storefront, so the customer-facing pages pay nothing for it.
 */
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('login', [AdminAuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
    Route::post('logout', [AdminAuthController::class, 'destroy'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::resource('products', AdminProductController::class)->except('show');
        Route::get('products/{product}/stock', [AdminStockController::class, 'edit'])->name('products.stock');
        Route::put('products/{product}/stock', [AdminStockController::class, 'update'])->name('products.stock.update');

        Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])->name('orders.payment');

        Route::resource('coupons', AdminCouponController::class)->except(['show']);

        Route::get('taxonomy', [AdminTaxonomyController::class, 'index'])->name('taxonomy.index');
        Route::post('taxonomy/categories', [AdminTaxonomyController::class, 'storeCategory'])->name('taxonomy.categories.store');
        Route::put('taxonomy/categories/{category}', [AdminTaxonomyController::class, 'updateCategory'])->name('taxonomy.categories.update');
        Route::delete('taxonomy/categories/{category}', [AdminTaxonomyController::class, 'destroyCategory'])->name('taxonomy.categories.destroy');
        Route::post('taxonomy/sizes', [AdminTaxonomyController::class, 'storeSize'])->name('taxonomy.sizes.store');
        Route::delete('taxonomy/sizes/{size}', [AdminTaxonomyController::class, 'destroySize'])->name('taxonomy.sizes.destroy');
        Route::post('taxonomy/colors', [AdminTaxonomyController::class, 'storeColor'])->name('taxonomy.colors.store');
        Route::delete('taxonomy/colors/{color}', [AdminTaxonomyController::class, 'destroyColor'])->name('taxonomy.colors.destroy');
    });
});
