@extends('admin.layouts.app')

@section('title', 'مخزون '.$product->name)
@section('heading', 'مخزون: '.$product->name)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-[12px] text-ink-soft">
            كل خانة = مقاس × لون. الخانة الفاضية معناها إن التركيبة مش موجودة أصلًا.
        </p>
        <div class="flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-ghost text-xs">تعديل المنتج</a>
            <a href="{{ route('products.show', $product) }}" target="_blank" class="btn btn-ghost text-xs">عرض في المتجر</a>
        </div>
    </div>

    @php
        // Only the combinations this product actually has, so the matrix stays
        // readable on a laptop screen instead of scrolling sideways.
        $matrixColors = $colors->filter(fn ($color) => $product->variants->contains('color_id', $color->id))->values();
        $matrixSizes = $sizes->filter(fn ($size) => $product->variants->contains('size_id', $size->id))->values();
    @endphp

    <form method="POST" action="{{ route('admin.products.stock.update', $product) }}" class="mt-5">
        @csrf
        @method('PUT')

        <div class="overflow-x-auto rounded-xl border border-line bg-surface">
            <table class="w-full text-center text-[12.5px]">
                <thead>
                    <tr class="border-b border-line/70 text-[11px] text-ink-soft">
                        <th class="px-4 py-2.5 text-start font-semibold">المقاس</th>
                        @foreach ($matrixColors as $color)
                            <th class="px-3 py-2.5 font-semibold">
                                <span class="inline-block size-3 rounded-full ring-1 ring-line" style="background-color: {{ $color->hex }}"></span>
                                <span class="mt-1 block text-[10px]">{{ $color->name }}</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($matrixSizes as $size)
                        <tr class="border-b border-line/50 last:border-0">
                            <th class="px-4 py-2 text-start text-[12px] font-semibold">{{ $size->name }}</th>
                            @foreach ($matrixColors as $color)
                                @php $variant = $product->variants->firstWhere(fn ($v) => $v->size_id === $size->id && $v->color_id === $color->id); @endphp
                                <td class="px-2 py-2">
                                    @if ($variant)
                                        <input
                                            type="number"
                                            name="stock[{{ $variant->id }}]"
                                            value="{{ $variant->stock }}"
                                            min="0"
                                            class="w-16 rounded-md border border-line/80 bg-canvas px-1.5 py-1 text-center text-[12px] font-semibold tabular-nums focus:border-accent focus:outline-none {{ $variant->stock === 0 ? 'text-accent' : ($variant->isLowStock() ? 'text-ink' : 'text-ink-soft') }}"
                                        >
                                        <span class="mt-1 block text-[9px] text-ink-soft/70" dir="ltr">{{ $variant->sku }}</span>
                                    @else
                                        <span class="text-ink-soft/40">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 rounded-xl border border-line bg-surface p-4">
            <h2 class="text-[13px] font-bold">إضافة تركيبة جديدة</h2>
            <div class="mt-3 flex flex-wrap items-end gap-3">
                <div>
                    <label class="label" for="new_size_id">المقاس</label>
                    <select id="new_size_id" name="new_size_id" class="field w-32 py-2 text-xs">
                        <option value="">—</option>
                        @foreach ($sizes as $size)
                            <option value="{{ $size->id }}">{{ $size->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="new_color_id">اللون</label>
                    <select id="new_color_id" name="new_color_id" class="field w-36 py-2 text-xs">
                        <option value="">—</option>
                        @foreach ($colors as $color)
                            <option value="{{ $color->id }}">{{ $color->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="new_stock">الكمية</label>
                    <input id="new_stock" name="new_stock" type="number" min="0" value="0" class="field w-24 py-2 text-xs">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-5 text-xs">حفظ المخزون</button>
    </form>
@endsection
