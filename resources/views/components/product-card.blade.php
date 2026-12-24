@props(['product'])

@php
    $inStock = $product->inStock();
@endphp

<article class="group relative flex flex-col">
    <a href="{{ route('products.show', $product) }}" class="relative block overflow-hidden rounded-[1.25rem] bg-surface-2">
        <img
            src="{{ $product->primaryImage() }}"
            alt="{{ $product->name }}"
            loading="lazy"
            class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-[1.03] {{ $inStock ? '' : 'opacity-60 grayscale' }}"
        >

        <div class="absolute inset-x-3 top-3 flex items-start justify-between gap-2">
            @if ($product->isOnSale())
                <span class="rounded-full bg-accent px-2.5 py-1 text-[11px] font-extrabold text-on-accent">
                    -{{ $product->discountPercent() }}%
                </span>
            @else
                <span></span>
            @endif

            @unless ($inStock)
                <span class="rounded-full bg-ink/85 px-2.5 py-1 text-[11px] font-extrabold text-canvas backdrop-blur">
                    خلص
                </span>
            @endunless
        </div>
    </a>

    <div class="mt-3.5 flex items-start justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('products.show', $product) }}" class="block truncate text-sm font-extrabold hover:text-accent">
                {{ $product->name }}
            </a>
            <p class="mt-0.5 truncate text-xs text-ink-soft">{{ $product->category?->name }}</p>
        </div>

        <div class="shrink-0 text-end">
            <p class="text-sm font-extrabold tabular-nums">{{ $product->price()->format() }}</p>
            @if ($product->isOnSale())
                <p class="text-[11px] font-semibold text-ink-soft line-through tabular-nums">{{ $product->compareAtPrice()?->format() }}</p>
            @endif
        </div>
    </div>

    <div class="mt-2.5 flex items-center justify-between gap-2">
        <div class="flex items-center gap-1.5">
            @foreach ($product->colors()->take(4) as $color)
                <span
                    class="size-3.5 rounded-full ring-1 ring-line ring-offset-1 ring-offset-canvas"
                    style="background-color: {{ $color->hex }}"
                    title="{{ $color->name }}"
                ></span>
            @endforeach
            @if ($product->colors()->count() > 4)
                <span class="text-[11px] font-semibold text-ink-soft">+{{ $product->colors()->count() - 4 }}</span>
            @endif
        </div>

        <div class="flex items-center gap-1 text-[11px] font-bold text-ink-soft">
            @foreach ($product->availableSizes()->take(6) as $size)
                <span class="rounded border border-line px-1.5 py-0.5">{{ $size->name }}</span>
            @endforeach
        </div>
    </div>
</article>
