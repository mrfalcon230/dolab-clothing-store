@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3 border-t border-line pt-6" aria-label="التنقل بين الصفحات">
        <div>
            @if ($paginator->onFirstPage())
                <span class="btn btn-ghost text-xs opacity-40">السابق</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-ghost text-xs">السابق</a>
            @endif
        </div>

        <p class="text-xs font-bold text-ink-soft">
            صفحة {{ $paginator->currentPage() }} من {{ $paginator->lastPage() }}
        </p>

        <div>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-ghost text-xs">التالي</a>
            @else
                <span class="btn btn-ghost text-xs opacity-40">التالي</span>
            @endif
        </div>
    </nav>
@endif
