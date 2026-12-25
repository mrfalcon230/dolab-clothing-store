@php
    // One icon family only: Heroicons outline, all at 20px and stroke 1.5.
    $navGroups = [
        [
            'title' => 'نظرة عامة',
            'items' => [
                ['route' => 'admin.dashboard', 'label' => 'لوحة التحكم', 'icon' => 'squares-2x2', 'active' => request()->routeIs('admin.dashboard')],
            ],
        ],
        [
            'title' => 'المتجر',
            'items' => [
                ['route' => 'admin.products.index', 'label' => 'المنتجات', 'icon' => 'tag', 'active' => request()->routeIs('admin.products.*'), 'current' => request()->routeIs('admin.products.*')],
                ['route' => 'admin.orders.index', 'label' => 'الأوردرات', 'icon' => 'receipt-percent', 'active' => request()->routeIs('admin.orders.*')],
                ['route' => 'admin.coupons.index', 'label' => 'الكوبونات', 'icon' => 'ticket', 'active' => request()->routeIs('admin.coupons.*')],
                ['route' => 'admin.taxonomy.index', 'label' => 'الأقسام والمقاسات', 'icon' => 'swatch', 'active' => request()->routeIs('admin.taxonomy.*')],
            ],
        ],
    ];
@endphp

<nav class="flex flex-col gap-6">
    @foreach ($navGroups as $group)
        <div>
            <p class="px-3 pb-2 text-[12px] font-semibold text-ink-soft/70">{{ $group['title'] }}</p>
            <ul class="space-y-0.5">
                @foreach ($group['items'] as $item)
                    @php $isActive = $item['active'] ?? false; @endphp
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'relative flex items-center gap-3 rounded-lg px-3 py-2 text-[13.5px] transition-colors',
                                'bg-accent-soft font-bold text-accent' => $isActive,
                                'font-semibold text-ink-soft hover:bg-surface-2 hover:text-ink' => ! $isActive,
                            ])
                            @if ($isActive) aria-current="page" @endif
                        >
                            @if ($isActive)
                                <span class="absolute inset-y-1.5 start-0 w-[3px] rounded-full bg-accent"></span>
                            @endif
                            <x-dynamic-component :component="'heroicon-o-'.$item['icon']" class="size-5 shrink-0" stroke-width="1.5" />
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>
