@extends('layouts.app')
@section('title', "Solicitud #{$solicitud->id_solicitud}")

@section('content')
  <div class="page-head">
    <h2>Solicitud #{{ $solicitud->id_solicitud }}</h2>
    <div class="row-actions">
      <a class="btn btn-secondary" href="{{ route('solicitudes.index') }}">Volver</a>
      @can('update', $solicitud)
        <a class="btn btn-primary" href="{{ route('solicitudes.edit', $solicitud) }}">Modificar</a>
      @endcan
      @can('cancelar', $solicitud)
        <form method="POST" action="{{ route('solicitudes.cancelar', $solicitud) }}" onsubmit="return confirm('¿Cancelar la solicitud?')">
          @csrf @method('PATCH')
          <button class="btn btn-urgent">Cancelar solicitud</button>
        </form>
      @endcan
    </div>
  </div>

  <section class="table-section block">
    <dl class="info-list">
      <dt>Estado</dt><dd>{{ $solicitud->estado_texto }}</dd>
      <dt>Prioridad</dt><dd>{{ ucfirst($solicitud->prioridad) }}</dd>
      <dt>Solicitante</dt><dd>{{ $solicitud->solicitante->nombre_completo }}</dd>
      <dt>Ambiente</dt><dd>{{ $solicitud->ambientes->pluck('numero')->join(', ') }}</dd>
      <dt>Servicio</dt><dd>{{ $solicitud->servicios->pluck('nombre_servicio')->join(', ') }}</dd>
      <dt>Responsable</dt><dd>{{ $solicitud->asignacionActiva?->responsable->nombre_completo ?? 'Sin asignar' }}</dd>
      <dt>Fecha</dt><dd>{{ $solicitud->fecha?->format('d/m/Y H:i') }}</dd>
      <dt>Descripción</dt><dd>{{ $solicitud->descripcion }}</dd>
      @if ($solicitud->calificacion)
        <dt>Calificación</dt><dd>{{ $solicitud->calificacion }} / 5 {{ $solicitud->comentario_calificacion }}</dd>
      @endif
    </dl>
  </section>

  @canany(['asignar', 'reasignar'], $solicitud)
    @php($esNueva = $solicitud->estado === 'registrada')
    <form class="table-section block form-card" method="POST" action="{{ route($esNueva ? 'solicitudes.asignar' : 'solicitudes.reasignar', $solicitud) }}">
      @csrf
      @unless ($esNueva) @method('PUT') @endunless
      <div class="form-group">
        <label for="id_responsable">{{ $esNueva ? 'Asignar a' : 'Reasignar a' }}</label>
        <select id="id_responsable" name="id_responsable" required>
          <option value="">-- Seleccione --</option>
          @foreach ($responsables as $r)
            <option value="{{ $r->id_usuario }}">{{ $r->nombre_completo }} ({{ $r->rol->nombre_rol }})</option>
          @endforeach
        </select>
        @if ($responsables->isEmpty())<p class="hint">No hay responsables disponibles.</p>@endif
      </div>
      <button class="btn btn-primary">{{ $esNueva ? 'Asignar' : 'Reasignar' }}</button>
    </form>
  @endcanany

  @can('observar', $solicitud)
    <form class="table-section block form-card" method="POST" action="{{ route('solicitudes.observar', $solicitud) }}">
      @csrf
      <div class="form-group">
        <label for="comentario">Observación de avance</label>
        <textarea id="comentario" name="comentario" rows="3" maxlength="2000" required>{{ old('comentario') }}</textarea>
      </div>
      <button class="btn btn-primary">Registrar observación</button>
    </form>
  @endcan

  @can('cerrar', $solicitud)
    <form class="table-section block form-card" method="POST" action="{{ route('solicitudes.cerrar', $solicitud) }}" onsubmit="return confirm('¿Cerrar la solicitud?')">
      @csrf @method('PATCH')
      <div class="form-group">
        <label for="solucion">Solución aplicada</label>
        <textarea id="solucion" name="solucion" rows="3" maxlength="2000" required>{{ old('solucion') }}</textarea>
      </div>
      <button class="btn btn-primary">Cerrar solicitud</button>
    </form>
  @endcan

  @can('calificar', $solicitud)
    <form class="table-section block form-card" method="POST" action="{{ route('solicitudes.calificar', $solicitud) }}">
      @csrf
      <div class="form-group">
        <label for="calificacion">Calificación</label>
        <select id="calificacion" name="calificacion" required>
          <option value="">-- Seleccione --</option>
          @for ($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor
        </select>
      </div>
      <div class="form-group">
        <label for="comentario_calificacion">Comentario</label>
        <input id="comentario_calificacion" name="comentario_calificacion" maxlength="255">
      </div>
      <button class="btn btn-primary">Calificar atención</button>
    </form>
  @endcan

  <section class="table-section block">
    <h3>Evidencias</h3>
    <ul>
      @forelse ($solicitud->evidencias as $evidencia)
        <li><a href="{{ route('solicitudes.evidencias.show', [$solicitud, $evidencia]) }}">{{ basename($evidencia->ruta_archivo) }}</a></li>
      @empty
        <li>Sin evidencias.</li>
      @endforelse
    </ul>
    @can('adjuntar', $solicitud)
      <form method="POST" action="{{ route('solicitudes.evidencias.store', $solicitud) }}" enctype="multipart/form-data" class="row-actions">
        @csrf
        <input type="file" name="archivos[]" multiple required accept=".jpg,.jpeg,.png,.pdf" aria-label="Archivos de evidencia">
        <button class="btn-sm btn-action">Adjuntar</button>
      </form>
      <p class="hint">JPG, PNG o PDF. Máximo 5 archivos de 5 MB cada uno.</p>
    @endcan
  </section>

  <section class="table-section block">
    <h3>Historial de atención</h3>
    <ul class="note-list">
      @forelse ($historial as $evento)
        <li>{{ $evento->fecha?->format('d/m/Y H:i') }} · <strong>{{ App\Models\Solicitud::ESTADOS[$evento->estado_nuevo] }}</strong> · {{ $evento->usuario->nombre_completo }}<br>{{ $evento->comentario }}</li>
      @empty
        <li>Aún no hay avances registrados.</li>
      @endforelse
    </ul>
  </section>
@endsection
