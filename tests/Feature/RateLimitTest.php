<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_is_rate_limited_per_ip(): void
    {
        $variant = $this->sellableProduct(stock: 50, priceEgp: 100);
        $governorate = $this->governorateRow(['shipping_minor' => Money::fromEgp(0), 'cod_fee_minor' => Money::fromEgp(0)]);

        $payload = [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
        ];

        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);
            $this->post('/checkout', $payload)->assertRedirect();
        }

        $this->assertSame(6, Order::query()->count());

        // The seventh attempt inside the same minute is refused before it reaches the controller.
        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->post('/checkout', $payload)->assertStatus(429);

        $this->assertSame(6, Order::query()->count());
    }

    public function test_admin_login_is_rate_limited(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/admin/login', [
                'email' => 'admin@dolab.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', [
            'email' => 'admin@dolab.test',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_coupon_guessing_is_rate_limited(): void
    {
        $variant = $this->sellableProduct(stock: 5);
        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);

        for ($attempt = 1; $attempt <= 8; $attempt++) {
            $this->post('/cart/coupon', ['code' => 'GUESS'.$attempt])->assertSessionHasErrors('coupon_code');
        }

        $this->post('/cart/coupon', ['code' => 'GUESS9'])->assertStatus(429);
    }
}
