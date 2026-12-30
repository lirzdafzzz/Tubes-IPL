@props(['paginator', 'elements' => null])

@if ($paginator && $paginator->hasPages())
    @if (is_array($elements))
        <nav aria-label="Navigasi halaman">
            <ul class="pagination justify-content-center d-sm-none">
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">Sebelumnya</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}">
                            Sebelumnya
                        </a>
                    </li>
                @endif

                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}">
                            Selanjutnya
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">Selanjutnya</span>
                    </li>
                @endif
            </ul>

            <ul class="pagination justify-content-center d-none d-sm-flex">
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">Sebelumnya</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}">
                            Sebelumnya
                        </a>
                    </li>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled">
                            <span class="page-link">{{ $element }}</span>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}">
                            Selanjutnya
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">Selanjutnya</span>
                    </li>
                @endif
            </ul>
        </nav>
    @else
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3">
            <div class="small text-muted">
                Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
            </div>
            <div>
                {{ $paginator->withQueryString()->links() }}
            </div>
        </div>
    @endif
@endif
