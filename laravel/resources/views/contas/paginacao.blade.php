@if ($paginas->hasPages())
    <nav class="paginacao" aria-label="{{ $nome }}">
        @if ($paginas->onFirstPage())
            <span>Anterior</span>
        @else
            <a href="{{ $paginas->previousPageUrl() }}" rel="prev">Anterior</a>
        @endif

        <small>Página {{ $paginas->currentPage() }} de {{ $paginas->lastPage() }}</small>

        @if ($paginas->hasMorePages())
            <a href="{{ $paginas->nextPageUrl() }}" rel="next">Próxima</a>
        @else
            <span>Próxima</span>
        @endif
    </nav>
@endif
