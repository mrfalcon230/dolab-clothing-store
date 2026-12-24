<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\StockMovementReason;
use App\Models\Coupon;
use App\Models\Governorate;
use App\Models\Order;
use App\Models\OrderEvent;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Payments\PaymentManager;
use App\Support\Money;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Turns a cart into an order.
 *
 * Stock is re-checked against locked rows inside the transaction, so two
 * customers buying the last piece at the same time cannot both win.
 */
class CheckoutService
{
    public function __construct(
        private readonly Cart $cart,
        private readonly OrderPricing $pricing,
        private readonly PaymentManager $payments,
        private readonly OrderNumberGenerator $numbers,
    ) {}

    /**
     * @param  array{
     *     customer_name: string,
     *     customer_phone: string,
     *     governorate_id: int,
     *     city?: string|null,
     *     address: string,
     *     notes?: string|null,
     *     payment_method: PaymentMethod|string,
     *     coupon_code?: string|null
     * }  $data
     */
    public function place(array $data): Order
    {
        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'السلة فاضية. ضيف قطعة الأول.']);
        }

        $method = $data['payment_method'] instanceof PaymentMethod
            ? $data['payment_method']
            : PaymentMethod::from((string) $data['payment_method']);

        $governorate = Governorate::query()->active()->find($data['governorate_id']);

        if ($governorate === null) {
            throw ValidationException::withMessages(['governorate_id' => 'اختار المحافظة.']);
        }

        $coupon = $this->resolveCoupon($data['coupon_code'] ?? null, $this->cart->subtotal());

        $order = DB::transaction(function () use ($lines, $data, $method, $governorate, $coupon): Order {
            /** @var Collection<int, ProductVariant> $locked */
            $locked = ProductVariant::query()
                ->with('product')
                ->whereIn('id', $lines->map(fn (CartLine $line): int => $line->variant->id)->all())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = Money::zero();
            $prepared = [];

            foreach ($lines as $line) {
                $variant = $locked->get($line->variant->id);

                if ($variant === null || $variant->product === null || ! $variant->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'في قطعة في السلة بقت مش متاحة. شيلها وكمّل.',
                    ]);
                }

                if ($variant->stock < $line->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => sprintf(
                            'الكمية المتاحة من %s (%s) بقت %d. عدّل السلة وكمّل.',
                            $variant->product->name,
                            $variant->label(),
                            $variant->stock,
                        ),
                    ]);
                }

                $unit = $variant->product->price();
                $subtotal = $subtotal->plus($unit->times($line->quantity));
                $prepared[] = ['variant' => $variant, 'quantity' => $line->quantity, 'unit' => $unit];
            }

            $totals = $this->pricing->calculate($subtotal, $governorate, $method, $coupon);

            $order = Order::create([
                'number' => $this->numbers->generate(),
                'status' => OrderStatus::Pending,
                'payment_method' => $method,
                'payment_status' => PaymentStatus::Pending,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'governorate_id' => $governorate->id,
                'governorate_name' => $governorate->name,
                'city' => $data['city'] ?? null,
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
                'subtotal_minor' => $totals->subtotal,
                'discount_minor' => $totals->discount,
                'shipping_minor' => $totals->shipping,
                'cod_fee_minor' => $totals->codFee,
                'total_minor' => $totals->total,
                'coupon_code' => $coupon?->code,
                'delivery_days' => $governorate->delivery_days,
            ]);

            foreach ($prepared as $row) {
                /** @var ProductVariant $variant */
                $variant = $row['variant'];
                $quantity = (int) $row['quantity'];
                /** @var Money $unit */
                $unit = $row['unit'];
                $product = $variant->product;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'product_slug' => $product->slug,
                    'size_name' => $variant->size?->name,
                    'color_name' => $variant->color?->name,
                    'color_hex' => $variant->color?->hex,
                    'sku' => $variant->sku,
                    'image' => $product->primaryImage(),
                    'unit_price_minor' => $unit,
                    'quantity' => $quantity,
                    'line_total_minor' => $unit->times($quantity),
                ]);

                $variant->decrement('stock', $quantity);

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'order_id' => $order->id,
                    'delta' => -$quantity,
                    'reason' => StockMovementReason::OrderPlaced,
                    'note' => 'أوردر '.$order->number,
                ]);
            }

            OrderEvent::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => OrderStatus::Pending,
                'note' => 'تم إنشاء الأوردر',
                'created_by' => 'customer',
                'created_at' => Carbon::now(),
            ]);

            if ($coupon !== null) {
                $coupon->increment('used_count');
            }

            return $order;
        });

        // The gateway call happens after the order is safely stored: a provider
        // timeout must not roll back the customer's order.
        $gateway = $this->payments->driver($method);
        $result = $gateway->charge($order);

        $order->forceFill([
            'payment_status' => $result->status,
            'payment_reference' => $result->reference ?? $order->payment_reference,
        ])->save();

        $this->cart->clear();

        return $order->refresh()->load(['items', 'events']);
    }

    public function resolveCoupon(?string $code, Money $subtotal): ?Coupon
    {
        $code = trim((string) $code);

        if ($code === '') {
            return null;
        }

        $coupon = Coupon::query()->where('code', strtoupper($code))->first();

        if ($coupon === null) {
            throw ValidationException::withMessages(['coupon_code' => 'الكود ده مش موجود.']);
        }

        if (! $coupon->isUsableAt(Carbon::now())) {
            throw ValidationException::withMessages(['coupon_code' => 'الكود ده انتهت صلاحيته.']);
        }

        if (! $coupon->meetsMinimum($subtotal)) {
            throw ValidationException::withMessages([
                'coupon_code' => 'الكود ده بيشتغل على أوردرات من '.$coupon->min_subtotal_minor?->format().' وفوق.',
            ]);
        }

        return $coupon;
    }
}
