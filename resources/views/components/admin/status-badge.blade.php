@props(['status' => null])

@php
    // One accent, everything else neutral: the badge carries the state, not a rainbow.
    $tone = match ($status) {
        \App\Enums\OrderStatus::Pending => 'bg-accent-soft text-accent',
        \App\Enums\OrderStatus::Cancelled => 'bg-surface-2 text-ink-soft line-through decoration-1',
        default => 'bg-surface-2 text-ink',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-bold whitespace-nowrap '.$tone]) }}>
    {{ $status?->label() }}
</span>
