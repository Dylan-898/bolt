@extends('layouts.app')
@section('title', $ambiente->exists ? 'Modificar ambiente' : 'Nuevo ambiente')

@section('content')
  <h2>{{ $ambiente->exists ? 'Modificar ambiente' : 'Nuevo ambiente' }}</h2>
  <form class="table-section form-card" method="POST" action="{{ $ambiente->exists ? route('ambientes.update', $ambiente) : route('ambientes.store') }}">
    @csrf
    @if ($ambiente->exists) @method('PUT') @endif

    <div class="form-group">
      <label for="numero">Número *</label>
      <input id="numero" name="numero" maxlength="20" required value="{{ old('numero', $ambiente->numero) }}">
    </div>
    <div class="form-group">
      <label for="nombre">Nombre *</label>
      <input id="nombre" name="nombre" maxlength="100" required value="{{ old('nombre', $ambiente->nombre) }}">
    </div>
    <div class="form-group">
      <label for="ubicacion">Ubicación *</label>
      <input id="ubicacion" name="ubicacion" maxlength="150" required value="{{ old('ubicacion', $ambiente->ubicacion) }}">
    </div>
    <div class="form-group">
      <label for="capacidad">Capacidad *</label>
      <input id="capacidad" name="capacidad" type="number" min="1" max="65535" required value="{{ old('capacidad', $ambiente->capacidad) }}">
    </div>
    <div class="form-group">
      <label for="descripcion">Descripción</label>
      <textarea id="descripcion" name="descripcion" maxlength="255" rows="3">{{ old('descripcion', $ambiente->descripcion) }}</textarea>
    </div>
    <div class="modal-actions">
      <a class="btn btn-secondary" href="{{ route('ambientes.index') }}">Volver</a>
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
@endsection
