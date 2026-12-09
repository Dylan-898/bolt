<section class="table-section">
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Fecha</th><th>Reportó</th><th>Estado</th><th>Descripción</th><th>Solución</th></tr></thead>
      <tbody>
        @forelse ($novedades as $n)
          <tr>
            <td>{{ $n->fecha?->format('Y-m-d H:i') }}</td>
            <td>{{ $n->usuario?->nombre_completo ?? '—' }}</td>
            <td>{{ App\Models\NovedadAmbiente::ESTADOS[$n->estado] ?? $n->estado }}</td>
            <td>{{ $n->descripcion }}</td>
            <td>{{ $n->solucion ?: '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="5">Sin novedades registradas.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
