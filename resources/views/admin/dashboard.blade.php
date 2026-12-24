@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')
@section('heading', 'نظرة سريعة')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'أوردرات النهاردة', 'value' => $todayCount, 'icon' => 'clipboard-document-list'],
            ['label' => 'إيراد النهاردة', 'value' => $todayRevenue->format(), 'icon' => 'banknotes'],
            ['label' => 'أوردرات محتاجة تأكيد', 'value' => $pendingCount, 'icon' => 'clock'],
            ['label' => 'مقاسات مخلّصة', 'value' => $variantsOutOfStock, 'icon' => 'exclamation-triangle'],
        ] as $card)
            <div class="card p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold text-ink-soft">{{ $card['label'] }}</p>
                    <span class="grid size-8 place-items-center rounded-xl bg-surface-2 text-ink-soft">
                        <x-dynamic-component :component="'heroicon-o-'.$card['icon']" class="size-4" />
                    </span>
                </div>
                <p class="mt-2 text-2xl font-extrabold tabular-nums">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-line p-5">
                <h2 class="text-sm font-extrabold">آخر الأوردرات</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-accent hover:underline">كل الأوردرات</a>
            </div>

            <table class="w-full text-xs">
                <thead class="bg-surface-2 text-[11px]">
                    <tr>
                        <th class="p-3 text-start font-extrabold">الأوردر</th>
                        <th class="p-3 text-start font-extrabold">العميل</th>
                        <th class="p-3 text-start font-extrabold">الإجمالي</th>
                        <th class="p-3 text-start font-extrabold">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-surface-2/60">
                            <td class="p-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-extrabold" dir="ltr">{{ $order->number }}</a>
                                <p class="text-[10px] text-ink-soft">{{ $order->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="p-3">
                                <p class="font-bold">{{ $order->customer_name }}</p>
                                <p class="text-[10px] text-ink-soft" dir="ltr">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="p-3 font-bold tabular-nums">{{ $order->total()->format() }}</td>
                            <td class="p-3">
                                <span class="rounded-full px-2 py-1 text-[10px] font-extrabold ring-1 {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-ink-soft">مفيش أوردرات لسه.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-line p-5">
                <h2 class="text-sm font-extrabold">مخزون قرب يخلص</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-accent hover:underline">المنتجات</a>
            </div>

            <ul class="divide-y divide-line text-xs">
                @forelse ($lowStock as $variant)
                    <li class="flex items-center justify-between gap-3 p-3">
                        <div class="min-w-0">
                            <p class="truncate font-bold">{{ $variant->product?->name }}</p>
                            <p class="text-[10px] text-ink-soft">{{ $variant->label() }}</p>
                        </div>
                        <span class="rounded-full px-2 py-1 text-[10px] font-extrabold {{ $variant->stock === 0 ? 'bg-rose-100 text-rose-900' : 'bg-amber-100 text-amber-900' }}">
                            {{ $variant->stock === 0 ? 'خلص' : $variant->stock.' قطعة' }}
                        </span>
                    </li>
                @empty
                    <li class="p-6 text-center text-ink-soft">المخزون كله تمام.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
