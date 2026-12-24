@if ($paginator->total() > 0)
    <nav class="sams-google-pagination pagination" role="navigation" aria-label="Pagination">
        <div class="sams-page-range">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </div>
        <div class="sams-page-nav">
            @if ($paginator->onFirstPage())
                <span class="sams-page-btn is-disabled" aria-disabled="true" aria-label="Previous page">‹</span>
            @else
                <a class="sams-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page">‹</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="sams-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page">›</a>
            @else
                <span class="sams-page-btn is-disabled" aria-disabled="true" aria-label="Next page">›</span>
            @endif
        </div>
    </nav>
@endif
