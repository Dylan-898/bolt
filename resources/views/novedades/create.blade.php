@extends('layouts.app')
@section('title', 'Registrar novedad')

@section('content')
  <h2>Registrar novedad</h2>
  <form class="table-section form-card" method="POST" action="{{ route('novedades.store') }}">
    @csrf
    <div class="form-group">
      <label for="id_ambiente">Ambiente *</label>
      <select id="id_ambiente" name="id_ambiente" required>
        <option value="">Seleccione…</option>
        @foreach ($ambientes as $a)
          <option value="{{ $a->id_ambiente }}" @selected((string) old('id_ambiente', $seleccionado) === (string) $a->id_ambiente)>{{ $a->numero }} · {{ $a->nombre }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group">
      <label for="descripcion">Descripción *</label>
      <textarea id="descripcion" name="descripcion" rows="4" maxlength="2000" required>{{ old('descripcion') }}</textarea>
    </div>
    <div class="modal-actions">
      <a class="btn btn-secondary" href="{{ route('novedades.index') }}">Volver</a>
      <button class="btn btn-primary">Registrar</button>
    </div>
  </form>
@endsection
