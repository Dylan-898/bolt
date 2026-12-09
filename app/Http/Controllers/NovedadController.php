<?php

namespace App\Http\Controllers;

use App\Models\Ambiente;
use App\Models\Notificacion;
use App\Models\NovedadAmbiente;
use App\Models\Usuario;
use Illuminate\Http\Request;

/** CU-14 a CU-17 y CU-21: gestión de novedades de ambientes. */
class NovedadController extends Controller
{
    /** CU-16/17: el Instructor ve solo las suyas; los demás roles ven todas. */
    public function index(Request $request)
    {
        $usuario = $request->user();
        $estado = $request->query('estado');

        $novedades = NovedadAmbiente::with(['ambiente', 'usuario'])
            ->when($usuario->tieneRol('Instructor'), fn ($q) => $q->where('id_usuario', $usuario->id_usuario))
            ->when(array_key_exists((string) $estado, NovedadAmbiente::ESTADOS), fn ($q) => $q->where('estado', $estado))
            ->latest('fecha')
            ->paginate(15)->withQueryString();

        return view('novedades.index', compact('novedades', 'estado'));
    }

    public function create(Request $request)
    {
        return view('novedades.create', [
            'ambientes' => Ambiente::orderBy('numero')->get(),
            'seleccionado' => $request->query('ambiente'),
        ]);
    }

    /** CU-15: se registra "Pendiente" y se notifica a los administradores. */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_ambiente' => ['required', 'integer', 'exists:ambiente,id_ambiente'],
            'descripcion' => ['required', 'string', 'max:2000'],
        ]);

        $novedad = NovedadAmbiente::create($datos + [
            'id_usuario' => $request->user()->id_usuario,
            'fecha' => now(),
            'estado' => 'pendiente',
        ]);

        $ambiente = Ambiente::find($datos['id_ambiente']);
        $this->notificar(
            Usuario::whereHas('rol', fn ($q) => $q->where('nombre_rol', 'Administrador'))->pluck('id_usuario'),
            "Nueva novedad #{$novedad->id_novedad} en el ambiente {$ambiente->numero}.",
        );

        return redirect()->route('novedades.index')->with('ok', 'Novedad registrada.');
    }

    public function atender(NovedadAmbiente $novedad)
    {
        if ($novedad->estado !== 'pendiente') {
            return back()->withErrors('Solo una novedad pendiente puede pasar a "En atención".');
        }
        $novedad->update(['estado' => 'en_atencion']);

        return back()->with('ok', 'Novedad en atención.');
    }

    /** CU-21: cierre con descripción de la solución obligatoria. */
    public function cerrar(Request $request, NovedadAmbiente $novedad)
    {
        $datos = $request->validate(['solucion' => ['required', 'string', 'max:2000']],
            ['solucion.required' => 'Debe describir la solución aplicada.']);

        if ($novedad->estado === 'resuelta') {
            return back()->withErrors('La novedad ya está resuelta.');
        }

        $novedad->update(['estado' => 'resuelta', 'solucion' => $datos['solucion'], 'fecha_cierre' => now()]);
        $this->notificar([$novedad->id_usuario], "Su novedad #{$novedad->id_novedad} fue resuelta.");

        return back()->with('ok', 'Novedad cerrada.');
    }

    private function notificar($idsUsuario, string $mensaje): void
    {
        foreach ($idsUsuario as $id) {
            Notificacion::create([
                'id_usuario' => $id, 'id_solicitud' => null, 'fecha' => now(),
                'mensaje' => $mensaje, 'estado' => 'no_leida', 'tipo' => 'novedad',
            ]);
        }
    }
}
