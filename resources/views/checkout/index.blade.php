@extends('layouts.app')

@section('title', 'إتمام الأوردر — '.config('store.name'))

@section('content')
    <div class="shell pt-8">
        <nav class="flex items-center gap-2 text-xs font-semibold text-ink-soft">
            <a href="{{ route('home') }}" class="hover:text-ink">الرئيسية</a>
            <x-heroicon-o-chevron-left class="size-3.5" />
            <a href="{{ route('cart.index') }}" class="hover:text-ink">السلة</a>
            <x-heroicon-o-chevron-left class="size-3.5" />
            <span class="text-ink">إتمام الأوردر</span>
        </nav>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-3">
            <h1 class="text-3xl font-extrabold sm:text-4xl">إتمام الأوردر</h1>
            <a href="{{ route('cart.index') }}" class="text-sm font-bold text-accent hover:underline">رجوع للسلة</a>
        </div>

        @include('partials.flash')

        <form
            method="POST"
            action="{{ route('checkout.store') }}"
            class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem] lg:gap-12"
            x-data="checkout({
                governorateId: {{ Js::from((string) old('governorate_id', $defaultGovernorate?->id)) }},
                method: {{ Js::from(old('payment_method', $defaultMethod->value)) }},
                quoteUrl: '{{ route('checkout.quote') }}',
                totals: {{ Js::from([
                    'subtotal' => $totals->subtotal->format(),
                    'discount' => $totals->discount->format(),
                    'shipping' => $totals->shipping->format(),
                    'cod_fee' => $totals->codFee->format(),
                    'total' => $totals->total->format(),
                ]) }},
            })"
        >
            @csrf

            <div class="space-y-6">
                {{-- Contact --}}
                <section class="card p-6">
                    <h2 class="flex items-center gap-2 text-sm font-extrabold">
                        <x-heroicon-o-user class="size-4" />
                        بيانات المستلم
                    </h2>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="customer_name">الاسم بالكامل</label>
                            <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" class="field" required autocomplete="name">
                            <x-field-error name="customer_name" />
                        </div>

                        <div>
                            <label class="label" for="customer_phone">رقم الموبايل</label>
                            <input id="customer_phone" name="customer_phone" type="tel" inputmode="numeric" value="{{ old('customer_phone') }}" class="field" placeholder="01xxxxxxxxx" required autocomplete="tel" dir="ltr">
                            <x-field-error name="customer_phone" />
                        </div>
                    </div>
                </section>

                {{-- Address --}}
                <section class="card p-6">
                    <h2 class="flex items-center gap-2 text-sm font-extrabold">
                        <x-heroicon-o-map-pin class="size-4" />
                        عنوان التوصيل
                    </h2>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="governorate_id">المحافظة</label>
                            <select
                                id="governorate_id"
                                name="governorate_id"
                                class="field"
                                required
                                x-model="governorateId"
                                @change="refresh()"
                            >
                                <option value="">اختار المحافظة</option>
                                @foreach ($governorates as $governorate)
                                    <option value="{{ $governorate->id }}">
                                        {{ $governorate->name }} — {{ $governorate->shipping()->format() }} ({{ $governorate->delivery_days }} أيام)
                                    </option>
                                @endforeach
                            </select>
                            <x-field-error name="governorate_id" />
                        </div>

                        <div>
                            <label class="label" for="city">المنطقة / الحي</label>
                            <input id="city" name="city" type="text" value="{{ old('city') }}" class="field" placeholder="مثال: المعادي">
                            <x-field-error name="city" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="label" for="address">العنوان بالتفصيل</label>
                            <textarea id="address" name="address" rows="3" class="field" placeholder="الشارع، رقم العمارة، الدور، علامة مميزة" required>{{ old('address') }}</textarea>
                            <x-field-error name="address" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="label" for="notes">ملاحظات للمندوب (اختياري)</label>
                            <textarea id="notes" name="notes" rows="2" class="field" placeholder="مثال: كلّموني قبل الوصول">{{ old('notes') }}</textarea>
                            <x-field-error name="notes" />
                        </div>
                    </div>
                </section>

                {{-- Payment --}}
                <section class="card p-6">
                    <h2 class="flex items-center gap-2 text-sm font-extrabold">
                        <x-heroicon-o-credit-card class="size-4" />
                        طريقة الدفع
                    </h2>

                    <div class="mt-5 space-y-3">
                        @foreach ($gateways as $gateway)
                            <label
                                class="flex cursor-pointer items-start gap-3 rounded-2xl border p-4 transition"
                                :class="method === '{{ $gateway->key() }}' ? 'border-ink bg-surface-2' : 'border-line hover:border-ink/40'"
                            >
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $gateway->key() }}"
                                    class="mt-1 size-4"
                                    x-model="method"
                                    @change="refresh()"
                                    @checked(old('payment_method', $defaultMethod->value) === $gateway->key())
                                >
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-canvas text-ink">
                                    <x-dynamic-component :component="'heroicon-o-'.$gateway->icon()" class="size-5" />
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-extrabold">{{ $gateway->label() }}</span>
                                    <span class="mt-0.5 block text-xs leading-6 text-ink-soft">{{ $gateway->description() }}</span>
                                    @if ($gateway->key() === 'cod')
                                        <span class="mt-1 block text-[11px] font-bold text-accent" x-show="codSelected">
                                            رسوم تحصيل تُضاف حسب المحافظة.
                                        </span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <x-field-error name="payment_method" />

                    @if (config('payments.sandbox'))
                        <p class="mt-4 flex items-start gap-2 rounded-xl bg-amber-50 p-3 text-[11px] font-semibold leading-6 text-amber-900">
                            <x-heroicon-o-beaker class="mt-0.5 size-4 shrink-0" />
                            المشروع ده في وضع تجريبي (sandbox): مفيش أي مبالغ بتتحصّل فعلًا. إنستاباي وفوري بيعملوا أكواد وهمية للعرض بس.
                        </p>
                    @endif
                </section>

                {{-- Items --}}
                <section class="card p-6">
                    <h2 class="text-sm font-extrabold">القطع ({{ $lines->sum('quantity') }})</h2>
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($lines as $line)
                            <li class="flex items-center gap-3 py-3">
                                <img src="{{ $line->image() }}" alt="" class="size-14 rounded-lg object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-extrabold">{{ $line->product->name }}</p>
                                    <p class="text-[11px] text-ink-soft">{{ $line->variantLabel() }} × {{ $line->quantity }}</p>
                                </div>
                                <span class="text-xs font-bold tabular-nums">{{ $line->lineTotal()->format() }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>

            {{-- Summary --}}
            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="card p-6">
                    <h2 class="text-sm font-extrabold">ملخص الدفع</h2>

                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-ink-soft">الإجمالي الفرعي</dt>
                            <dd class="font-bold tabular-nums">{{ $totals->subtotal->format() }}</dd>
                        </div>

                        @if ($totals->discount->isPositive())
                            <div class="flex items-center justify-between text-success">
                                <dt>خصم {{ $coupon?->code }}</dt>
                                <dd class="font-bold tabular-nums">− {{ $totals->discount->format() }}</dd>
                            </div>
                        @endif

                        <div class="flex items-center justify-between">
                            <dt class="text-ink-soft">الشحن</dt>
                            <dd class="font-bold tabular-nums" x-text="totals.shipping">{{ $totals->shipping->format() }}</dd>
                        </div>

                        <div class="flex items-center justify-between" x-show="codSelected">
                            <dt class="text-ink-soft">رسوم التحصيل</dt>
                            <dd class="font-bold tabular-nums" x-text="totals.cod_fee">{{ $totals->codFee->format() }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex items-center justify-between border-t border-line pt-4">
                        <span class="text-sm font-extrabold">الإجمالي</span>
                        <span class="text-xl font-extrabold tabular-nums" x-text="totals.total">{{ $totals->total->format() }}</span>
                    </div>

                    <button type="submit" class="btn btn-primary mt-5 w-full">
                        تأكيد الأوردر
                        <x-heroicon-o-arrow-left class="size-4" />
                    </button>

                    <p class="mt-3 text-center text-[11px] leading-6 text-ink-soft">
                        بالضغط على «تأكيد الأوردر» إنت موافق على سياسة الاستبدال والاسترجاع.
                    </p>
                </div>

                <div class="mt-4 flex items-center gap-2 rounded-2xl border border-line p-3 text-[11px] font-semibold text-ink-soft">
                    <x-heroicon-o-shield-check class="size-4 shrink-0" />
                    بياناتك مستخدمة في الأوردر بس.
                </div>
            </aside>
        </form>
    </div>
@endsection
