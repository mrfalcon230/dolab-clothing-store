<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\StockMovementReason;
use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\StockMovement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * The size x color stock matrix. One screen where the whole inventory of a
 * product can be read and edited at once.
 */
class StockController extends Controller
{
    public function edit(Product $product): View
    {
        $product->load(['variants.color', 'variants.size']);

        return view('admin.products.stock', [
            'product' => $product,
            'sizes' => Size::query()->ordered()->get(),
            'colors' => Color::query()->ordered()->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['nullable', 'array'],
            'stock.*' => ['integer', 'min:0', 'max:100000'],
            'new_size_id' => ['nullable', 'integer', 'exists:sizes,id'],
            'new_color_id' => ['nullable', 'integer', 'exists:colors,id'],
            'new_stock' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        DB::transaction(function () use ($validated, $product, $request): void {
            $variants = $product->variants()->get()->keyBy('id');

            foreach ($validated['stock'] ?? [] as $variantId => $newStock) {
                $variant = $variants->get((int) $variantId);

                if ($variant === null) {
                    continue;
                }

                $delta = (int) $newStock - $variant->stock;

                if ($delta === 0) {
                    continue;
                }

                $variant->update(['stock' => (int) $newStock]);

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'delta' => $delta,
                    'reason' => StockMovementReason::ManualAdjustment,
                    'note' => 'تعديل من لوحة التحكم',
                    'user_id' => $request->user()?->id,
                ]);
            }

            if (filled($validated['new_size_id'] ?? null) && filled($validated['new_color_id'] ?? null)) {
                $exists = $product->variants()
                    ->where('size_id', $validated['new_size_id'])
                    ->where('color_id', $validated['new_color_id'])
                    ->exists();

                if (! $exists) {
                    $size = Size::query()->find($validated['new_size_id']);
                    $color = Color::query()->find($validated['new_color_id']);

                    $variant = $product->variants()->create([
                        'size_id' => $size->id,
                        'color_id' => $color->id,
                        'sku' => sprintf('DLB-%02d-%s-%s', $product->id, strtoupper($color->slug), strtoupper($size->code)),
                        'stock' => (int) ($validated['new_stock'] ?? 0),
                        'low_stock_threshold' => 3,
                    ]);

                    if ($variant->stock > 0) {
                        StockMovement::create([
                            'product_variant_id' => $variant->id,
                            'delta' => $variant->stock,
                            'reason' => StockMovementReason::Restock,
                            'note' => 'إضافة تركيبة جديدة',
                            'user_id' => $request->user()?->id,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.products.stock', $product)->with('status', 'تم تحديث المخزون.');
    }
}
