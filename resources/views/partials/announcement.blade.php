<div class="bg-ink text-canvas dark:bg-surface-2 dark:text-ink dark:border-b dark:border-line">
    <div class="shell flex h-9 items-center justify-center gap-2 text-[11px] font-semibold tracking-wide sm:text-xs">
        <x-heroicon-o-truck class="size-4 shrink-0" />
        <span>شحن مجاني للأوردرات فوق {{ \App\Support\Money::fromMinor((int) config('store.free_shipping_threshold_minor'))->format() }}</span>
        <span class="hidden text-canvas/50 sm:inline dark:text-ink-soft">•</span>
        <span class="hidden sm:inline">الدفع عند الاستلام في كل المحافظات</span>
    </div>
</div>
