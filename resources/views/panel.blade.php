@extends('layouts.app')
@section('title', 'Panel')

@section('content')
  <h2>Panel de control · {{ auth()->user()->rol->nombre_rol }}</h2>
  <div class="metrics-grid">
    @foreach (App\Models\Solicitud::ESTADOS as $k => $texto)
      <article class="metric-card"><p class="metric-label">Solicitudes: {{ $texto }}</p><p class="metric-value">{{ $solicitudesPorEstado[$k] ?? 0 }}</p></article>
    @endforeach
    <article class="metric-card"><p class="metric-label">Ambientes disponibles</p><p class="metric-value">{{ $ambientes['disponible'] ?? 0 }}</p></article>
    <article class="metric-card"><p class="metric-label">Ambientes inactivos</p><p class="metric-value">{{ $ambientes['inactivo'] ?? 0 }}</p></article>
    <article class="metric-card"><p class="metric-label">Novedades abiertas</p><p class="metric-value">{{ $novedadesAbiertas }}</p></article>
    <article class="metric-card"><p class="metric-label">Notificaciones sin leer</p><p class="metric-value">{{ $sinLeer }}</p></article>
  </div>

  <div class="hero-actions">
    <a class="btn btn-primary" href="{{ route('solicitudes.index') }}">Solicitudes</a>
    <a class="btn btn-primary" href="{{ route('ambientes.index') }}">Ambientes</a>
    <a class="btn btn-primary" href="{{ route('novedades.index') }}">Novedades</a>
    @if (auth()->user()->tieneRol('Administrador'))
      <a class="btn btn-secondary" href="{{ route('reportes.general') }}">Reporte general</a>
    @endif
  </div>

  <h3>Novedades abiertas recientes</h3>
  <section class="table-section">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Ambiente</th><th>Fecha</th><th>Estado</th><th>Descripción</th></tr></thead>
        <tbody>
          @forelse ($ultimasNovedades as $n)
            <tr><td><a href="{{ route('ambientes.show', $n->ambiente) }}">{{ $n->ambiente->numero }}</a></td><td>{{ $n->fecha?->format('Y-m-d H:i') }}</td><td>{{ App\Models\NovedadAmbiente::ESTADOS[$n->estado] }}</td><td>{{ $n->descripcion }}</td></tr>
          @empty
            <tr><td colspan="4">Sin novedades abiertas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
