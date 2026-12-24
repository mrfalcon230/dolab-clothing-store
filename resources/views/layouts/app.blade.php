<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('store.name').' — '.config('store.tagline'))</title>
    <meta name="description" content="@yield('description', 'دولاب: هدوم بسيطة بمقاسات وألوان حقيقية، مخزون لكل مقاس لوحده، دفع عند الاستلام أو إنستاباي أو فوري، وشحن لكل محافظات مصر.')">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <script>
        try {
            // ?theme=dark / ?theme=light forces a theme for previews and screenshots.
            const forced = new URLSearchParams(location.search).get('theme');
            const stored = localStorage.getItem('dolab-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const dark = forced ? forced === 'dark' : (stored ? stored === 'dark' : prefersDark);
            if (dark) {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:m-3 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-canvas">تخطَّ للمحتوى</a>

    @include('partials.announcement')
    @include('partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
