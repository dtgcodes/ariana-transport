@if ($paginator->hasPages())
<div class="pagination" style="display:flex;gap:4px;">
    @if ($paginator->onFirstPage())
        <span class="page-link" style="opacity:0.4;cursor:not-allowed;">&laquo;</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="page-link">&laquo;</a>
    @endif
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="page-link">&raquo;</a>
    @else
        <span class="page-link" style="opacity:0.4;cursor:not-allowed;">&raquo;</span>
    @endif
</div>
@endif
