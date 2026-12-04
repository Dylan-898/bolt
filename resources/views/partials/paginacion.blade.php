@if ($pagina->hasPages())
  <nav class="modal-actions" aria-label="Paginación">
    @if (! $pagina->onFirstPage())<a class="btn-sm" href="{{ $pagina->previousPageUrl() }}">Anterior</a>@endif
    <span>Página {{ $pagina->currentPage() }} de {{ $pagina->lastPage() }}</span>
    @if ($pagina->hasMorePages())<a class="btn-sm" href="{{ $pagina->nextPageUrl() }}">Siguiente</a>@endif
  </nav>
@endif
