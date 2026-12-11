{{-- Paginação manual (sem dependência de framework CSS externo) --}}
@if (! empty($paginator) && $paginator->hasPages())
    <nav class="paginacao" role="navigation" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="desativado">&laquo; Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Anterior</a>
        @endif

        @php
            $inicio = max(1, $paginator->currentPage() - 2);
            $fim = min($paginator->lastPage(), $paginator->currentPage() + 2);
        @endphp

        @if ($inicio > 1)
            <a href="{{ $paginator->url(1) }}">1</a>
            @if ($inicio > 2)
                <span class="desativado">...</span>
            @endif
        @endif

        @for ($pagina = $inicio; $pagina <= $fim; $pagina++)
            @if ($pagina === $paginator->currentPage())
                <span class="atual">{{ $pagina }}</span>
            @else
                <a href="{{ $paginator->url($pagina) }}">{{ $pagina }}</a>
            @endif
        @endfor

        @if ($fim < $paginator->lastPage())
            @if ($fim < $paginator->lastPage() - 1)
                <span class="desativado">...</span>
            @endif
            <a href="{{ $paginator->url($paginator->lastPage()) }}">{{ $paginator->lastPage() }}</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Próxima &raquo;</a>
        @else
            <span class="desativado">Próxima &raquo;</span>
        @endif

        <span class="info">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }} ({{ $paginator->total() }} registros)</span>
    </nav>
@endif
