@if ($paginator->hasPages())
    <nav aria-label="Pagination" class="d-flex align-items-center justify-content-between flex-wrap gap-2">

        {{-- Results info --}}
        <p class="text-muted small mb-0">
            Showing
            <span class="fw-semibold text-dark">{{ $paginator->firstItem() }}</span>
            –
            <span class="fw-semibold text-dark">{{ $paginator->lastItem() }}</span>
            of
            <span class="fw-semibold text-dark">{{ $paginator->total() }}</span>
            results
        </p>

        {{-- Page controls --}}
        <ul class="pagination pagination-sm mb-0">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-hidden="true">
                        <i class="bi bi-chevron-left" style="font-size:.7rem;"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                       aria-label="@lang('pagination.previous')">
                        <i class="bi bi-chevron-left" style="font-size:.7rem;"></i>
                    </a>
                </li>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                {{-- "..." separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Numbered links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                       aria-label="@lang('pagination.next')">
                        <i class="bi bi-chevron-right" style="font-size:.7rem;"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-hidden="true">
                        <i class="bi bi-chevron-right" style="font-size:.7rem;"></i>
                    </span>
                </li>
            @endif

        </ul>
    </nav>
@endif
