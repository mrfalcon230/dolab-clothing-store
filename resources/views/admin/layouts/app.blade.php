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
        {{-- Sidebar: a single column, no cards, no shadows on items --}}
        <aside class="hidden w-[252px] shrink-0 flex-col border-e border-line bg-surface lg:flex">
            <div class="flex h-14 items-center gap-2.5 px-4">
                <span class="grid size-8 place-items-center rounded-lg bg-ink text-canvas">
                    <x-heroicon-o-shopping-bag class="size-4.5" stroke-width="1.5" />
                </span>
                <div class="min-w-0">
                    <p class="truncate text-[15px] font-extrabold leading-none">{{ config('store.name') }}</p>
                    <p class="mt-1 text-[10px] font-semibold tracking-[0.12em] text-ink-soft">لوحة التحكم</p>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-2 py-4">
                @include('admin.partials.nav')
            </div>

            <div class="border-t border-line px-2 py-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-[13.5px] font-semibold text-ink-soft transition-colors hover:bg-surface-2 hover:text-ink">
                    <x-heroicon-o-arrow-top-right-on-square class="size-5 shrink-0" stroke-width="1.5" />
                    <span>عرض المتجر</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-[13.5px] font-semibold text-ink-soft transition-colors hover:bg-surface-2 hover:text-ink">
                        <x-heroicon-o-arrow-right-start-on-rectangle class="size-5 shrink-0" stroke-width="1.5" />
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-line bg-canvas/90 px-4 backdrop-blur lg:px-8">
                <button type="button" class="-ms-1 rounded-lg p-2 text-ink-soft hover:bg-surface-2 hover:text-ink lg:hidden" @click="open = true" aria-label="القائمة">
                    <x-heroicon-o-bars-3 class="size-5" stroke-width="1.5" />
                </button>

                <h1 class="truncate text-[15px] font-bold">@yield('heading', 'لوحة التحكم')</h1>

                <div class="ms-auto flex items-center gap-2 text-xs font-semibold text-ink-soft">
                    <span class="hidden sm:inline">{{ auth()->user()?->name }}</span>
                    <span class="grid size-7 place-items-center rounded-full bg-surface-2 text-[11px] font-bold text-ink">{{ mb_substr(auth()->user()?->name ?? 'م', 0, 1) }}</span>
                </div>
            </header>

            <main class="min-w-0 flex-1 p-4 lg:p-8">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" @click="open = false"></div>
        <div class="absolute inset-y-0 start-0 flex w-[280px] max-w-[85%] flex-col bg-surface shadow-xl">
            <div class="flex h-14 items-center justify-between px-4">
                <span class="flex items-center gap-2.5">
                    <span class="grid size-8 place-items-center rounded-lg bg-ink text-canvas">
                        <x-heroicon-o-shopping-bag class="size-4.5" stroke-width="1.5" />
                    </span>
                    <span class="text-[15px] font-extrabold">{{ config('store.name') }}</span>
                </span>
                <button type="button" class="-me-1 rounded-lg p-2 text-ink-soft hover:bg-surface-2 hover:text-ink" @click="open = false" aria-label="إغلاق">
                    <x-heroicon-o-x-mark class="size-5" stroke-width="1.5" />
                </button>
            </div>
            <div class="flex-1 overflow-y-auto px-2 py-4">
                @include('admin.partials.nav')
            </div>
            <div class="border-t border-line px-2 py-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-[13.5px] font-semibold text-ink-soft hover:bg-surface-2 hover:text-ink">
                    <x-heroicon-o-arrow-top-right-on-square class="size-5 shrink-0" stroke-width="1.5" />
                    <span>عرض المتجر</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-[13.5px] font-semibold text-ink-soft hover:bg-surface-2 hover:text-ink">
                        <x-heroicon-o-arrow-right-start-on-rectangle class="size-5 shrink-0" stroke-width="1.5" />
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
