<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CouponType;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\StockMovement;
use App\Services\Cart;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders(): void
    {
        $this->sellableProduct();

        $this->get('/')->assertOk()->assertSee('دولاب');
    }

    public function test_shop_page_renders_and_filters_by_price(): void
    {
        $variant = $this->sellableProduct();

        $this->get('/shop')->assertOk()->assertSee($variant->product->name);
        $this->get('/shop?min_price=99999')->assertOk()->assertDontSee($variant->product->name);
    }

    public function test_product_page_ships_the_variant_matrix_to_the_picker(): void
    {
        $variant = $this->sellableProduct(stock: 2);

        // The stock label is rendered by Alpine, so the server's job is to hand
        // the picker every size x color row with its stock.
        $this->get('/shop/'.$variant->product->slug)
            ->assertOk()
            ->assertSee($variant->product->name)
            ->assertSee('variantPicker', false)
            ->assertSee($variant->size->name);
    }

    public function test_customer_can_add_a_variant_to_the_cart(): void
    {
        $variant = $this->sellableProduct(stock: 5);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);

        $this->get('/cart')->assertOk()->assertSee($variant->product->name);
    }

    public function test_cart_refuses_more_than_the_stock(): void
    {
        $variant = $this->sellableProduct(stock: 1);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 2])
            ->assertStatus(422);

        $this->assertSame(0, $this->cartCount());
    }

    public function test_checkout_places_an_order_and_decrements_stock(): void
    {
        $variant = $this->sellableProduct(stock: 5, priceEgp: 450);
        $governorate = $this->governorateRow(['shipping_minor' => Money::fromEgp(45), 'cod_fee_minor' => Money::fromEgp(10)]);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 2]);

        $response = $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'city' => 'المعادي',
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
        ]);

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame(95500, $order->total()->minor);
        $this->assertSame(3, $variant->fresh()->stock);
        $this->assertSame(1, StockMovement::query()->where('reason', 'order_placed')->count());
        $this->assertSame(0, $this->cartCount());
    }

    public function test_checkout_refuses_when_stock_ran_out_between_cart_and_payment(): void
    {
        $variant = $this->sellableProduct(stock: 2);
        $governorate = $this->governorateRow();

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 2]);

        $variant->update(['stock' => 0]);

        $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('cart');

        $this->assertSame(0, Order::query()->count());
        $this->assertSame(0, $variant->fresh()->stock);
    }

    public function test_prices_are_calculated_on_the_server_not_from_the_form(): void
    {
        $variant = $this->sellableProduct(stock: 5, priceEgp: 450);
        $governorate = $this->governorateRow(['shipping_minor' => Money::fromEgp(0), 'cod_fee_minor' => Money::fromEgp(0)]);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);

        $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
            'price' => 1,
            'subtotal_minor' => 1,
            'total' => 1,
            'shipping_minor' => 0,
        ]);

        $order = Order::query()->firstOrFail();

        $this->assertSame(45000, $order->total()->minor);
    }

    public function test_a_coupon_is_applied_and_a_bad_one_is_rejected(): void
    {
        $variant = $this->sellableProduct(stock: 5, priceEgp: 1000);
        $governorate = $this->governorateRow(['shipping_minor' => Money::fromEgp(0), 'cod_fee_minor' => Money::fromEgp(0)]);

        Coupon::query()->create([
            'code' => 'WELCOME10',
            'type' => CouponType::Percent,
            'value' => 10,
            'min_subtotal_minor' => Money::fromEgp(500),
            'is_active' => true,
        ]);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);

        $this->post('/cart/coupon', ['code' => 'NOPE'])->assertSessionHasErrors('coupon_code');

        $this->post('/cart/coupon', ['code' => 'welcome10'])->assertRedirect();

        $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
        ]);

        $order = Order::query()->firstOrFail();

        $this->assertSame('WELCOME10', $order->coupon_code);
        $this->assertSame(90000, $order->total()->minor);
        $this->assertSame(1, Coupon::query()->firstOrFail()->used_count);
    }

    public function test_order_can_be_tracked_by_number_without_logging_in(): void
    {
        $variant = $this->sellableProduct(stock: 5);
        $governorate = $this->governorateRow();

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
        ]);

        $order = Order::query()->firstOrFail();

        $this->get('/track/'.$order->number)->assertOk()->assertSee($order->number);

        $this->post('/track', ['number' => 'DLB-0000-XXXX'])->assertSessionHasErrors('number');
    }

    public function test_free_shipping_threshold_is_applied(): void
    {
        config(['store.free_shipping_threshold_minor' => Money::fromEgp(1000)->minor]);

        $variant = $this->sellableProduct(stock: 3, priceEgp: 1200);
        $governorate = $this->governorateRow(['shipping_minor' => Money::fromEgp(80), 'cod_fee_minor' => Money::fromEgp(0)]);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
        ]);

        $order = Order::query()->firstOrFail();

        $this->assertSame(0, $order->shipping()->minor);
        $this->assertSame(120000, $order->total()->minor);
    }

    private function cartCount(): int
    {
        return (int) app(Cart::class)->count();
    }
}
