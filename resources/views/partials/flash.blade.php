@if (session('status'))
    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-900">
        <x-heroicon-o-check-circle class="mt-0.5 size-5 shrink-0" />
        <p>{{ session('status') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-900">
        <ul class="space-y-1">
            @foreach ($errors->all() as $error)
                <li class="flex items-start gap-2">
                    <x-heroicon-o-exclamation-circle class="mt-0.5 size-4 shrink-0" />
                    <span>{{ $error }}</span>
                </li>
            @endforeach
        </ul>
    </div>
@endif
