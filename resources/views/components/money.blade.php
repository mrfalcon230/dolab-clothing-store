@props(['amount' => null, 'class' => ''])
@if ($amount instanceof \App\Support\Money)
    {{--
        Bidi-safe money: the number always sits first (left) and the pound sign
        follows it, so it reads "567,000 ج.م" instead of the mirrored "م.ج 567,000".
    --}}
    <span dir="ltr" {{ $attributes->merge(['class' => 'inline-flex items-baseline gap-1 whitespace-nowrap '.$class]) }}><bdi>{{ $amount->formatNumber() }}</bdi><bdi dir="rtl" class="text-[0.85em] font-semibold text-ink-soft">ج.م</bdi></span>
@endif
