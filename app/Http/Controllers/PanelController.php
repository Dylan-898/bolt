<?php

namespace App\Http\Controllers;

use App\Models\Ambiente;
use App\Models\Notificacion;
use App\Models\NovedadAmbiente;
use App\Models\Solicitud;
use Illuminate\Http\Request;

/** Panel principal por rol, con datos reales de ambos módulos. */
class PanelController extends Controller
{
    public function __invoke(Request $request)
    {
        $u = $request->user();
        $porEstado = Solicitud::visiblesPara($u)->selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado');
        $novedades = NovedadAmbiente::query()->when($u->tieneRol('Instructor'), fn ($q) => $q->where('id_usuario', $u->id_usuario));

        return view('panel', [
            'solicitudesPorEstado' => $porEstado,
            'ambientes' => Ambiente::selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado'),
            'novedadesAbiertas' => (clone $novedades)->where('estado', '!=', 'resuelta')->count(),
            'ultimasNovedades' => (clone $novedades)->with('ambiente')->where('estado', '!=', 'resuelta')->latest('fecha')->limit(5)->get(),
            'sinLeer' => Notificacion::where('id_usuario', $u->id_usuario)->where('estado', 'no_leida')->count(),
        ]);
    }
}
