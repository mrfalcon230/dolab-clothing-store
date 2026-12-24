@extends('layouts.app')

@section('title', $product->name.' — '.config('store.name'))
@section('description', $product->tagline ?? $product->name)

@section('content')
    @php
        $variants = $product->variants->map(fn ($variant) => [
            'id' => $variant->id,
            'sizeId' => $variant->size_id,
            'colorId' => $variant->color_id,
            'stock' => $variant->stock,
            'label' => $variant->label(),
        ])->values();

        $sizes = $product->variants->pluck('size')->filter()->unique('id')->sortBy('sort_order')->values();
        $colors = $product->variants->pluck('color')->filter()->unique('id')->sortBy('sort_order')->values();
        $firstAvailable = $variants->first(fn ($variant) => $variant['stock'] > 0) ?? $variants->first();
        $defaultColor = $firstAvailable['colorId'] ?? null;
        $defaultSize = $firstAvailable['sizeId'] ?? null;
    @endphp

    <div class="shell pt-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-ink-soft">
            <a href="{{ route('home') }}" class="hover:text-ink">الرئيسية</a>
            <x-heroicon-o-chevron-left class="size-3.5" />
            <a href="{{ route('products.index') }}" class="hover:text-ink">المتجر</a>
            <x-heroicon-o-chevron-left class="size-3.5" />
            <a href="{{ route('products.index', ['category' => $product->category?->slug]) }}" class="hover:text-ink">{{ $product->category?->name }}</a>
            <x-heroicon-o-chevron-left class="size-3.5" />
            <span class="text-ink">{{ $product->name }}</span>
        </nav>

        <div
            class="mt-6 grid gap-10 lg:grid-cols-2 lg:gap-16"
            x-data="variantPicker({
                variants: {{ Js::from($variants) }},
                colorId: {{ $defaultColor ?? 'null' }},
                sizeId: {{ $defaultSize ?? 'null' }},
                endpoint: '{{ route('cart.store') }}',
                csrf: '{{ csrf_token() }}',
                productName: {{ Js::from($product->name) }},
                colorNames: {{ Js::from($colors->pluck('name', 'id')) }},
                sizeNames: {{ Js::from($sizes->pluck('name', 'id')) }},
                price: {{ Js::from($product->price()->format()) }},
                whatsappNumber: {{ Js::from(preg_replace('/\D+/', '', (string) config('store.whatsapp'))) }},
            })"
        >
            {{-- ───────────── Gallery ───────────── --}}
            <div x-data="gallery({{ Js::from($product->gallery()) }})" class="lg:sticky lg:top-28 lg:self-start">
                <div class="relative overflow-hidden rounded-[1.8rem] bg-surface-2">
                    <template x-for="(image, index) in images" :key="index">
                        <img
                            :src="image"
                            x-show="active === index"
                            x-transition.opacity.duration.300ms
                            alt="{{ $product->name }}"
                            class="aspect-[4/5] w-full object-cover"
                        >
                    </template>

                    @if ($product->isOnSale())
                        <span class="absolute start-4 top-4 rounded-full bg-accent px-3 py-1.5 text-xs font-extrabold text-on-accent">
                            خصم {{ $product->discountPercent() }}%
                        </span>
                    @endif
                </div>

                @if (count($product->gallery()) > 1)
                    <div class="mt-3 flex gap-3">
                        <template x-for="(image, index) in images" :key="'thumb-'+index">
                            <button
                                type="button"
                                @click="show(index)"
                                class="overflow-hidden rounded-xl border-2 transition"
                                :class="active === index ? 'border-ink' : 'border-transparent opacity-70 hover:opacity-100'"
                            >
                                <img :src="image" alt="" class="size-20 object-cover">
                            </button>
                        </template>
                    </div>
                @endif
            </div>

            {{-- ───────────── Details ───────────── --}}
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-ink-soft">
                    <span>{{ $product->category?->name }}</span>
                    <span>•</span>
                    <span>{{ $product->tagline }}</span>
                </div>

                <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">{{ $product->name }}</h1>

                <div class="mt-4 flex flex-wrap items-baseline gap-3">
                    <span class="text-2xl font-extrabold tabular-nums">{{ $product->price()->format() }}</span>
                    @if ($product->isOnSale())
                        <span class="text-base font-semibold text-ink-soft line-through tabular-nums">{{ $product->compareAtPrice()?->format() }}</span>
                        <span class="chip bg-accent-soft text-accent">توفير {{ $product->compareAtPrice()->minus($product->price())->format() }}</span>
                    @endif
                </div>

                <p class="mt-4 text-sm leading-8 text-ink-soft">{{ $product->description }}</p>

                {{-- Colors --}}
                <div class="mt-8">
                    <div class="flex items-center justify-between">
                        <p class="label mb-0">اللون</p>
                        <p class="text-xs font-bold text-ink" x-text="selectedColorName"></p>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-3">
                        @foreach ($colors as $color)
                            <button
                                type="button"
                                @click="selectColor({{ $color->id }})"
                                class="relative grid size-10 place-items-center rounded-full ring-1 ring-line ring-offset-2 ring-offset-canvas transition"
                                :class="colorId === {{ $color->id }} ? 'ring-2 ring-ink' : 'hover:ring-ink/40'"
                                style="background-color: {{ $color->hex }}"
                                title="{{ $color->name }}"
                                aria-label="{{ $color->name }}"
                            ></button>
                        @endforeach
                    </div>
                </div>

                {{-- Sizes --}}
                <div class="mt-7">
                    <div class="flex items-center justify-between">
                        <p class="label mb-0">المقاس</p>
                        <a href="{{ route('pages.sizes') }}" class="text-xs font-bold text-accent hover:underline">دليل المقاسات</a>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($sizes as $size)
                            <button
                                type="button"
                                @click="selectSize({{ $size->id }})"
                                :disabled="stockForSize({{ $size->id }}) === 0"
                                class="min-w-14 rounded-xl border px-4 py-2.5 text-sm font-bold transition disabled:cursor-not-allowed disabled:border-dashed disabled:text-ink-soft/40"
                                :class="sizeId === {{ $size->id }}
                                    ? 'border-ink bg-ink text-canvas'
                                    : 'border-line text-ink hover:border-ink'"
                            >
                                {{ $size->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Stock + quantity + add --}}
                <div class="mt-6 rounded-2xl border border-line bg-surface p-4">
                    <div class="flex items-center justify-between gap-3 text-xs font-bold">
                        <span class="flex items-center gap-2" :class="stock > 0 ? 'text-success' : 'text-rose-600'">
                            <x-heroicon-o-check-circle class="size-4" x-show="stock > 0" />
                            <x-heroicon-o-x-circle class="size-4" x-show="stock === 0" x-cloak />
                            <span x-text="stockLabel"></span>
                        </span>
                        <span class="text-ink-soft" x-text="selectedSizeName"></span>
                    </div>

                    <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                        <div class="flex items-center justify-between rounded-full border border-line px-2 py-1.5 sm:w-32">
                            <button type="button" @click="decrement()" class="grid size-8 place-items-center rounded-full hover:bg-surface-2" aria-label="أقل">
                                <x-heroicon-o-minus class="size-4" />
                            </button>
                            <span class="text-sm font-extrabold tabular-nums" x-text="quantity"></span>
                            <button type="button" @click="increment()" class="grid size-8 place-items-center rounded-full hover:bg-surface-2" aria-label="أكثر">
                                <x-heroicon-o-plus class="size-4" />
                            </button>
                        </div>

                        <button
                            type="button"
                            @click="add()"
                            :disabled="!canAdd || busy"
                            class="btn btn-primary flex-1"
                        >
                            <x-heroicon-o-shopping-bag class="size-4" />
                            <span x-text="busy ? 'بنجهّز...' : 'ضيف للسلة'"></span>
                        </button>
                    </div>

                    <p
                        class="mt-3 text-xs font-bold"
                        :class="messageOk ? 'text-success' : 'text-rose-600'"
                        x-show="message"
                        x-text="message"
                        x-cloak
                    ></p>

                    <a
                        :href="whatsappHref"
                        target="_blank"
                        rel="noopener"
                        class="mt-3 flex items-center justify-center gap-2 rounded-full border border-line py-2.5 text-xs font-extrabold text-ink transition hover:border-ink hover:bg-surface-2"
                    >
                        <x-heroicon-o-chat-bubble-left-right class="size-4" />
                        اطلب القطعة دي على واتساب
                    </a>
                </div>

                {{-- Trust --}}
                <ul class="mt-6 grid gap-2 text-xs text-ink-soft sm:grid-cols-2">
                    <li class="flex items-center gap-2"><x-heroicon-o-truck class="size-4" /> شحن لكل المحافظات</li>
                    <li class="flex items-center gap-2"><x-heroicon-o-banknotes class="size-4" /> دفع عند الاستلام</li>
                    <li class="flex items-center gap-2"><x-heroicon-o-arrow-path-rounded-square class="size-4" /> استبدال خلال ١٤ يوم</li>
                    <li class="flex items-center gap-2"><x-heroicon-o-shield-check class="size-4" /> دفع آمن أو كاش</li>
                </ul>

                {{-- Accordions --}}
                <div class="mt-8 divide-y divide-line border-y border-line">
                    @foreach (array_filter([
                        ['title' => 'الخامة والعناية', 'body' => trim(($product->fabric ?? '').' — '.($product->care ?? ''), ' —')],
                        ['title' => 'المقاسات والقصّة', 'body' => 'القصّة مريحة ومش ضيقة. لو بين مقاسين، اختار الأكبر. كل المقاسات متاحة من S لـ XXL حسب المخزون.'],
                        ['title' => 'الشحن والاستبدال', 'body' => 'الشحن من ٢ لـ ٤ أيام عمل حسب المحافظة. الاستبدال متاح خلال ١٤ يوم بشرط إن القطعة متلبستش والتابع بتاعها موجود.'],
                    ]) as $section)
                        <details class="group py-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-extrabold">
                                {{ $section['title'] }}
                                <x-heroicon-o-chevron-down class="size-4 transition group-open:rotate-180" />
                            </summary>
                            <p class="mt-3 text-xs leading-7 text-ink-soft">{{ $section['body'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ───────────── Related ───────────── --}}
        @if ($related->isNotEmpty())
            <section class="mt-24">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="text-2xl font-extrabold">ممكن يعجبك كمان</h2>
                    <a href="{{ route('products.index', ['category' => $product->category?->slug]) }}" class="flex items-center gap-1.5 text-sm font-bold text-accent hover:underline">
                        {{ $product->category?->name }}
                        <x-heroicon-o-arrow-left class="size-4" />
                    </a>
                </div>
                <div class="mt-7 grid grid-cols-2 gap-x-5 gap-y-9 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
