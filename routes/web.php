<?php

use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\SandboxPaymentController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\OrderTrackingController;
use App\Http\Controllers\Storefront\PageController;
use App\Http\Controllers\Storefront\ProductController;
use Illuminate\Support\Facades\Route;

<?php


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
