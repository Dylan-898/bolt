@extends('layouts.app')
@section('title', $solicitud->exists ? 'Modificar solicitud' : 'Registrar solicitud')

@section('content')
  <h2>{{ $solicitud->exists ? "Modificar solicitud #{$solicitud->id_solicitud}" : 'Registrar solicitud' }}</h2>
  <form class="table-section form-card" method="POST" action="{{ $solicitud->exists ? route('solicitudes.update', $solicitud) : route('solicitudes.store') }}">
    @csrf
    @if ($solicitud->exists) @method('PUT') @endif

    <div class="form-group">
      <label for="id_ambiente">Ambiente *</label>
      <select id="id_ambiente" name="id_ambiente" required>
        <option value="">-- Seleccione --</option>
        @foreach ($ambientes as $ambiente)
          <option value="{{ $ambiente->id_ambiente }}" @selected(old('id_ambiente', $solicitud->exists ? $solicitud->ambientes->first()?->id_ambiente : null) == $ambiente->id_ambiente)>{{ $ambiente->numero }} · {{ $ambiente->nombre }}</option>
        @endforeach
      </select>
    </div>

    <fieldset class="form-group">
      <legend>Servicio requerido *</legend>
      @forelse ($servicios as $servicio)
        <label class="check">
          <input type="checkbox" name="servicios[]" value="{{ $servicio->id_servicio }}" @checked(in_array($servicio->id_servicio, old('servicios', $seleccionados)))>
          {{ $servicio->nombre_servicio }}
        </label>
      @empty
        <p>No hay servicios activos.</p>
      @endforelse
    </fieldset>

    <div class="form-group">
      <label for="prioridad">Prioridad *</label>
      <select id="prioridad" name="prioridad" required>
        @foreach (App\Models\Solicitud::PRIORIDADES as $valor => $texto)
          <option value="{{ $valor }}" @selected(old('prioridad', $solicitud->prioridad) === $valor)>{{ $texto }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="descripcion">Descripción *</label>
      <textarea id="descripcion" name="descripcion" rows="4" minlength="10" maxlength="2000" required>{{ old('descripcion', $solicitud->descripcion) }}</textarea>
    </div>

    <div class="modal-actions">
      <a class="btn btn-secondary" href="{{ route('solicitudes.index') }}">Volver</a>
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
@endsection
