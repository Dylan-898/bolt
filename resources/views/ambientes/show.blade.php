@extends('layouts.app')
@section('title', 'Ambiente '.$ambiente->numero)

@section('content')
  <div class="page-head">
    <h2>Ambiente {{ $ambiente->numero }} · {{ $ambiente->nombre }}</h2>
    <div class="row-actions">
      @if (auth()->user()->tieneRol('Instructor', 'Seguridad'))
        <a class="btn btn-secondary" href="{{ route('novedades.create', ['ambiente' => $ambiente->id_ambiente]) }}">Registrar novedad</a>
      @endif
      @if (auth()->user()->tieneRol('Administrador'))
        <form method="POST" action="{{ route('ambientes.estado', $ambiente) }}" onsubmit="return confirm('¿Confirma el cambio de estado?')">
          @csrf @method('PATCH')
          <button class="btn btn-secondary">{{ $ambiente->estado === 'disponible' ? 'Desactivar' : 'Activar' }}</button>
        </form>
        <a class="btn btn-primary" href="{{ route('ambientes.reporte', $ambiente) }}">Generar reporte</a>
      @endif
    </div>
  </div>
  <section class="table-section form-card">
    <p><strong>Ubicación:</strong> {{ $ambiente->ubicacion }}</p>
    <p><strong>Capacidad:</strong> {{ $ambiente->capacidad }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($ambiente->estado) }}</p>
    <p><strong>Descripción:</strong> {{ $ambiente->descripcion ?: '—' }}</p>
  </section>
  @if (auth()->user()->tieneRol('Administrador'))
    <h3>Solicitudes en curso</h3>
    <ul>
      @forelse ($solicitudesAbiertas as $sol)
        <li><a href="{{ route('solicitudes.show', $sol) }}">#{{ $sol->id_solicitud }}</a> · {{ $sol->estado_texto ?? $sol->estado }}</li>
      @empty
        <li>Sin solicitudes en curso.</li>
      @endforelse
    </ul>
  @endif
  <h3>Novedades</h3>
  @include('ambientes.partials.novedades', ['novedades' => $novedades])
  <div class="modal-actions"><a class="btn btn-secondary" href="{{ route('ambientes.index') }}">Volver</a></div>
@endsection
