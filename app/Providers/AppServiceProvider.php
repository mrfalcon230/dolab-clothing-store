<?php

declare(strict_types=1);

namespace App\Providers;

use App\Payments\Gateways\CashOnDeliveryGateway;
use App\Payments\Gateways\FawryGateway;
use App\Payments\Gateways\InstaPayGateway;
use App\Payments\PaymentManager;
use App\Services\Cart;
use Illuminate\Contracts\Session\Session;
use App\Models\Product;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Cart::class, fn ($app): Cart => new Cart($app->make(Session::class)));

        $this->app->singleton(PaymentManager::class, fn (): PaymentManager => new PaymentManager([
            'cod' => new CashOnDeliveryGateway,
            'instapay' => new InstaPayGateway,
            'fawry' => new FawryGateway,
        ]));

        $this->app->alias(PaymentManager::class, 'payments');
    }

    public function boot(): void
    {
        $this->configureRateLimiting();

        // The storefront links products by slug; the admin links them by id.
        // One binding serves both, so /admin/products/1/edit and /shop/original-print-tee work.
        Route::bind('product', fn (string $value): Product => Product::query()
            ->where('id', $value)
            ->orWhere('slug', $value)
            ->firstOrFail());

        Route::bind('order', fn (string $value): \App\Models\Order => \App\Models\Order::query()
            ->where('id', $value)
            ->orWhere('number', strtoupper($value))
            ->firstOrFail());

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }

    /**
     * Every endpoint that writes something is rate limited, so a single client
     * cannot hammer the shop or guess credentials.
     */
    private function configureRateLimiting(): void
    {
        // Placing orders: a real customer needs a handful of attempts, not sixty.
        RateLimiter::for('checkout', fn (Request $request) => [
            Limit::perMinute(6)->by($request->ip()),
            Limit::perDay(60)->by($request->ip()),
        ]);

        // Adding to cart is cheap but still capped per IP.
        RateLimiter::for('cart', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));

        // Coupon codes are guessable strings: keep the attempts low.
        RateLimiter::for('coupon', fn (Request $request) => Limit::perMinute(8)->by($request->ip()));

        // Admin sign-in: five tries per minute per email + IP.
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(5)
            ->by(strtolower((string) $request->input('email')).'|'.$request->ip()));

        // Public order tracking lookups.
        RateLimiter::for('tracking', fn (Request $request) => Limit::perMinute(15)->by($request->ip()));
    }
}
