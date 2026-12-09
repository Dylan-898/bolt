@extends('layouts.app')
@section('title', 'Gestión de ambientes')

@section('content')
  @php($admin = auth()->user()->tieneRol('Administrador'))
  <div class="page-head">
    <h2>Gestión de ambientes</h2>
    @if ($admin)
      <div class="row-actions">
        <a class="btn btn-secondary" href="{{ route('ambientes.reporte-general', $filtros) }}">Reporte general</a>
        <a class="btn btn-primary" href="{{ route('ambientes.create') }}">Nuevo ambiente</a>
      </div>
    @endif
  </div>

  <form method="GET" class="row-actions filtro">
    <label for="ubicacion">Ubicación</label>
    <input id="ubicacion" name="ubicacion" value="{{ $filtros['ubicacion'] ?? '' }}">
    <label for="capacidad">Capacidad mínima</label>
    <input id="capacidad" name="capacidad" type="number" min="1" value="{{ $filtros['capacidad'] ?? '' }}">
    <label for="estado">Estado</label>
    <select id="estado" name="estado">
      <option value="">Todos</option>
      <option value="disponible" @selected(($filtros['estado'] ?? '') === 'disponible')>Disponible</option>
      <option value="inactivo" @selected(($filtros['estado'] ?? '') === 'inactivo')>Inactivo</option>
    </select>
    <button class="btn-sm">Filtrar</button>
  </form>

  <section class="table-section">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Número</th><th>Nombre</th><th>Ubicación</th><th>Capacidad</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
          @forelse ($ambientes as $ambiente)
            <tr>
              <td><strong>{{ $ambiente->numero }}</strong></td>
              <td>{{ $ambiente->nombre }}</td>
              <td>{{ $ambiente->ubicacion }}</td>
              <td>{{ $ambiente->capacidad }}</td>
              <td><span @class(['badge-status', 'bg-success' => $ambiente->estado === 'disponible', 'bg-danger' => $ambiente->estado !== 'disponible'])>{{ ucfirst($ambiente->estado) }}</span></td>
              <td class="row-actions">
                <a class="btn-sm btn-action" href="{{ route('ambientes.show', $ambiente) }}">Consultar</a>
                @if ($admin)
                  <a class="btn-sm btn-action" href="{{ route('ambientes.edit', $ambiente) }}">Modificar</a>
                  <a class="btn-sm btn-action" href="{{ route('ambientes.reporte', $ambiente) }}">Reporte</a>
                  <form method="POST" action="{{ route('ambientes.estado', $ambiente) }}" onsubmit="return confirm('¿Confirma el cambio de estado?')">
                    @csrf @method('PATCH')
                    <button class="btn-sm">{{ $ambiente->estado === 'disponible' ? 'Desactivar' : 'Activar' }}</button>
                  </form>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6">No hay ambientes que coincidan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('partials.paginacion', ['pagina' => $ambientes])
  </section>
@endsection
