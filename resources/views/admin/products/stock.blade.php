@extends('admin.layouts.app')

@section('title', 'مخزون '.$product->name)
@section('heading', 'مخزون: '.$product->name)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-ink-soft">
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

        <div class="card overflow-x-auto">
            <table class="w-full text-center text-xs">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="p-3 text-start font-extrabold">المقاس</th>
                        @foreach ($matrixColors as $color)
                            <th class="p-3 font-extrabold">
                                <span class="inline-block size-3 rounded-full ring-1 ring-line" style="background-color: {{ $color->hex }}"></span>
                                <span class="mt-1 block text-[10px]">{{ $color->name }}</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($matrixSizes as $size)
                        <tr>
                            <th class="p-3 text-start font-extrabold">{{ $size->name }}</th>
                            @foreach ($matrixColors as $color)
                                @php $variant = $product->variants->firstWhere(fn ($v) => $v->size_id === $size->id && $v->color_id === $color->id); @endphp
                                <td class="p-2">
                                    @if ($variant)
                                        <input
                                            type="number"
                                            name="stock[{{ $variant->id }}]"
                                            value="{{ $variant->stock }}"
                                            min="0"
                                            class="w-20 rounded-lg border border-line bg-canvas px-2 py-1.5 text-center text-xs font-bold tabular-nums focus:border-accent focus:outline-none {{ $variant->stock === 0 ? 'text-rose-600' : ($variant->isLowStock() ? 'text-amber-700' : '') }}"
                                        >
                                        <span class="mt-1 block text-[9px] text-ink-soft" dir="ltr">{{ $variant->sku }}</span>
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

        <div class="card mt-5 p-5">
            <h2 class="text-sm font-extrabold">إضافة تركيبة جديدة</h2>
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
