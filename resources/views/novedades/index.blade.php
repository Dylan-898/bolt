@extends('layouts.app')
@section('title', 'Novedades')

@section('content')
  @php($puedeCerrar = auth()->user()->tieneRol('Administrador', 'TIC', 'Seguridad'))
  <div class="page-head">
    <h2>Novedades de ambientes</h2>
    @if (auth()->user()->tieneRol('Instructor', 'Seguridad'))
      <a class="btn btn-primary" href="{{ route('novedades.create') }}">Registrar novedad</a>
    @endif
  </div>

  <form method="GET" class="row-actions filtro">
    <label for="estado">Estado</label>
    <select id="estado" name="estado">
      <option value="">Todos</option>
      @foreach (App\Models\NovedadAmbiente::ESTADOS as $valor => $texto)
        <option value="{{ $valor }}" @selected($estado === $valor)>{{ $texto }}</option>
      @endforeach
    </select>
    <button class="btn-sm">Filtrar</button>
  </form>

  <section class="table-section">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>ID</th><th>Ambiente</th><th>Fecha</th><th>Reportó</th><th>Estado</th><th>Descripción</th><th>Solución</th>@if ($puedeCerrar)<th>Acciones</th>@endif</tr></thead>
        <tbody>
          @forelse ($novedades as $n)
            <tr>
              <td>#{{ $n->id_novedad }}</td>
              <td><a href="{{ route('ambientes.show', $n->ambiente) }}">{{ $n->ambiente->numero }}</a></td>
              <td>{{ $n->fecha?->format('Y-m-d H:i') }}</td>
              <td>{{ $n->usuario?->nombre_completo }}</td>
              <td>{{ App\Models\NovedadAmbiente::ESTADOS[$n->estado] ?? $n->estado }}</td>
              <td>{{ $n->descripcion }}</td>
              <td>{{ $n->solucion ?: '—' }}</td>
              @if ($puedeCerrar)
                <td class="row-actions">
                  @if ($n->estado === 'pendiente')
                    <form method="POST" action="{{ route('novedades.atender', $n) }}">@csrf @method('PATCH')<button class="btn-sm">Atender</button></form>
                  @endif
                  @if ($n->estado !== 'resuelta')
                    <form method="POST" action="{{ route('novedades.cerrar', $n) }}">
                      @csrf @method('PATCH')
                      <input name="solucion" placeholder="Solución aplicada" maxlength="2000" required>
                      <button class="btn-sm">Cerrar</button>
                    </form>
                  @endif
                </td>
              @endif
            </tr>
          @empty
            <tr><td colspan="{{ $puedeCerrar ? 8 : 7 }}">No hay novedades.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('partials.paginacion', ['pagina' => $novedades])
  </section>
@endsection
