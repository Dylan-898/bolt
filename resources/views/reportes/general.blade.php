@extends('layouts.app')
@section('title', 'Reporte general de gestión')

@section('content')
  <div class="page-head">
    <h2>Reporte general de gestión</h2>
    @unless ($vacio)
      <div class="row-actions">
        <a class="btn btn-secondary" href="{{ route('reportes.general', ['desde' => $desde, 'hasta' => $hasta, 'formato' => 'csv']) }}">Descargar CSV</a>
        <button class="btn btn-primary" type="button" onclick="window.print()">Imprimir / PDF</button>
      </div>
    @endunless
  </div>

  <form method="GET" class="row-actions filtro">
    <label for="desde">Desde</label><input id="desde" type="date" name="desde" value="{{ $desde }}">
    <label for="hasta">Hasta</label><input id="hasta" type="date" name="hasta" value="{{ $hasta }}">
    <button class="btn-sm">Generar</button>
  </form>

  @if ($vacio)
    <p class="alert bg-danger">No hay información disponible en el periodo; no se puede generar el reporte.</p>
  @else
    <p>Periodo: {{ $desde }} a {{ $hasta }} · Solicitudes: {{ $totalSolicitudes }} · Novedades: {{ $totalNovedades }} · Tiempo promedio de atención: {{ $promedioHoras !== null ? $promedioHoras.' h' : 'N/D' }}</p>

    <h3>Solicitudes por estado</h3>
    <section class="table-section"><div class="table-wrap"><table class="data-table">
      <thead><tr><th>Estado</th><th>Total</th></tr></thead>
      <tbody>@foreach ($estados as $k => $texto)<tr><td>{{ $texto }}</td><td>{{ $porEstado[$k] ?? 0 }}</td></tr>@endforeach</tbody>
    </table></div></section>

    <h3>Ambientes con más novedades</h3>
    <section class="table-section"><div class="table-wrap"><table class="data-table">
      <thead><tr><th>Ambiente</th><th>Novedades</th></tr></thead>
      <tbody>
        @forelse ($topAmbientes as $f)
          <tr><td>{{ $f['ambiente']->numero }} · {{ $f['ambiente']->nombre }}</td><td>{{ $f['total'] }}</td></tr>
        @empty
          <tr><td colspan="2">Sin novedades en el periodo.</td></tr>
        @endforelse
      </tbody>
    </table></div></section>
  @endif
@endsection
