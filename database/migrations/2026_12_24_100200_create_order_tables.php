<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('type')->default('percent');
            $table->unsignedInteger('value');
            $table->unsignedInteger('min_subtotal_minor')->nullable();
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('number')->unique();
            $table->string('status')->default('pending');
            $table->string('payment_method')->default('cod');
            $table->string('payment_status')->default('pending');
            $table->string('payment_reference')->nullable();

            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->foreignId('governorate_id')->nullable()->constrained()->nullOnDelete();
            $table->string('governorate_name');
            $table->string('city')->nullable();
            $table->string('address');
            $table->text('notes')->nullable();

            $table->unsignedInteger('subtotal_minor');
            $table->unsignedInteger('discount_minor')->default(0);
            $table->unsignedInteger('shipping_minor')->default(0);
            $table->unsignedInteger('cod_fee_minor')->default(0);
            $table->unsignedInteger('total_minor');
            $table->string('coupon_code')->nullable();
            $table->unsignedTinyInteger('delivery_days')->default(3);

            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('created_at');
        });

        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            // Snapshots: an order must keep reading the same after the catalogue changes.
            $table->string('product_name');
            $table->string('product_slug')->nullable();
            $table->string('size_name')->nullable();
            $table->string('color_name')->nullable();
            $table->string('color_hex', 9)->nullable();
            $table->string('sku')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('unit_price_minor');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('line_total_minor');
            $table->timestamps();
        });

        Schema::create('order_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->string('note')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_events');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
    }
};
