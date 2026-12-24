@extends('layouts.app')

@section('title', ($activeCategory->name ?? 'كل الهدوم').' — '.config('store.name'))

@section('content')
    <div class="shell pt-8">
        <nav class="flex items-center gap-2 text-xs font-semibold text-ink-soft">
            <a href="{{ route('home') }}" class="hover:text-ink">الرئيسية</a>
            <x-heroicon-o-chevron-left class="size-3.5" />
            <a href="{{ route('products.index') }}" class="hover:text-ink">المتجر</a>
            @if ($activeCategory)
                <x-heroicon-o-chevron-left class="size-3.5" />
                <span class="text-ink">{{ $activeCategory->name }}</span>
            @endif
        </nav>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold sm:text-4xl">{{ $activeCategory->name ?? 'كل الهدوم' }}</h1>
                <p class="mt-2 text-sm text-ink-soft">
                    {{ $activeCategory->tagline ?? 'قطن مصري، مقاسات من S لـ XXL، ومخزون حقيقي لكل مقاس.' }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-ink-soft">{{ $products->total() }} قطعة</span>
                <form method="GET" class="flex items-center gap-2">
                    @foreach ($filters as $key => $value)
                        @if (is_array($value))
                            @foreach ($value as $item)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                            @endforeach
                        @elseif (filled($value) && $key !== 'sort')
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                    <label class="sr-only" for="sort">الترتيب</label>
                    <select id="sort" name="sort" class="field w-auto py-2 text-xs font-bold" onchange="this.form.submit()">
                        <option value="featured" @selected($filters['sort'] === 'featured')>الأنسب</option>
                        <option value="newest" @selected($filters['sort'] === 'newest')>الأحدث</option>
                        <option value="price_asc" @selected($filters['sort'] === 'price_asc')>الأرخص</option>
                        <option value="price_desc" @selected($filters['sort'] === 'price_desc')>الأغلى</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-[17.5rem_1fr] lg:gap-12">
            {{-- ───────────── Filters ───────────── --}}
            <aside>
                <details class="group rounded-2xl border border-line bg-surface lg:open:bg-transparent" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between p-4 text-sm font-extrabold lg:cursor-default lg:p-0">
                        <span class="flex items-center gap-2">
                            <x-heroicon-o-adjustments-horizontal class="size-4" />
                            فلترة
                        </span>
                        <x-heroicon-o-chevron-down class="size-4 transition group-open:rotate-180 lg:hidden" />
                    </summary>

                    <form method="GET" action="{{ route('products.index') }}" class="space-y-6 border-t border-line p-4 lg:border-0 lg:p-0 lg:pt-5">
                        @if (filled($filters['category']))
                            <input type="hidden" name="category" value="{{ $filters['category'] }}">
                        @endif
                        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

                        <div>
                            <label class="label" for="q">بحث</label>
                            <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="اسم القطعة..." class="field">
                        </div>

                        <div>
                            <p class="label">القسم</p>
                            <ul class="space-y-1.5 text-sm">
                                <li>
                                    <a href="{{ route('products.index', array_filter(['q' => $filters['q'], 'sort' => $filters['sort']])) }}"
                                       class="flex items-center justify-between rounded-lg px-2 py-1.5 {{ filled($filters['category']) ? 'hover:bg-surface-2' : 'bg-surface-2 font-extrabold' }}">
                                        كل الأقسام
                                        <span class="text-xs text-ink-soft">{{ $products->total() }}</span>
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('products.index', array_filter(['category' => $category->slug, 'q' => $filters['q'], 'sort' => $filters['sort']])) }}"
                                           class="flex items-center justify-between rounded-lg px-2 py-1.5 {{ $filters['category'] === $category->slug ? 'bg-surface-2 font-extrabold' : 'text-ink-soft hover:bg-surface-2 hover:text-ink' }}">
                                            {{ $category->name }}
                                            <span class="text-xs">{{ $category->products_count }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div>
                            <p class="label">المقاس</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($sizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="sizes[]" value="{{ $size->code }}" class="peer sr-only" @checked(in_array($size->code, $filters['sizes'], true))>
                                        <span class="inline-grid min-w-11 place-items-center rounded-lg border border-line px-2.5 py-1.5 text-xs font-bold text-ink-soft peer-checked:border-ink peer-checked:bg-ink peer-checked:text-canvas">
                                            {{ $size->name }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <p class="label">اللون</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($colors as $color)
                                    <label class="cursor-pointer" title="{{ $color->name }}">
                                        <input type="checkbox" name="colors[]" value="{{ $color->slug }}" class="peer sr-only" @checked(in_array($color->slug, $filters['colors'], true))>
                                        <span class="block size-7 rounded-full ring-1 ring-line ring-offset-2 ring-offset-canvas peer-checked:ring-2 peer-checked:ring-ink" style="background-color: {{ $color->hex }}"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <p class="label">السعر (ج.م)</p>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_price" value="{{ $filters['min_price'] }}" placeholder="من" min="0" class="field py-2 text-xs">
                                <input type="number" name="max_price" value="{{ $filters['max_price'] }}" placeholder="لـ" min="0" class="field py-2 text-xs">
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-center gap-2 text-sm font-bold">
                            <input type="checkbox" name="on_sale" value="1" class="size-4 rounded border-line text-accent" @checked($filters['on_sale'])>
                            العروض بس
                        </label>

                        <div class="flex gap-2 pt-1">
                            <button type="submit" class="btn btn-primary flex-1 py-2.5 text-xs">طبّق</button>
                            <a href="{{ route('products.index') }}" class="btn btn-ghost py-2.5 text-xs">امسح</a>
                        </div>
                    </form>
                </details>
            </aside>

            {{-- ───────────── Grid ───────────── --}}
            <div>
                @if ($products->isEmpty())
                    <div class="card flex flex-col items-center justify-center gap-4 px-6 py-20 text-center">
                        <span class="grid size-14 place-items-center rounded-2xl bg-surface-2 text-ink-soft">
                            <x-heroicon-o-magnifying-glass class="size-6" />
                        </span>
                        <div>
                            <p class="text-lg font-extrabold">مفيش نتايج بالفلاتر دي</p>
                            <p class="mt-1 text-sm text-ink-soft">جرّب تشيل فلتر أو تدوّر باسم تاني.</p>
                        </div>
                        <a href="{{ route('products.index') }}" class="btn btn-primary text-xs">شوف كل الهدوم</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $products->links('partials.pagination') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
