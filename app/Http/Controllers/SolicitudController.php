<?php

namespace App\Http\Controllers;

use App\Http\Requests\SolicitudRequest;
use App\Models\Ambiente;
use App\Models\Servicio;
use App\Models\Solicitud;
use App\Models\Usuario;
use App\Services\SolicitudService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SolicitudController extends Controller
{
    public function __construct(private SolicitudService $servicio) {}

    public function index(Request $request)
    {
        $estado = $request->query('estado');

        $solicitudes = Solicitud::visiblesPara($request->user())
            ->with(['ambientes', 'servicios', 'solicitante'])
            ->when(array_key_exists((string) $estado, Solicitud::ESTADOS), fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('id_solicitud')
            ->paginate(15)
            ->withQueryString();

        return view('solicitudes.index', compact('solicitudes', 'estado'));
    }

    public function create()
    {
        Gate::authorize('create', Solicitud::class);

        return $this->formulario(new Solicitud(['prioridad' => 'media']));
    }

    public function store(SolicitudRequest $request)
    {
        $solicitud = $this->servicio->registrar($request->user(), $request->validated());

        return redirect()->route('solicitudes.show', $solicitud)->with('ok', 'Solicitud registrada.');
    }

    public function show(Solicitud $solicitud)
    {
        Gate::authorize('view', $solicitud);

        $solicitud->load(['solicitante', 'ambientes', 'servicios', 'evidencias', 'asignacionActiva.responsable']);

        $historial = $solicitud->seguimientos()->with('usuario')->orderBy('id_seguimiento')->get();

        $responsables = Gate::any(['asignar', 'reasignar'], $solicitud)
            ? Usuario::with('rol')
                ->where('estado', 'activo')
                ->whereHas('rol', fn ($q) => $q->whereIn('nombre_rol', ['TIC', 'Seguridad']))
                ->when($solicitud->asignacionActiva, fn ($q, $a) => $q->where('id_usuario', '!=', $a->id_usuario_atiende))
                ->orderBy('nombre')
                ->get()
            : collect();

        return view('solicitudes.show', compact('solicitud', 'historial', 'responsables'));
    }

    public function edit(Solicitud $solicitud)
    {
        Gate::authorize('update', $solicitud);

        return $this->formulario($solicitud);
    }

    public function update(SolicitudRequest $request, Solicitud $solicitud)
    {
        $this->servicio->modificar($solicitud, $request->validated());

        return redirect()->route('solicitudes.show', $solicitud)->with('ok', 'Solicitud actualizada.');
    }

    public function cancelar(Solicitud $solicitud)
    {
        $this->servicio->cancelar($solicitud);

        return back()->with('ok', 'Solicitud cancelada.');
    }

    private function formulario(Solicitud $solicitud)
    {
        $actuales = $solicitud->exists ? $solicitud->servicios->pluck('id_servicio')->all() : [];

        return view('solicitudes.form', [
            'solicitud' => $solicitud,
            'ambientes' => Ambiente::where('estado', 'disponible')->orderBy('numero')->get(),
            'servicios' => Servicio::where('estado', 'activo')->orWhereIn('id_servicio', $actuales)->orderBy('nombre_servicio')->get(),
            'seleccionados' => $actuales,
        ]);
    }
}
