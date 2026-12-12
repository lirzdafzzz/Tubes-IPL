@props(['paginator'])

@if ($paginator && $paginator->hasPages())
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3">
        <div class="small text-muted">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>
        <div>
            {{ $paginator->withQueryString()->links() }}
        </div>
    </div>
@endif
