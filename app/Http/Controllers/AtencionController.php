<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\Usuario;
use App\Services\SolicitudService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** Flujo de atención: CU-23, CU-24, CU-28, CU-29 y CU-33. */
class AtencionController extends Controller
{
    public function __construct(private SolicitudService $servicio) {}

    public function asignar(Request $request, Solicitud $solicitud)
    {
        return $this->guardarAsignacion($request, $solicitud, 'asignar', 'Solicitud asignada.');
    }

    public function reasignar(Request $request, Solicitud $solicitud)
    {
        return $this->guardarAsignacion($request, $solicitud, 'reasignar', 'Solicitud reasignada.');
    }

    public function observar(Request $request, Solicitud $solicitud)
    {
        Gate::authorize('observar', $solicitud);
        $datos = $request->validate(['comentario' => ['required', 'string', 'max:2000']]);
        $this->servicio->observar($solicitud, $request->user(), $datos['comentario']);

        return back()->with('ok', 'Observación registrada.');
    }

    public function cerrar(Request $request, Solicitud $solicitud)
    {
        Gate::authorize('cerrar', $solicitud);
        $datos = $request->validate(['solucion' => ['required', 'string', 'max:2000']]);
        $this->servicio->cerrar($solicitud, $request->user(), $datos['solucion']);

        return redirect()->route('solicitudes.index')->with('ok', "Solicitud #{$solicitud->id_solicitud} cerrada.");
    }

    public function calificar(Request $request, Solicitud $solicitud)
    {
        Gate::authorize('calificar', $solicitud);
        $datos = $request->validate([
            'calificacion' => ['required', 'integer', 'between:1,5'],
            'comentario_calificacion' => ['nullable', 'string', 'max:255'],
        ]);
        $this->servicio->calificar($solicitud, (int) $datos['calificacion'], $datos['comentario_calificacion'] ?? null);

        return back()->with('ok', 'Gracias por calificar la atención.');
    }

    private function guardarAsignacion(Request $request, Solicitud $solicitud, string $permiso, string $mensaje)
    {
        Gate::authorize($permiso, $solicitud);

        $elegibles = Usuario::where('estado', 'activo')
            ->whereHas('rol', fn ($q) => $q->whereIn('nombre_rol', ['TIC', 'Seguridad']))
            ->pluck('id_usuario')
            ->all();

        $actual = $solicitud->asignacionActiva?->id_usuario_atiende;

        $datos = $request->validate([
            'id_responsable' => ['required', 'integer', Rule::in($elegibles), Rule::notIn(array_filter([$actual]))],
        ]);

        $this->servicio->asignar($solicitud, $request->user(), Usuario::findOrFail($datos['id_responsable']), $permiso);

        return back()->with('ok', $mensaje);
    }
}
