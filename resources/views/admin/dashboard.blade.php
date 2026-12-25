@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')
@section('heading', 'نظرة سريعة')

@section('content')
    {{-- Metric cards: equal size, big number, small label on top, one accent only. --}}
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'أوردرات النهاردة', 'value' => $todayCount, 'icon' => 'clipboard-document-list'],
            ['label' => 'إيراد النهاردة', 'value' => $todayRevenue, 'icon' => 'banknotes', 'money' => true],
            ['label' => 'أوردرات محتاجة تأكيد', 'value' => $pendingCount, 'icon' => 'clock'],
            ['label' => 'مقاسات مخلّصة', 'value' => $variantsOutOfStock, 'icon' => 'exclamation-triangle'],
        ] as $card)
            <div class="flex flex-col justify-between rounded-xl border border-line bg-surface p-4">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-[11px] font-semibold text-ink-soft">{{ $card['label'] }}</p>
                    <x-dynamic-component :component="'heroicon-o-'.$card['icon']" class="size-4 shrink-0 text-ink-soft/60" stroke-width="1.5" />
                </div>
                <p class="mt-3 text-[28px] font-extrabold leading-none tabular-nums tracking-tight">
                    @if (! empty($card['money']))
                        <x-money :amount="$card['value']" />
                    @else
                        {{ $card['value'] }}
                    @endif
                </p>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 xl:grid-cols-[1.5fr_1fr]">
        <section class="rounded-xl border border-line bg-surface">
            <div class="flex items-center justify-between px-4 py-3">
                <h2 class="text-[13px] font-bold">آخر الأوردرات</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-[11.5px] font-semibold text-accent hover:underline">كل الأوردرات</a>
            </div>

            <table class="w-full text-[12.5px]">
                <thead>
                    <tr class="border-y border-line/70 text-[11px] font-semibold text-ink-soft">
                        <th class="px-4 py-2 text-start font-semibold">الأوردر</th>
                        <th class="px-4 py-2 text-start font-semibold">العميل</th>
                        <th class="px-4 py-2 text-start font-semibold">الإجمالي</th>
                        <th class="px-4 py-2 text-start font-semibold">الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr class="border-b border-line/50 last:border-0 hover:bg-surface-2/40">
                            <td class="px-4 py-2.5">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-bold tabular-nums" dir="ltr">{{ $order->number }}</a>
                                <p class="text-[10.5px] text-ink-soft">{{ $order->created_at->locale('ar')->diffForHumans() }}</p>
                            </td>
                            <td class="px-4 py-2.5">
                                <p class="font-semibold">{{ $order->customer_name }}</p>
                                <p class="text-[10.5px] text-ink-soft" dir="ltr">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="px-4 py-2.5 font-semibold tabular-nums"><x-money :amount="$order->total()" /></td>
                            <td class="px-4 py-2.5"><x-admin.status-badge :status="$order->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-[12px] text-ink-soft">مفيش أوردرات لسه.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        {{-- Low stock: a clean list, not cards. --}}
        <section class="rounded-xl border border-line bg-surface">
            <div class="flex items-center justify-between px-4 py-3">
                <h2 class="text-[13px] font-bold">مخزون قرب يخلص</h2>
                <a href="{{ route('admin.products.index') }}" class="text-[11.5px] font-semibold text-accent hover:underline">المنتجات</a>
            </div>

            <ul class="border-t border-line/70">
                @forelse ($lowStock as $variant)
                    <li class="flex items-center justify-between gap-3 border-b border-line/50 px-4 py-2.5 last:border-0">
                        <div class="min-w-0">
                            <p class="truncate text-[12.5px] font-semibold">{{ $variant->product?->name }}</p>
                            <p class="text-[10.5px] text-ink-soft">{{ $variant->label() }}</p>
                        </div>
                        <span class="shrink-0 text-[11.5px] font-bold tabular-nums {{ $variant->stock === 0 ? 'text-accent' : 'text-ink-soft' }}">
                            {{ $variant->stock === 0 ? 'خلص' : $variant->stock.' قطعة' }}
                        </span>
                    </li>
                @empty
                    <li class="px-4 py-8 text-center text-[12px] text-ink-soft">المخزون كله تمام.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
