@extends('admin.layouts.app')

@section('title', 'الأوردرات')
@section('heading', 'الأوردرات')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('admin.orders.index', ['q' => $search]) }}" class="rounded-full px-3 py-1.5 {{ $status === null ? 'bg-ink text-canvas' : 'bg-surface-2 text-ink-soft hover:text-ink' }}">الكل</a>
            @foreach (\App\Enums\OrderStatus::cases() as $case)
                <a
                    href="{{ route('admin.orders.index', ['status' => $case->value, 'q' => $search]) }}"
                    class="rounded-full px-3 py-1.5 {{ $status === $case ? 'bg-ink text-canvas' : 'bg-surface-2 text-ink-soft hover:text-ink' }}"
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

    <div class="card mt-5 overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface-2 text-[11px]">
                <tr>
                    <th class="p-3 text-start font-extrabold">الأوردر</th>
                    <th class="p-3 text-start font-extrabold">العميل</th>
                    <th class="p-3 text-start font-extrabold">المحافظة</th>
                    <th class="p-3 text-start font-extrabold">الدفع</th>
                    <th class="p-3 text-start font-extrabold">الإجمالي</th>
                    <th class="p-3 text-start font-extrabold">الحالة</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($orders as $order)
                    <tr class="hover:bg-surface-2/50">
                        <td class="p-3">
                            <p class="font-extrabold" dir="ltr">{{ $order->number }}</p>
                            <p class="text-[10px] text-ink-soft">{{ $order->created_at->translatedFormat('j M - g:i A') }}</p>
                        </td>
                        <td class="p-3">
                            <p class="font-bold">{{ $order->customer_name }}</p>
                            <p class="text-[10px] text-ink-soft" dir="ltr">{{ $order->customer_phone }}</p>
                        </td>
                        <td class="p-3 text-ink-soft">{{ $order->governorate_name }}</td>
                        <td class="p-3">
                            <p class="font-bold">{{ $order->payment_method->label() }}</p>
                            <span class="rounded-full px-1.5 py-0.5 text-[9px] font-extrabold ring-1 {{ $order->payment_status->badgeClasses() }}">{{ $order->payment_status->label() }}</span>
                        </td>
                        <td class="p-3 font-bold tabular-nums">{{ $order->total()->format() }}</td>
                        <td class="p-3">
                            <span class="rounded-full px-2 py-1 text-[10px] font-extrabold ring-1 {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                        </td>
                        <td class="p-3 text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="rounded-lg bg-surface-2 px-2 py-1.5 font-bold hover:bg-line">تفاصيل</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-8 text-center text-ink-soft">مفيش أوردرات بالفلتر ده.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $orders->links('partials.pagination') }}</div>
@endsection
