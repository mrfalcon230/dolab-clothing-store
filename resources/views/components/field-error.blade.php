@props(['name'])
@error($name)
    <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
@enderror
