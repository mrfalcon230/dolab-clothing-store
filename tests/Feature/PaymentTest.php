<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_cash_on_delivery_leaves_the_payment_pending(): void
    {
        $order = $this->placeOrder('cod');

        $this->assertSame(PaymentStatus::Pending, $order->payment_status);
        $this->assertNull($order->payment_reference);
        $this->assertSame(OrderStatus::Pending, $order->status);
    }

    public function test_instapay_waits_for_a_manual_transfer_check(): void
    {
        $order = $this->placeOrder('instapay');

        $this->assertSame(PaymentStatus::AwaitingVerification, $order->payment_status);
        $this->assertSame('IP-'.$order->number, $order->payment_reference);
    }

    public function test_fawry_issues_a_reference_number(): void
    {
        $order = $this->placeOrder('fawry');

        $this->assertSame(PaymentStatus::Pending, $order->payment_status);
        $this->assertMatchesRegularExpression('/^\d{8}$/', (string) $order->payment_reference);
    }

    public function test_a_signed_webhook_marks_the_order_paid(): void
    {
        $order = $this->placeOrder('fawry');

        $payload = json_encode([
            'merchantRefNumber' => $order->number,
            'paymentStatus' => 'PAID',
            'paidAmount' => $order->total()->toEgp(),
            'fawryRefNumber' => '9876543210',
        ]);

        $this->call(
            'POST',
            '/webhooks/payments/fawry',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X-Fawry-Signature' => hash_hmac('sha256', $payload, (string) config('payments.webhook_secret')),
            ],
            $payload,
        )->assertOk();

        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
        $this->assertSame('9876543210', $order->fresh()->payment_reference);
    }

    public function test_a_webhook_with_a_wrong_signature_is_rejected(): void
    {
        $order = $this->placeOrder('fawry');

        $payload = json_encode([
            'merchantRefNumber' => $order->number,
            'paymentStatus' => 'PAID',
            'paidAmount' => $order->total()->toEgp(),
        ]);

        $this->call(
            'POST',
            '/webhooks/payments/fawry',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X-Fawry-Signature' => hash_hmac('sha256', $payload, 'not-the-secret'),
            ],
            $payload,
        )->assertStatus(401);

        $this->assertSame(PaymentStatus::Pending, $order->fresh()->payment_status);
    }

    public function test_a_webhook_with_a_wrong_amount_is_rejected(): void
    {
        $order = $this->placeOrder('fawry');

        $payload = json_encode([
            'merchantRefNumber' => $order->number,
            'paymentStatus' => 'PAID',
            'paidAmount' => 1.0,
        ]);

        $this->call(
            'POST',
            '/webhooks/payments/fawry',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X-Fawry-Signature' => hash_hmac('sha256', $payload, (string) config('payments.webhook_secret')),
            ],
            $payload,
        )->assertOk();

        $this->assertSame(PaymentStatus::Failed, $order->fresh()->payment_status);
    }

    public function test_the_sandbox_simulator_only_exists_in_sandbox_mode(): void
    {
        $order = $this->placeOrder('fawry');

        config(['payments.sandbox' => true]);
        $this->post('/payments/'.$order->number.'/simulate')->assertRedirect();
        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);

        config(['payments.sandbox' => false]);
        $this->post('/payments/'.$order->number.'/simulate')->assertNotFound();
    }

    private function placeOrder(string $method): Order
    {
        $variant = $this->sellableProduct(stock: 5, priceEgp: 500);
        $governorate = $this->governorateRow(['shipping_minor' => Money::fromEgp(0), 'cod_fee_minor' => Money::fromEgp(0)]);

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);

        $this->post('/checkout', [
            'customer_name' => 'محمود جمال',
            'customer_phone' => '01012345678',
            'governorate_id' => $governorate->id,
            'address' => 'شارع ٩، عمارة ١٢، الدور التالت',
            'payment_method' => $method,
        ]);

        return Order::query()->firstOrFail();
    }
}
