@extends('admin.layouts.app')

@section('title', 'أوردر '.$order->number)
@section('heading', 'أوردر '.$order->number)

@section('content')
    <div class="grid gap-6 xl:grid-cols-[1fr_21rem]">
        <div class="space-y-6">
            <section class="card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold text-ink-soft">الأوردر</p>
                        <p class="text-xl font-extrabold" dir="ltr">{{ $order->number }}</p>
                        <p class="mt-1 text-[11px] text-ink-soft">{{ $order->created_at->translatedFormat('j F Y - g:i A') }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1.5 text-xs font-extrabold ring-1 {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                </div>

                <div class="mt-5 grid gap-4 text-xs sm:grid-cols-2">
                    <div class="rounded-xl bg-surface-2 p-4">
                        <p class="font-extrabold">العميل</p>
                        <p class="mt-1 text-ink-soft">{{ $order->customer_name }}</p>
                        <p class="text-ink-soft" dir="ltr">{{ $order->customer_phone }}</p>
                    </div>
                    <div class="rounded-xl bg-surface-2 p-4">
                        <p class="font-extrabold">العنوان</p>
                        <p class="mt-1 leading-6 text-ink-soft">{{ $order->fullAddress() }}</p>
                    </div>
                    @if ($order->notes)
                        <div class="rounded-xl bg-surface-2 p-4 sm:col-span-2">
                            <p class="font-extrabold">ملاحظات العميل</p>
                            <p class="mt-1 text-ink-soft">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </section>

            <section class="card overflow-hidden">
                <h2 class="border-b border-line p-5 text-sm font-extrabold">القطع ({{ $order->itemsCount() }})</h2>
                <table class="w-full text-xs">
                    <thead class="bg-surface-2 text-[11px]">
                        <tr>
                            <th class="p-3 text-start font-extrabold">القطعة</th>
                            <th class="p-3 text-start font-extrabold">SKU</th>
                            <th class="p-3 text-start font-extrabold">السعر</th>
                            <th class="p-3 text-start font-extrabold">الكمية</th>
                            <th class="p-3 text-start font-extrabold">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="p-3">
                                    <p class="font-extrabold">{{ $item->product_name }}</p>
                                    <p class="text-[10px] text-ink-soft">{{ $item->variant_label }}</p>
                                </td>
                                <td class="p-3 text-ink-soft" dir="ltr">{{ $item->sku }}</td>
                                <td class="p-3 tabular-nums">{{ $item->unitPrice()->format() }}</td>
                                <td class="p-3 tabular-nums">{{ $item->quantity }}</td>
                                <td class="p-3 font-bold tabular-nums">{{ $item->lineTotal()->format() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <dl class="space-y-2 border-t border-line p-5 text-xs">
                    <div class="flex justify-between"><dt class="text-ink-soft">الإجمالي الفرعي</dt><dd class="font-bold tabular-nums">{{ $order->subtotal()->format() }}</dd></div>
                    @if ($order->discount()->isPositive())
                        <div class="flex justify-between text-emerald-700"><dt>خصم {{ $order->coupon_code }}</dt><dd class="font-bold tabular-nums">− {{ $order->discount()->format() }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt class="text-ink-soft">الشحن</dt><dd class="font-bold tabular-nums">{{ $order->shipping()->format() }}</dd></div>
                    @if ($order->codFee()->isPositive())
                        <div class="flex justify-between"><dt class="text-ink-soft">رسوم التحصيل</dt><dd class="font-bold tabular-nums">{{ $order->codFee()->format() }}</dd></div>
                    @endif
                    <div class="flex justify-between border-t border-line pt-2 text-sm"><dt class="font-extrabold">الإجمالي</dt><dd class="font-extrabold tabular-nums">{{ $order->total()->format() }}</dd></div>
                </dl>
            </section>

            <section class="card p-6">
                <h2 class="text-sm font-extrabold">سجل الحالات</h2>
                <ol class="mt-4 space-y-3 text-xs">
                    @foreach ($order->events as $event)
                        <li class="flex gap-3">
                            <span class="mt-1 size-2 shrink-0 rounded-full bg-ink/40"></span>
                            <div>
                                <p class="font-bold">
                                    {{ $event->to_status?->label() }}
                                    @if ($event->note) <span class="text-ink-soft">— {{ $event->note }}</span> @endif
                                </p>
                                <p class="text-[10px] text-ink-soft">{{ $event->created_at?->translatedFormat('j M - g:i A') }} · {{ $event->created_by }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <aside class="space-y-4">
            <section class="card p-5">
                <h2 class="text-sm font-extrabold">تغيير الحالة</h2>

                @if ($order->status->allowedTransitions() === [])
                    <p class="mt-3 text-xs text-ink-soft">الحالة دي نهائية.</p>
                @else
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-3 space-y-3">
                        @csrf
                        @method('PATCH')

                        <select name="status" class="field py-2 text-xs" required>
                            @foreach ($order->status->allowedTransitions() as $next)
                                <option value="{{ $next->value }}">{{ $next->label() }}</option>
                            @endforeach
                        </select>

                        <input name="note" placeholder="ملاحظة (اختياري)" class="field py-2 text-xs">
                        <x-field-error name="status" />

                        <button type="submit" class="btn btn-primary w-full text-xs">تنفيذ</button>
                        <p class="text-[10px] leading-5 text-ink-soft">الإلغاء بيرجّع القطع للمخزون تلقائيًا.</p>
                    </form>
                @endif
            </section>

            <section class="card p-5">
                <h2 class="text-sm font-extrabold">الدفع</h2>
                <p class="mt-2 text-xs">
                    <span class="rounded-full px-2 py-1 text-[10px] font-extrabold ring-1 {{ $order->payment_status->badgeClasses() }}">{{ $order->payment_status->label() }}</span>
                    <span class="ms-1 text-ink-soft">{{ $order->payment_method->label() }}</span>
                </p>
                @if ($order->payment_reference)
                    <p class="mt-2 text-[11px] text-ink-soft">المرجع: <span dir="ltr" class="font-bold">{{ $order->payment_reference }}</span></p>
                @endif

                <form method="POST" action="{{ route('admin.orders.payment', $order) }}" class="mt-3 space-y-2">
                    @csrf
                    @method('PATCH')
                    <select name="payment_status" class="field py-2 text-xs">
                        @foreach (\App\Enums\PaymentStatus::cases() as $paymentStatus)
                            <option value="{{ $paymentStatus->value }}" @selected($order->payment_status === $paymentStatus)>{{ $paymentStatus->label() }}</option>
                        @endforeach
                    </select>
                    <input name="payment_reference" value="{{ $order->payment_reference }}" placeholder="مرجع الدفع" class="field py-2 text-xs" dir="ltr">
                    <button type="submit" class="btn btn-ghost w-full text-xs">تحديث الدفع</button>
                </form>
            </section>

            <a href="{{ route('orders.track.show', ['number' => $order->number]) }}" target="_blank" class="btn btn-ghost w-full text-xs">صفحة تتبع العميل</a>
        </aside>
    </div>
@endsection
