<footer class="mt-24 border-t border-line bg-surface">
    <div class="shell grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="grid size-9 place-items-center rounded-xl bg-ink text-canvas">
                    <x-heroicon-o-home-modern class="size-5" />
                </span>
                <span class="text-xl font-extrabold">{{ config('store.name') }}</span>
            </div>
            <p class="mt-4 max-w-xs text-sm leading-7 text-ink-soft">
                هدوم بسيطة بمقاسات وألوان حقيقية. كل مقاس له مخزون لوحده، فمش هتطلب حاجة خلصت.
            </p>
        </div>

        <div>
            <h3 class="text-sm font-extrabold">المتجر</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-ink-soft">
                <li><a class="hover:text-ink" href="{{ route('products.index') }}">كل الهدوم</a></li>
                <li><a class="hover:text-ink" href="{{ route('products.index', ['sort' => 'newest']) }}">الجديد</a></li>
                <li><a class="hover:text-ink" href="{{ route('products.index', ['on_sale' => 1]) }}">العروض</a></li>
                <li><a class="hover:text-ink" href="{{ route('orders.track') }}">تتبع أوردر</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-extrabold">المساعدة</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-ink-soft">
                <li><a class="hover:text-ink" href="{{ route('pages.shipping') }}">الشحن والتوصيل</a></li>
                <li><a class="hover:text-ink" href="{{ route('pages.returns') }}">الاستبدال والاسترجاع</a></li>
                <li><a class="hover:text-ink" href="{{ route('pages.sizes') }}">دليل المقاسات</a></li>
                <li>
                    <a class="inline-flex items-center gap-1.5 hover:text-ink" href="{{ \App\Support\WhatsApp::supportLink() }}" target="_blank" rel="noopener">
                        <x-heroicon-o-chat-bubble-left-right class="size-4" />
                        واتساب
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-extrabold">الدفع</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-ink-soft">
                <li class="flex items-center gap-2"><x-heroicon-o-banknotes class="size-4" /> دفع عند الاستلام</li>
                <li class="flex items-center gap-2"><x-heroicon-o-device-phone-mobile class="size-4" /> إنستاباي</li>
                <li class="flex items-center gap-2"><x-heroicon-o-qr-code class="size-4" /> فوري</li>
            </ul>
            <p class="mt-4 text-xs leading-6 text-ink-soft">{{ config('store.support_hours') }}</p>
        </div>
    </div>

    <div class="border-t border-line">
        <div class="shell flex flex-col items-center justify-between gap-3 py-5 text-xs text-ink-soft sm:flex-row">
            <p>© {{ now()->year }} {{ config('store.name') }} — مشروع مفتوح المصدر تحت رخصة MIT.</p>
            <p class="flex items-center gap-3">
                <span>مبني بـ Laravel</span>
                @if (config('store.github'))
                    <a href="{{ config('store.github') }}" class="hover:text-ink" target="_blank" rel="noopener">GitHub</a>
                @endif
            </p>
        </div>
    </div>
</footer>
