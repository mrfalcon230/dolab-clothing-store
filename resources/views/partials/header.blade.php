@php
    $cartCount = app(\App\Services\Cart::class)->count();
    $navCategories = \App\Models\Category::query()->active()->ordered()->get();
@endphp

<header
    x-data="{ open: false }"
    class="sticky top-0 z-40 border-b border-line bg-canvas/90 backdrop-blur-md"
>
    <div class="shell flex h-16 items-center gap-3 lg:h-20 lg:gap-8">
        <button
            type="button"
            class="-ms-2 rounded-full p-2 text-ink hover:bg-surface-2 lg:hidden"
            @click="open = true"
            aria-label="القائمة"
        >
            <x-heroicon-o-bars-3 class="size-6" />
        </button>

        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="grid size-9 place-items-center rounded-xl bg-ink text-canvas">
                <x-heroicon-o-home-modern class="size-5" />
            </span>
            <span class="flex flex-col leading-none">
                <span class="text-xl font-extrabold tracking-tight lg:text-[1.4rem]">{{ config('store.name') }}</span>
                <span class="mt-0.5 hidden text-[10px] font-semibold tracking-[0.22em] text-ink-soft lg:block">EGYPT</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 text-sm font-bold lg:flex">
            <a href="{{ route('products.index') }}" class="rounded-full px-3 py-2 hover:bg-surface-2">كل الهدوم</a>
            @foreach ($navCategories as $category)
                <a
                    href="{{ route('products.index', ['category' => $category->slug]) }}"
                    class="rounded-full px-3 py-2 hover:bg-surface-2"
                >{{ $category->name }}</a>
            @endforeach
        </nav>

        <div class="ms-auto flex items-center gap-1">
            <a href="{{ route('products.index') }}" class="rounded-full p-2.5 hover:bg-surface-2" aria-label="بحث">
                <x-heroicon-o-magnifying-glass class="size-5" />
            </a>

            <button
                type="button"
                x-data="themeToggle"
                @click="toggle()"
                class="rounded-full p-2.5 hover:bg-surface-2"
                :aria-label="dark ? 'الوضع النهاري' : 'الوضع الليلي'"
            >
                <x-heroicon-o-sun class="size-5" x-show="dark" x-cloak />
                <x-heroicon-o-moon class="size-5" x-show="!dark" />
            </button>

            <a href="{{ route('orders.track') }}" class="hidden rounded-full p-2.5 hover:bg-surface-2 sm:block" aria-label="تتبع أوردر">
                <x-heroicon-o-map-pin class="size-5" />
            </a>

            <a
                href="{{ route('cart.index') }}"
                class="relative flex items-center gap-2 rounded-full bg-ink px-4 py-2.5 text-canvas transition hover:bg-accent hover:text-on-accent"
                aria-label="السلة"
            >
                <x-heroicon-o-shopping-bag class="size-5" />
                <span class="text-xs font-bold tabular-nums">{{ $cartCount }}</span>
            </a>
        </div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" @click="open = false"></div>
        <div
            class="absolute inset-y-0 end-0 flex w-[86%] max-w-sm flex-col bg-canvas p-6 shadow-2xl"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-x-full rtl:-translate-x-full"
            x-transition:enter-end="translate-x-0"
        >
            <div class="flex items-center justify-between">
                <span class="text-lg font-extrabold">{{ config('store.name') }}</span>
                <button type="button" class="rounded-full p-2 hover:bg-surface-2" @click="open = false" aria-label="إغلاق">
                    <x-heroicon-o-x-mark class="size-6" />
                </button>
            </div>

            <nav class="mt-8 flex flex-col gap-1 text-base font-bold">
                <a href="{{ route('products.index') }}" class="rounded-xl px-3 py-3 hover:bg-surface-2">كل الهدوم</a>
                @foreach ($navCategories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="rounded-xl px-3 py-3 hover:bg-surface-2">{{ $category->name }}</a>
                @endforeach
                <a href="{{ route('orders.track') }}" class="rounded-xl px-3 py-3 hover:bg-surface-2">تتبع أوردر</a>
            </nav>

            <div class="mt-auto rounded-2xl bg-surface-2 p-4 text-sm">
                <p class="font-bold">محتاج مساعدة؟</p>
                <a href="{{ \App\Support\WhatsApp::supportLink() }}" class="mt-1 inline-flex items-center gap-2 font-semibold text-accent" target="_blank" rel="noopener">
                    <x-heroicon-o-chat-bubble-left-right class="size-4" />
                    كلّمنا على واتساب
                </a>
            </div>
        </div>
    </div>
</header>
