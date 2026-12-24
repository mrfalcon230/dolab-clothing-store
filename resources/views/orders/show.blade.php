@extends('layouts.app')

@section('title', 'أوردر '.$order->number.' — '.config('store.name'))

@section('content')
    <div class="shell pt-8">
        @if ($justPlaced)
            <div class="relative overflow-hidden rounded-[2rem] border border-line bg-surface p-7 lg:p-10">
                <div class="absolute -start-20 -top-20 size-64 rounded-full bg-emerald-100/60 blur-2xl"></div>
                <div class="relative flex flex-wrap items-start justify-between gap-6">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-extrabold text-emerald-900">
                            <x-heroicon-o-check-circle class="size-4" />
                            وصلنا أوردرك
                        </span>
                        <h1 class="mt-4 text-3xl font-extrabold sm:text-4xl">شكرًا يا {{ $order->customer_name }}!</h1>
                        <p class="mt-2 max-w-lg text-sm leading-7 text-ink-soft">
                            هنكلّمك على {{ $order->customer_phone }} لتأكيد الأوردر قبل الشحن.
                            احتفظ برقم الأوردر ده عشان تتابع بيه في أي وقت.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-line bg-canvas px-5 py-4 text-center">
                        <p class="text-[11px] font-bold text-ink-soft">رقم الأوردر</p>
                        <p class="mt-1 text-xl font-extrabold tracking-wider" dir="ltr">{{ $order->number }}</p>
                        <a href="{{ route('orders.track.show', ['number' => $order->number]) }}" class="mt-2 inline-block text-[11px] font-bold text-accent hover:underline">تتبع الأوردر</a>
                    </div>
                </div>
            </div>
        @else
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold text-ink-soft">أوردر</p>
                    <h1 class="mt-1 text-3xl font-extrabold tracking-wider" dir="ltr">{{ $order->number }}</h1>
                </div>
                <span class="rounded-full px-3 py-1.5 text-xs font-extrabold ring-1 {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
            </div>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_20rem]">
            <div class="space-y-6">
                {{-- Timeline --}}
                <section class="card p-6">
                    <h2 class="text-sm font-extrabold">حالة الأوردر</h2>

                    @if ($order->status === \App\Enums\OrderStatus::Cancelled)
                        <p class="mt-3 flex items-center gap-2 rounded-xl bg-rose-50 p-3 text-xs font-bold text-rose-900">
                            <x-heroicon-o-x-circle class="size-4" />
                            الأوردر ده ملغي والقطع رجعت للمخزون.
                        </p>
                    @else
                        <ol class="mt-5 space-y-4">
                            @foreach (\App\Enums\OrderStatus::timeline() as $index => $step)
                                @php
                                    $reached = array_search($order->status, \App\Enums\OrderStatus::timeline(), true) >= $index;
                                    $event = $order->events->firstWhere('to_status', $step);
                                @endphp
                                <li class="flex gap-3">
                                    <div class="flex flex-col items-center">
                                        <span class="grid size-7 place-items-center rounded-full text-[11px] font-extrabold {{ $reached ? 'bg-ink text-canvas' : 'bg-surface-2 text-ink-soft' }}">
                                            @if ($reached)
                                                <x-heroicon-o-check class="size-4" />
                                            @else
                                                {{ $index + 1 }}
                                            @endif
                                        </span>
                                        @unless ($loop->last)
                                            <span class="mt-1 h-8 w-px {{ $reached ? 'bg-ink/30' : 'bg-line' }}"></span>
                                        @endunless
                                    </div>
                                    <div class="pb-1">
                                        <p class="text-sm font-extrabold {{ $reached ? 'text-ink' : 'text-ink-soft' }}">{{ $step->label() }}</p>
                                        <p class="text-[11px] leading-5 text-ink-soft">{{ $step->description() }}</p>
                                        @if ($event)
                                            <p class="mt-0.5 text-[10px] font-semibold text-ink-soft/80">{{ $event->created_at?->translatedFormat('j F - g:i A') }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    @if ($order->estimatedDelivery())
                        <p class="mt-4 flex items-center gap-2 rounded-xl bg-surface-2 p-3 text-[11px] font-bold">
                            <x-heroicon-o-truck class="size-4" />
                            التوصيل المتوقع: {{ $order->estimatedDelivery()?->translatedFormat('j F Y') }} ({{ $order->governorate_name }})
                        </p>
                    @endif
                </section>

                {{-- Payment --}}
                <section class="card p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-sm font-extrabold">الدفع</h2>
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-extrabold ring-1 {{ $order->payment_status->badgeClasses() }}">
                            {{ $order->payment_status->label() }}
                        </span>
                    </div>

                    <p class="mt-2 text-xs font-bold text-ink-soft">{{ $order->payment_method->label() }}</p>

                    @if ($gateway->instructions($order))
                        <dl class="mt-4 grid gap-2 rounded-xl bg-surface-2 p-4 text-xs">
                            @foreach ($gateway->instructions($order) as $row)
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="text-ink-soft">{{ $row['label'] }}</dt>
                                    <dd class="font-extrabold" dir="auto">{{ $row['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif

                    @if (config('payments.sandbox') && $gateway->supportsCallbacks() && ! $order->isPaid())
                        <div class="mt-4 rounded-2xl border border-dashed border-amber-300 bg-amber-50 p-4">
                            <p class="flex items-center gap-2 text-[11px] font-extrabold text-amber-900">
                                <x-heroicon-o-beaker class="size-4" />
                                وضع تجريبي (Sandbox) — ده مش دفع حقيقي
                            </p>
                            <p class="mt-1 text-[11px] leading-6 text-amber-900/80">
                                الزرار ده بيعمل محاكاة لرسالة التأكيد اللي بتيجي من {{ $gateway->label() }} في الإنتاج،
                                وبيرفض أي توقيع غلط. مش بيحصّل أي فلوس.
                            </p>
                            <form method="POST" action="{{ route('payments.sandbox.simulate', $order) }}" class="mt-3">
                                @csrf
                                <button type="submit" class="btn btn-ghost w-full border-amber-300 text-xs text-amber-900 hover:bg-amber-100">
                                    <x-heroicon-o-bolt class="size-4" />
                                    محاكاة الدفع الناجح
                                </button>
                            </form>
                        </div>
                    @endif
                </section>

                {{-- Items --}}
                <section class="card p-6">
                    <h2 class="text-sm font-extrabold">القطع ({{ $order->itemsCount() }})</h2>
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($order->items as $item)
                            <li class="flex items-center gap-3 py-3">
                                @if ($item->image)
                                    <img src="{{ $item->image }}" alt="" class="size-14 rounded-lg object-cover">
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-extrabold">{{ $item->product_name }}</p>
                                    <p class="text-[11px] text-ink-soft">{{ $item->variant_label }} × {{ $item->quantity }}</p>
                                </div>
                                <span class="text-xs font-bold tabular-nums">{{ $item->lineTotal()->format() }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>

            {{-- Summary --}}
            <aside class="space-y-4 lg:sticky lg:top-28 lg:self-start">
                <div class="card p-6">
                    <h2 class="text-sm font-extrabold">الملخص</h2>

                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-ink-soft">الإجمالي الفرعي</dt>
                            <dd class="font-bold tabular-nums">{{ $order->subtotal()->format() }}</dd>
                        </div>
                        @if ($order->discount()->isPositive())
                            <div class="flex items-center justify-between text-success">
                                <dt>خصم {{ $order->coupon_code }}</dt>
                                <dd class="font-bold tabular-nums">− {{ $order->discount()->format() }}</dd>
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <dt class="text-ink-soft">الشحن</dt>
                            <dd class="font-bold tabular-nums">{{ $order->shipping()->format() }}</dd>
                        </div>
                        @if ($order->codFee()->isPositive())
                            <div class="flex items-center justify-between">
                                <dt class="text-ink-soft">رسوم التحصيل</dt>
                                <dd class="font-bold tabular-nums">{{ $order->codFee()->format() }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-4 flex items-center justify-between border-t border-line pt-4">
                        <span class="text-sm font-extrabold">الإجمالي</span>
                        <span class="text-lg font-extrabold tabular-nums">{{ $order->total()->format() }}</span>
                    </div>
                </div>

                <div class="card p-6 text-xs">
                    <h2 class="text-sm font-extrabold">العنوان</h2>
                    <p class="mt-2 leading-7 text-ink-soft">{{ $order->customer_name }}<br>{{ $order->customer_phone }}<br>{{ $order->fullAddress() }}</p>
                </div>

                <a href="{{ \App\Support\WhatsApp::link($order->whatsappSummary()) }}" target="_blank" rel="noopener" class="btn btn-ghost w-full text-xs">
                    <x-heroicon-o-chat-bubble-left-right class="size-4" />
                    كلّمنا على واتساب
                </a>
            </aside>
        </div>
    </div>
@endsection
