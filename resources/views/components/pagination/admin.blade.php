@props(['paginator'])

<div class="admin-pagination">

    <div class="admin-pagination-info">

        Showing {{ $paginator->firstItem() ?? 0 }}
        to {{ $paginator->lastItem() ?? 0 }}
        of {{ $paginator->total() }} results

    </div>

    @if($paginator->hasPages())

        <nav class="admin-pagination-links"
             aria-label="Pagination">

            @if($paginator->onFirstPage())

                <span class="admin-page-link disabled">
                    Previous
                </span>

            @else

                <a class="admin-page-link"
                   href="{{ $paginator->previousPageUrl() }}">
                    Previous
                </a>

            @endif


            @for(
                $page = max(1, $paginator->currentPage() - 2);
                $page <= min($paginator->lastPage(), $paginator->currentPage() + 2);
                $page++
            )

                @if($page == $paginator->currentPage())

                    <span class="admin-page-link current"
                          aria-current="page">
                        {{ $page }}
                    </span>

                @else

                    <a class="admin-page-link"
                       href="{{ $paginator->url($page) }}">
                        {{ $page }}
                    </a>

                @endif

            @endfor


            @if($paginator->hasMorePages())

                <a class="admin-page-link"
                   href="{{ $paginator->nextPageUrl() }}">
                    Next
                </a>

            @else

                <span class="admin-page-link disabled">
                    Next
                </span>

            @endif

        </nav>

    @endif

</div>