@props(['at' => null, 'time' => true, 'class' => ''])
@if ($at)
    @php
        // Arabic month names and Arabic time markers, with Arabic-Indic digits:
        // "3 December 2025 · 12:04 AM" in Arabic, with Arabic-Indic digits, not "3 Dec - 12:04 AM".
        $moment = $at->copy()->locale('ar');
        $label = $moment->translatedFormat('j F Y');

        if ($time) {
            $label .= ' · '.$moment->translatedFormat('g:i A');
        }

        $label = strtr($label, [
            '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤',
            '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩',
        ]);
    @endphp
    <time datetime="{{ $at->toIso8601String() }}" {{ $attributes->merge(['class' => 'whitespace-nowrap '.$class]) }}>{{ $label }}</time>
@endif
