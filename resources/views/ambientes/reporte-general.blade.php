@extends('layouts.app')
@section('title', 'Reporte general de ambientes')

@section('content')
  <div class="page-head">
    <h2>Reporte general de ambientes</h2>
    <div class="row-actions">
      <a class="btn btn-secondary" href="{{ route('ambientes.reporte-general', $filtros + ['formato' => 'csv']) }}">Descargar CSV</a>
      <button class="btn btn-primary" type="button" onclick="window.print()">Imprimir / PDF</button>
    </div>
  </div>
  <p>Total: {{ $ambientes->count() }} · Disponibles: {{ $ambientes->where('estado', 'disponible')->count() }} · Inactivos: {{ $ambientes->where('estado', 'inactivo')->count() }} · Generado el {{ now()->format('Y-m-d H:i') }}</p>
  <section class="table-section">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Número</th><th>Nombre</th><th>Ubicación</th><th>Capacidad</th><th>Estado</th><th>Novedades</th><th>Abiertas</th></tr></thead>
        <tbody>
          @forelse ($ambientes as $a)
            <tr><td>{{ $a->numero }}</td><td>{{ $a->nombre }}</td><td>{{ $a->ubicacion }}</td><td>{{ $a->capacidad }}</td><td>{{ ucfirst($a->estado) }}</td><td>{{ $a->novedades_count }}</td><td>{{ $a->novedades_abiertas_count }}</td></tr>
          @empty
            <tr><td colspan="7">Sin resultados.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
  <div class="modal-actions"><a class="btn btn-secondary" href="{{ route('ambientes.index', $filtros) }}">Volver</a></div>
@endsection
