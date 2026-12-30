@if ($paginator->hasPages())
    <nav class="actions" aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span class="muted">Sebelumnya</span>
        @else
            <a class="action" rel="prev" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>
        @endif
        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="action" rel="next" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
        @else
            <span class="muted">Berikutnya</span>
        @endif
    </nav>
@endif
