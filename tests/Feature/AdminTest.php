<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_is_sent_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_a_customer_account_cannot_open_the_admin(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/products')->assertForbidden();
    }

    public function test_an_admin_can_open_the_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('نظرة سريعة');
    }

    public function test_only_an_admin_can_change_stock_and_every_change_is_logged(): void
    {
        $variant = $this->sellableProduct(stock: 5);
        $admin = $this->admin();

        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->put('/admin/products/'.$variant->product_id.'/stock', ['stock' => [$variant->id => 9]])
            ->assertForbidden();

        $this->assertSame(5, $variant->fresh()->stock);

        $this->actingAs($admin)
            ->put('/admin/products/'.$variant->product_id.'/stock', ['stock' => [$variant->id => 9]])
            ->assertRedirect();

        $this->assertSame(9, $variant->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $variant->id,
            'delta' => 4,
            'reason' => 'manual_adjustment',
        ]);
    }

    public function test_an_admin_moves_an_order_through_its_statuses_and_cancelling_returns_stock(): void
    {
        $order = $this->placeOrder();

        $this->assertSame(4, $order->items->first()->variant->fresh()->stock);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'confirmed'])
            ->assertRedirect();
        $this->assertSame(OrderStatus::Confirmed, $order->fresh()->status);

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'cancelled', 'note' => 'العميل غيّر رأيه'])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(5, $order->items->first()->variant->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'order_id' => $order->id,
            'reason' => 'order_cancelled',
        ]);
    }

    public function test_an_invalid_status_jump_is_refused(): void
    {
        $order = $this->placeOrder();

        $this->actingAs($this->admin())
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'delivered'])
            ->assertSessionHasErrors('status');

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
    }

    public function test_a_customer_cannot_change_an_order_status(): void
    {
        $order = $this->placeOrder();

        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'confirmed'])
            ->assertForbidden();

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function placeOrder(): Order
    {
        $variant = $this->sellableProduct(stock: 5, priceEgp: 500);
        $governorate = $this->governorateRow(['shipping_minor' => Money::fromEgp(0), 'cod_fee_minor' => Money::fromEgp(0)]);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => 'cod',
        ]);

        return Order::query()->with('items.variant')->firstOrFail();
    }
}
