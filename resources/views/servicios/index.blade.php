@extends('layouts.app')
@section('title', 'Catálogo de servicios')

@section('content')
  <div class="page-head">
    <h2>Catálogo de servicios</h2>
    <a class="btn btn-primary" href="{{ route('servicios.create') }}">Nuevo servicio</a>
  </div>
  <section class="table-section">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Servicio</th><th>Descripción</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
          @forelse ($servicios as $servicio)
            <tr>
              <td><strong>{{ $servicio->nombre_servicio }}</strong></td>
              <td>{{ $servicio->descripcion ?: '—' }}</td>
              <td><span @class(['badge-status', 'bg-success' => $servicio->estado === 'activo', 'bg-danger' => $servicio->estado !== 'activo'])>{{ ucfirst($servicio->estado) }}</span></td>
              <td class="row-actions">
                <a class="btn-sm btn-action" href="{{ route('servicios.edit', $servicio) }}">Modificar</a>
                <form method="POST" action="{{ route('servicios.estado', $servicio) }}" onsubmit="return confirm('¿Confirma el cambio de estado?')">
                  @csrf @method('PATCH')
                  <button class="btn-sm">{{ $servicio->estado === 'activo' ? 'Desactivar' : 'Activar' }}</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4">No hay servicios registrados.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('partials.paginacion', ['pagina' => $servicios])
  </section>
@endsection
