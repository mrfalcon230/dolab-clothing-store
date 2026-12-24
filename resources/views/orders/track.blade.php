@extends('layouts.app')

@section('title', 'تتبع أوردر — '.config('store.name'))

@section('content')
    <div class="shell max-w-3xl pt-10">
        <h1 class="text-3xl font-extrabold sm:text-4xl">تتبع أوردرك</h1>
        <p class="mt-2 text-sm text-ink-soft">اكتب رقم الأوردر اللي وصلك بعد الشراء، من غير تسجيل دخول.</p>

        @include('partials.flash')

        <form method="POST" action="{{ route('orders.track.lookup') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
            @csrf
            <input
                name="number"
                type="text"
                value="{{ old('number', $order->number ?? '') }}"
                class="field flex-1 text-center font-extrabold tracking-widest uppercase"
                placeholder="DLB-2612-7K4M"
                dir="ltr"
                required
            >
            <button type="submit" class="btn btn-primary shrink-0">
                <x-heroicon-o-magnifying-glass class="size-4" />
                دور على الأوردر
            </button>
        </form>

        @if (isset($order))
            <div class="mt-8 space-y-5">
                <div class="card p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold text-ink-soft">أوردر</p>
                            <p class="text-xl font-extrabold tracking-wider" dir="ltr">{{ $order->number }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1.5 text-xs font-extrabold ring-1 {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                    </div>

                    <ol class="mt-6 space-y-4">
                        @foreach (\App\Enums\OrderStatus::timeline() as $index => $step)
                            @php
                                $reached = $order->status === \App\Enums\OrderStatus::Cancelled
                                    ? false
                                    : array_search($order->status, \App\Enums\OrderStatus::timeline(), true) >= $index;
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
                                <div>
                                    <p class="text-sm font-extrabold {{ $reached ? 'text-ink' : 'text-ink-soft' }}">{{ $step->label() }}</p>
                                    <p class="text-[11px] leading-5 text-ink-soft">{{ $step->description() }}</p>
                                    @if ($event)
                                        <p class="mt-0.5 text-[10px] font-semibold text-ink-soft/80">{{ $event->created_at?->translatedFormat('j F - g:i A') }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    @if ($order->status === \App\Enums\OrderStatus::Cancelled)
                        <p class="mt-4 flex items-center gap-2 rounded-xl bg-rose-50 p-3 text-xs font-bold text-rose-900">
                            <x-heroicon-o-x-circle class="size-4" />
                            الأوردر ده ملغي.
                        </p>
                    @endif
                </div>

                <div class="card p-6">
                    <h2 class="text-sm font-extrabold">القطع</h2>
                    <ul class="mt-3 divide-y divide-line text-xs">
                        @foreach ($order->items as $item)
                            <li class="flex items-center justify-between gap-3 py-2.5">
                                <span class="font-bold">{{ $item->product_name }} <span class="text-ink-soft">({{ $item->variant_label }}) × {{ $item->quantity }}</span></span>
                                <span class="font-bold tabular-nums">{{ $item->lineTotal()->format() }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-3 flex items-center justify-between border-t border-line pt-3 text-sm">
                        <span class="font-extrabold">الإجمالي</span>
                        <span class="font-extrabold tabular-nums">{{ $order->total()->format() }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ \App\Support\WhatsApp::link($order->whatsappSummary()) }}" target="_blank" rel="noopener" class="btn btn-ghost text-xs">
                        <x-heroicon-o-chat-bubble-left-right class="size-4" />
                        كلّمنا عن الأوردر
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-primary text-xs">كمّل تسوّق</a>
                </div>
            </div>
        @endif
    </div>
@endsection
