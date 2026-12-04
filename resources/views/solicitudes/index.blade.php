@extends('layouts.app')
@section('title', 'Solicitudes')

@section('content')
  <div class="page-head">
    <h2>Solicitudes</h2>
    @can('create', App\Models\Solicitud::class)
      <a class="btn btn-primary" href="{{ route('solicitudes.create') }}">Registrar solicitud</a>
    @endcan
  </div>

  <form method="GET" class="row-actions filtro">
    <label for="estado">Estado</label>
    <select id="estado" name="estado">
      <option value="">Todos</option>
      @foreach (App\Models\Solicitud::ESTADOS as $valor => $texto)
        <option value="{{ $valor }}" @selected($estado === $valor)>{{ $texto }}</option>
      @endforeach
    </select>
    <button class="btn-sm">Filtrar</button>
  </form>

  <section class="table-section">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>ID</th><th>Ambiente</th><th>Servicio</th><th>Solicitante</th><th>Prioridad</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
        <tbody>
          @forelse ($solicitudes as $solicitud)
            <tr>
              <td><strong class="cell-id">#{{ $solicitud->id_solicitud }}</strong></td>
              <td>{{ $solicitud->ambientes->pluck('numero')->join(', ') }}</td>
              <td>{{ $solicitud->servicios->pluck('nombre_servicio')->join(', ') }}</td>
              <td>{{ $solicitud->solicitante->nombre_completo }}</td>
              <td>{{ ucfirst($solicitud->prioridad) }}</td>
              <td><span class="badge-status bg-warning">{{ $solicitud->estado_texto }}</span></td>
              <td>{{ $solicitud->fecha?->format('d/m/Y H:i') }}</td>
              <td><a class="btn-sm btn-action" href="{{ route('solicitudes.show', $solicitud) }}">Ver</a></td>
            </tr>
          @empty
            <tr><td colspan="8">No hay solicitudes para mostrar.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('partials.paginacion', ['pagina' => $solicitudes])
  </section>
@endsection
