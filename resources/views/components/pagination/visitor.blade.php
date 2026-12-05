@if ($paginator->hasPages())

    <div class="visitor-pagination">

        <div class="pagination-info">

            <span data-en="Showing" data-ar="عرض">
                Showing
            </span>

            {{ $paginator->firstItem() }}

            –

            {{ $paginator->lastItem() }}

            <span data-en="of" data-ar="من">
                of
            </span>

            {{ $paginator->total() }}

            <span data-en="results" data-ar="نتيجة">
                results
            </span>

        </div>

        <nav class="pagination-links" aria-label="Pagination">

            {{-- Previous --}}

            @if ($paginator->onFirstPage())

                <span class="pagination-link disabled">
                    <span class="flip-rtl">←</span>
                </span>

            @else

                <a href="{{ $paginator->previousPageUrl() }}"
                   class="pagination-link"
                   aria-label="Previous page">

                    <span class="flip-rtl">←</span>

                </a>

            @endif

            {{-- Page Numbers --}}

            @foreach ($elements as $element)

                @if (is_string($element))

                    <span class="pagination-link disabled">
                        {{ $element }}
                    </span>

                @endif

                @if (is_array($element))

                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())

                            <span class="pagination-link active"
                                  aria-current="page">
                                {{ $page }}
                            </span>

                        @else

                            <a href="{{ $url }}"
                               class="pagination-link">
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach

                @endif

            @endforeach

            {{-- Next --}}

            @if ($paginator->hasMorePages())

                <a href="{{ $paginator->nextPageUrl() }}"
                   class="pagination-link"
                   aria-label="Next page">

                    <span class="flip-rtl">→</span>

                </a>

            @else

                <span class="pagination-link disabled">
                    <span class="flip-rtl">→</span>
                </span>

            @endif

        </nav>

    </div>

@endif