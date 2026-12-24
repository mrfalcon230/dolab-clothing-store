@extends('admin.layouts.app')

@section('title', 'المنتجات')
@section('heading', 'المنتجات')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex items-center gap-2">
            <input name="q" value="{{ $search }}" placeholder="دوّر باسم المنتج..." class="field w-56 py-2 text-xs">
            <button type="submit" class="btn btn-ghost px-4 py-2 text-xs">بحث</button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary text-xs">
            <x-heroicon-o-plus class="size-4" />
            منتج جديد
        </a>
    </div>

    <div class="card mt-5 overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface-2 text-[11px]">
                <tr>
                    <th class="p-3 text-start font-extrabold">المنتج</th>
                    <th class="p-3 text-start font-extrabold">القسم</th>
                    <th class="p-3 text-start font-extrabold">السعر</th>
                    <th class="p-3 text-start font-extrabold">التركيبات</th>
                    <th class="p-3 text-start font-extrabold">المخزون</th>
                    <th class="p-3 text-start font-extrabold">الحالة</th>
                    <th class="p-3 text-start font-extrabold"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($products as $product)
                    <tr class="hover:bg-surface-2/50">
                        <td class="p-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->primaryImage() }}" alt="" class="size-10 rounded-lg object-cover">
                                <div class="min-w-0">
                                    <p class="truncate font-extrabold">{{ $product->name }}</p>
                                    <p class="text-[10px] text-ink-soft" dir="ltr">{{ $product->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-3 text-ink-soft">{{ $product->category?->name }}</td>
                        <td class="p-3 font-bold tabular-nums">{{ $product->price()->format() }}</td>
                        <td class="p-3 tabular-nums text-ink-soft">{{ $product->variants_count }}</td>
                        <td class="p-3">
                            <span class="rounded-full px-2 py-1 text-[10px] font-extrabold {{ ($product->stock_total ?? 0) > 0 ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900' }}">
                                {{ $product->stock_total ?? 0 }}
                            </span>
                        </td>
                        <td class="p-3">
                            @if ($product->is_active)
                                <span class="text-[10px] font-extrabold text-emerald-700">ظاهر</span>
                            @else
                                <span class="text-[10px] font-extrabold text-ink-soft">مخفي</span>
                            @endif
                        </td>
                        <td class="p-3">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('admin.products.stock', $product) }}" class="rounded-lg bg-surface-2 px-2 py-1.5 font-bold hover:bg-line">المخزون</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-surface-2 px-2 py-1.5 font-bold hover:bg-line">تعديل</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $products->links('partials.pagination') }}</div>
@endsection
