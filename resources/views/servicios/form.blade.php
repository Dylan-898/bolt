@extends('layouts.app')
@section('title', $servicio->exists ? 'Modificar servicio' : 'Nuevo servicio')

@section('content')
  <h2>{{ $servicio->exists ? 'Modificar servicio' : 'Nuevo servicio' }}</h2>
  <form class="table-section form-card" method="POST" action="{{ $servicio->exists ? route('servicios.update', $servicio) : route('servicios.store') }}">
    @csrf
    @if ($servicio->exists) @method('PUT') @endif

    <div class="form-group">
      <label for="nombre_servicio">Nombre *</label>
      <input id="nombre_servicio" name="nombre_servicio" maxlength="100" required value="{{ old('nombre_servicio', $servicio->nombre_servicio) }}">
    </div>
    <div class="form-group">
      <label for="descripcion">Descripción</label>
      <textarea id="descripcion" name="descripcion" maxlength="255" rows="3">{{ old('descripcion', $servicio->descripcion) }}</textarea>
    </div>
    <div class="modal-actions">
      <a class="btn btn-secondary" href="{{ route('servicios.index') }}">Volver</a>
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
@endsection
