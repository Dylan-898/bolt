@extends('layouts.app')
@section('title', 'Reporte del ambiente '.$ambiente->numero)

@section('content')
  <div class="page-head">
    <h2>Reporte del ambiente {{ $ambiente->numero }}</h2>
    <div class="row-actions">
      <a class="btn btn-secondary" href="{{ route('ambientes.reporte', [$ambiente, 'formato' => 'csv']) }}">Descargar CSV</a>
      <button class="btn btn-primary" type="button" onclick="window.print()">Imprimir / PDF</button>
    </div>
  </div>
  <section class="table-section form-card">
    <p><strong>{{ $ambiente->nombre }}</strong> · {{ $ambiente->ubicacion }} · Capacidad {{ $ambiente->capacidad }} · {{ ucfirst($ambiente->estado) }}</p>
    <p><strong>Novedades:</strong> {{ $novedades->count() }} (abiertas: {{ $novedades->where('estado', '!=', 'resuelta')->count() }})</p>
    <p><small>Generado el {{ now()->format('Y-m-d H:i') }} por {{ auth()->user()->nombre_completo }}</small></p>
  </section>
  @include('ambientes.partials.novedades', ['novedades' => $novedades])
  <div class="modal-actions"><a class="btn btn-secondary" href="{{ route('ambientes.index') }}">Volver</a></div>
@endsection
