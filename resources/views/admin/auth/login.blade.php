<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>دخول المسؤولين — {{ config('store.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-canvas px-4 text-ink">
    <div class="w-full max-w-sm">
        <div class="mb-6 flex items-center justify-center gap-2.5">
            <span class="grid size-10 place-items-center rounded-xl bg-ink text-canvas">
                <x-heroicon-o-home-modern class="size-5" />
            </span>
            <span class="text-xl font-extrabold">{{ config('store.name') }}</span>
        </div>

        <div class="card p-6">
            <h1 class="text-lg font-extrabold">لوحة التحكم</h1>
            <p class="mt-1 text-xs text-ink-soft">دخول المسؤولين بس.</p>

            <div class="mt-5">
                @include('partials.flash')
            </div>

            <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label" for="email">الإيميل</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="field" required autofocus dir="ltr">
                </div>
                <div>
                    <label class="label" for="password">كلمة السر</label>
                    <input id="password" name="password" type="password" class="field" required dir="ltr">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-ink-soft">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-line">
                    فاكرني
                </label>
                <button type="submit" class="btn btn-primary w-full">دخول</button>
            </form>
        </div>

        <p class="mt-4 text-center text-[11px] text-ink-soft">
            الحساب التجريبي: <span dir="ltr">admin@dolab.test / password</span>
        </p>
    </div>
</body>
</html>
