@extends('admin.layouts.app')

@section('title', 'الأوردرات')
@section('heading', 'الأوردرات')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('admin.orders.index', ['q' => $search]) }}" class="rounded-md px-2.5 py-1.5 text-[11.5px] font-semibold transition-colors {{ $status === null ? 'bg-accent-soft text-accent' : 'text-ink-soft hover:bg-surface-2 hover:text-ink' }}">الكل</a>
            @foreach (\App\Enums\OrderStatus::cases() as $case)
                <a
                    href="{{ route('admin.orders.index', ['status' => $case->value, 'q' => $search]) }}"
                    class="rounded-md px-2.5 py-1.5 text-[11.5px] font-semibold transition-colors {{ $status === $case ? 'bg-accent-soft text-accent' : 'text-ink-soft hover:bg-surface-2 hover:text-ink' }}"
                >{{ $case->label() }} <span class="opacity-60">{{ $counts[$case->value] ?? 0 }}</span></a>
            @endforeach
        </div>

        <form method="GET" class="flex items-center gap-2">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status->value }}">
            @endif
            <input name="q" value="{{ $search }}" placeholder="رقم أوردر أو موبايل..." class="field w-52 py-2 text-xs">
            <button type="submit" class="btn btn-ghost px-4 py-2 text-xs">بحث</button>
        </form>
    </div>

    <div class="mt-4 overflow-x-auto rounded-xl border border-line bg-surface">
        <table class="w-full text-[12.5px]">
            <thead>
                <tr class="border-b border-line/70 text-[11px] text-ink-soft">
                    <th class="px-4 py-2.5 text-start font-semibold">الأوردر</th>
                    <th class="px-4 py-2.5 text-start font-semibold">العميل</th>
                    <th class="px-4 py-2.5 text-start font-semibold">المحافظة</th>
                    <th class="px-4 py-2.5 text-start font-semibold">الدفع</th>
                    <th class="px-4 py-2.5 text-start font-semibold">الإجمالي</th>
                    <th class="px-4 py-2.5 text-start font-semibold">الحالة</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-b border-line/50 last:border-0 hover:bg-surface-2/40">
                        <td class="px-4 py-2.5">
                            <p class="font-bold tabular-nums" dir="ltr">{{ $order->number }}</p>
                            <p class="text-[10.5px] text-ink-soft">{{ $order->created_at->locale('ar')->diffForHumans() }}</p>
                        </td>
                        <td class="px-4 py-2.5">
                            <p class="font-semibold">{{ $order->customer_name }}</p>
                            <p class="text-[10.5px] text-ink-soft" dir="ltr">{{ $order->customer_phone }}</p>
                        </td>
                        <td class="p-3 text-ink-soft">{{ $order->governorate_name }}</td>
                        <td class="px-4 py-2.5">
                            <p class="font-semibold">{{ $order->payment_method->label() }}</p>
                            <p class="text-[10.5px] text-ink-soft">{{ $order->payment_status->label() }}</p>
                        </td>
                        <td class="px-4 py-2.5 font-semibold tabular-nums"><x-money :amount="$order->total()" /></td>
                        <td class="px-4 py-2.5">
                            <x-admin.status-badge :status="$order->status" />
                        </td>
                        <td class="px-4 py-2.5 text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="rounded-md px-2 py-1 text-[11.5px] font-semibold text-ink-soft hover:bg-surface-2 hover:text-ink">تفاصيل</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-[12px] text-ink-soft">مفيش أوردرات بالفلتر ده.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $orders->links('partials.pagination') }}</div>
@endsection
