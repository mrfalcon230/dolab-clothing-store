@extends('layouts.app')

@section('title', 'السلة — '.config('store.name'))

@section('content')
    <div class="shell pt-8">
        <nav class="flex items-center gap-2 text-xs font-semibold text-ink-soft">
            <a href="{{ route('home') }}" class="hover:text-ink">الرئيسية</a>
            <x-heroicon-o-chevron-left class="size-3.5" />
            <span class="text-ink">السلة</span>
        </nav>

        <h1 class="mt-6 text-3xl font-extrabold sm:text-4xl">السلة</h1>

        @include('partials.flash')

        @if ($lines->isEmpty())
            <div class="card mt-8 flex flex-col items-center gap-4 px-6 py-20 text-center">
                <span class="grid size-16 place-items-center rounded-2xl bg-surface-2 text-ink-soft">
                    <x-heroicon-o-shopping-bag class="size-7" />
                </span>
                <div>
                    <p class="text-lg font-extrabold">السلة فاضية</p>
                    <p class="mt-1 text-sm text-ink-soft">ابدأ من الكوليكشن واختار مقاسك.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-primary">اتفرج على الهدوم</a>
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem] lg:gap-12">
                <div class="space-y-4">
                    @foreach ($lines as $line)
                        <article class="card flex gap-4 p-4">
                            <a href="{{ route('products.show', $line->product) }}" class="shrink-0">
                                <img src="{{ $line->image() }}" alt="{{ $line->product->name }}" class="size-24 rounded-xl object-cover sm:size-28">
                            </a>

                            <div class="flex min-w-0 flex-1 flex-col">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ route('products.show', $line->product) }}" class="block truncate text-sm font-extrabold hover:text-accent">{{ $line->product->name }}</a>
                                        <p class="mt-1 flex items-center gap-2 text-xs text-ink-soft">
                                            <span>{{ $line->variantLabel() }}</span>
                                            @if ($line->variant->color)
                                                <span class="inline-block size-2.5 rounded-full ring-1 ring-line" style="background-color: {{ $line->variant->color->hex }}"></span>
                                            @endif
                                        </p>
                                        <p class="mt-1 text-xs text-ink-soft">{{ $line->unitPrice()->format() }} للقطعة</p>
                                    </div>

                                    <form method="POST" action="{{ route('cart.destroy', $line->variant) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full p-2 text-ink-soft transition hover:bg-rose-50 hover:text-rose-600" aria-label="شيل">
                                            <x-heroicon-o-trash class="size-4" />
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-auto flex items-end justify-between gap-3 pt-3">
                                    <form method="POST" action="{{ route('cart.update', $line->variant) }}" class="flex items-center gap-1 rounded-full border border-line p-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="quantity" value="{{ max(0, $line->quantity - 1) }}" class="grid size-8 place-items-center rounded-full hover:bg-surface-2" aria-label="أقل">
                                            <x-heroicon-o-minus class="size-3.5" />
                                        </button>
                                        <span class="min-w-6 text-center text-sm font-extrabold tabular-nums">{{ $line->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ min($line->maxQuantity(), $line->quantity + 1) }}" class="grid size-8 place-items-center rounded-full hover:bg-surface-2" aria-label="أكثر">
                                            <x-heroicon-o-plus class="size-3.5" />
                                        </button>
                                    </form>

                                    <p class="text-sm font-extrabold tabular-nums">{{ $line->lineTotal()->format() }}</p>
                                </div>

                                @unless ($line->isAvailable())
                                    <p class="mt-2 flex items-center gap-1.5 text-xs font-bold text-rose-600">
                                        <x-heroicon-o-exclamation-triangle class="size-4" />
                                        الكمية المطلوبة مش متاحة دلوقتي (المتاح {{ $line->availableStock() }}).
                                    </p>
                                @endunless
                            </div>
                        </article>
                    @endforeach

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <a href="{{ route('products.index') }}" class="flex items-center gap-1.5 text-sm font-bold text-accent hover:underline">
                            <x-heroicon-o-arrow-right class="size-4" />
                            كمّل تسوّق
                        </a>

                        @php
                            $cartMessage = "أهلًا دولاب 👋\nعايز أطلب:\n" . $lines->map(fn ($l) => '• '.$l->product->name.' ('.$l->variantLabel().') × '.$l->quantity)->implode("\n") . "\n\nالإجمالي قبل الشحن: " . $subtotal->format();
                        @endphp
                        <a href="{{ \App\Support\WhatsApp::link($cartMessage) }}" target="_blank" rel="noopener" class="btn btn-ghost text-xs">
                            <x-heroicon-o-chat-bubble-left-right class="size-4" />
                            اطلب السلة على واتساب
                        </a>
                    </div>
                </div>

                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <div class="card p-6">
                        <h2 class="text-sm font-extrabold">ملخص الأوردر</h2>

                        <dl class="mt-4 space-y-2.5 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="text-ink-soft">الإجمالي الفرعي</dt>
                                <dd class="font-bold tabular-nums">{{ $subtotal->format() }}</dd>
                            </div>

                            @if ($coupon)
                                <div class="flex items-center justify-between text-success">
                                    <dt>خصم {{ $coupon->code }}</dt>
                                    <dd class="font-bold tabular-nums">− {{ $discount->format() }}</dd>
                                </div>
                            @endif

                            <div class="flex items-center justify-between">
                                <dt class="text-ink-soft">الشحن</dt>
                                <dd class="text-xs font-bold text-ink-soft">بيتحسب في الشيك أوت</dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center justify-between border-t border-line pt-4">
                            <span class="text-sm font-extrabold">الإجمالي</span>
                            <span class="text-lg font-extrabold tabular-nums">{{ $total->format() }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-primary mt-5 w-full">
                            كمّل للأوردر
                            <x-heroicon-o-arrow-left class="size-4" />
                        </a>

                        <form method="POST" action="{{ $coupon ? route('cart.coupon.remove') : route('cart.coupon') }}" class="mt-5">
                            @csrf
                            @if ($coupon)
                                @method('DELETE')
                                <p class="text-xs font-bold text-ink-soft">كود الخصم المطبّق</p>
                                <div class="mt-2 flex items-center justify-between rounded-xl bg-surface-2 px-3 py-2">
                                    <span class="text-xs font-extrabold">{{ $coupon->code }} — {{ $coupon->label() }}</span>
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">شيله</button>
                                </div>
                            @else
                                <label class="label" for="code">كود خصم</label>
                                <div class="flex gap-2">
                                    <input id="code" name="code" type="text" class="field py-2 text-xs" placeholder="WELCOME10">
                                    <button type="submit" class="btn btn-ghost shrink-0 px-4 py-2 text-xs">طبّق</button>
                                </div>
                            @endif
                        </form>
                    </div>

                    <p class="mt-4 flex items-start gap-2 text-xs leading-6 text-ink-soft">
                        <x-heroicon-o-information-circle class="mt-0.5 size-4 shrink-0" />
                        الشحن مجاني للأوردرات فوق {{ \App\Support\Money::fromMinor((int) config('store.free_shipping_threshold_minor'))->format() }}.
                    </p>
                </aside>
            </div>
        @endif
    </div>
@endsection
