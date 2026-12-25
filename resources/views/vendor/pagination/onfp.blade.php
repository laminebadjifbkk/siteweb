
@if ($paginator->hasPages())
    <nav class="onfp-pagination" role="navigation" aria-label="Pagination">

        {{-- Informations sur les résultats --}}
        <div class="pagination-info">
            Affichage de
            <strong>{{ $paginator->firstItem() }}</strong>
            à
            <strong>{{ $paginator->lastItem() }}</strong>
            sur
            <strong>{{ $paginator->total() }}</strong>
            résultats
        </div>

        {{-- Navigation --}}
        <div class="pagination-links">

            {{-- Page précédente --}}
            @if ($paginator->onFirstPage())
                <span class="page-link disabled" aria-disabled="true">
                    &lsaquo;
                </span>
            @else
                <a class="page-link"
                   href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   aria-label="Page précédente">
                    &lsaquo;
                </a>
            @endif

            {{-- Numéros de pages --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <span class="page-link disabled">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <span class="page-link active"
                                  aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a class="page-link"
                               href="{{ $url }}"
                               aria-label="Aller à la page {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Page suivante --}}
            @if ($paginator->hasMorePages())
                <a class="page-link"
                   href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   aria-label="Page suivante">
                    &rsaquo;
                </a>
            @else
                <span class="page-link disabled" aria-disabled="true">
                    &rsaquo;
                </span>
            @endif

        </div>
    </nav>
@endif
