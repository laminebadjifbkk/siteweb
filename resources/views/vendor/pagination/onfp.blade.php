@if ($paginator->hasPages())
    <nav class="onfp-pagination" role="navigation" aria-label="Pagination">

        <div class="pagination-info">
            Affichage de
            <strong>{{ $paginator->firstItem() }}</strong>
            à
            <strong>{{ $paginator->lastItem() }}</strong>
            sur
            <strong>{{ $paginator->total() }}</strong>
            résultat(s)
        </div>

        <div class="pagination-links">

            {{-- Précédent --}}
            @if ($paginator->onFirstPage())
                <span class="page-link disabled" aria-disabled="true">
                    &laquo; Précédent
                </span>
            @else
                <a class="page-link"
                   href="{{ $paginator->previousPageUrl() }}"
                   rel="prev">
                    &laquo; Précédent
                </a>
            @endif

            {{-- Numéros de pages --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <span class="page-link disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-link active"
                                  aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a class="page-link" href="{{ $url }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif

            @endforeach

            {{-- Suivant --}}
            @if ($paginator->hasMorePages())
                <a class="page-link"
                   href="{{ $paginator->nextPageUrl() }}"
                   rel="next">
                    Suivant &raquo;
                </a>
            @else
                <span class="page-link disabled" aria-disabled="true">
                    Suivant &raquo;
                </span>
            @endif

        </div>
    </nav>
@endif
