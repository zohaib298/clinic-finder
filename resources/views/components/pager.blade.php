@props(['items'])
@if ($items->hasPages())
    <nav aria-label="Pages" class="mt-6 flex items-center gap-4">
        @if ($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}" rel="prev" class="btn btn-line">Previous</a>@endif
        <span class="tabular-nums text-mute">Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
        @if ($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}" rel="next" class="btn btn-line">Next</a>@endif
    </nav>
@endif
