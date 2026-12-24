<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'لوحة التحكم') — {{ config('store.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <script>
        try {
            const forced = new URLSearchParams(location.search).get('theme');
            const stored = localStorage.getItem('dolab-theme');
            if (forced ? forced === 'dark' : stored === 'dark') document.documentElement.classList.add('dark');
        } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased" x-data="{ open: false }">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="hidden w-64 shrink-0 border-e border-line bg-surface lg:block">
            <div class="flex h-16 items-center gap-2.5 border-b border-line px-5">
                <span class="grid size-9 place-items-center rounded-xl bg-ink text-canvas">
                    <x-heroicon-o-home-modern class="size-5" />
                </span>
                <div>
                    <p class="text-sm font-extrabold leading-none">{{ config('store.name') }}</p>
                    <p class="mt-1 text-[10px] font-bold tracking-widest text-ink-soft">ADMIN</p>
                </div>
            </div>

            <nav class="p-3 text-sm">
                @php
                    $items = [
                        ['route' => 'admin.dashboard', 'label' => 'لوحة التحكم', 'icon' => 'squares-2x2', 'active' => request()->routeIs('admin.dashboard')],
                        ['route' => 'admin.products.index', 'label' => 'المنتجات', 'icon' => 'tag', 'active' => request()->routeIs('admin.products.*')],
                        ['route' => 'admin.orders.index', 'label' => 'الأوردرات', 'icon' => 'clipboard-document-list', 'active' => request()->routeIs('admin.orders.*')],
                        ['route' => 'admin.coupons.index', 'label' => 'الكوبونات', 'icon' => 'ticket', 'active' => request()->routeIs('admin.coupons.*')],
                        ['route' => 'admin.taxonomy.index', 'label' => 'الأقسام والمقاسات', 'icon' => 'swatch', 'active' => request()->routeIs('admin.taxonomy.*')],
                    ];
                @endphp

                @foreach ($items as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="mb-1 flex items-center gap-2.5 rounded-xl px-3 py-2.5 font-bold transition {{ $item['active'] ? 'bg-ink text-canvas' : 'text-ink-soft hover:bg-surface-2 hover:text-ink' }}"
                    >
                        <x-dynamic-component :component="'heroicon-o-'.$item['icon']" class="size-4.5" />
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="mt-4 border-t border-line pt-4">
                    <a href="{{ route('home') }}" class="mb-1 flex items-center gap-2.5 rounded-xl px-3 py-2.5 font-bold text-ink-soft hover:bg-surface-2 hover:text-ink">
                        <x-heroicon-o-arrow-top-right-on-square class="size-4.5" />
                        عرض المتجر
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 font-bold text-rose-600 hover:bg-rose-50">
                            <x-heroicon-o-arrow-right-on-rectangle class="size-4.5" />
                            تسجيل الخروج
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-canvas/90 px-4 backdrop-blur lg:px-8">
                <button type="button" class="rounded-full p-2 hover:bg-surface-2 lg:hidden" @click="open = true" aria-label="القائمة">
                    <x-heroicon-o-bars-3 class="size-5" />
                </button>

                <h1 class="text-base font-extrabold">@yield('heading', 'لوحة التحكم')</h1>

                <div class="ms-auto flex items-center gap-3 text-xs font-bold text-ink-soft">
                    <span>{{ auth()->user()?->name }}</span>
                    <span class="grid size-8 place-items-center rounded-full bg-surface-2">{{ mb_substr(auth()->user()?->name ?? 'م', 0, 1) }}</span>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden p-4 lg:p-8">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" @click="open = false"></div>
        <div class="absolute inset-y-0 start-0 w-[80%] max-w-xs bg-surface p-5 shadow-2xl">
            <div class="flex items-center justify-between">
                <span class="text-sm font-extrabold">{{ config('store.name') }} — ADMIN</span>
                <button type="button" @click="open = false" aria-label="إغلاق"><x-heroicon-o-x-mark class="size-5" /></button>
            </div>
            <nav class="mt-6 space-y-1 text-sm font-bold">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2.5 hover:bg-surface-2">لوحة التحكم</a>
                <a href="{{ route('admin.products.index') }}" class="block rounded-xl px-3 py-2.5 hover:bg-surface-2">المنتجات</a>
                <a href="{{ route('admin.orders.index') }}" class="block rounded-xl px-3 py-2.5 hover:bg-surface-2">الأوردرات</a>
                <a href="{{ route('admin.coupons.index') }}" class="block rounded-xl px-3 py-2.5 hover:bg-surface-2">الكوبونات</a>
                <a href="{{ route('admin.taxonomy.index') }}" class="block rounded-xl px-3 py-2.5 hover:bg-surface-2">الأقسام والمقاسات</a>
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2.5 text-ink-soft hover:bg-surface-2">عرض المتجر</a>
            </nav>
        </div>
    </div>
</body>
</html>
