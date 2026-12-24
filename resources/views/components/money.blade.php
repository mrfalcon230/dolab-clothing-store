@props(['amount' => null, 'class' => ''])
@if ($amount instanceof \App\Support\Money)
    <span {{ $attributes->merge(['class' => $class]) }}>{{ $amount->format() }}</span>
@endif
