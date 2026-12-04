<?php

namespace App\Http\Controllers;

use App\Models\EvidenciaSolicitud;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/** CU-30: los archivos se guardan en disco privado y solo se descargan con permiso. */
class EvidenciaSolicitudController extends Controller
{
    public function store(Request $request, Solicitud $solicitud)
    {
        Gate::authorize('adjuntar', $solicitud);

        $request->validate([
            'archivos' => ['required', 'array', 'max:5'],
            'archivos.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        foreach ($request->file('archivos') as $archivo) {
            $solicitud->evidencias()->create([
                'ruta_archivo' => $archivo->store("evidencias/solicitudes/{$solicitud->id_solicitud}", 'local'),
                'fecha_carga' => now(),
            ]);
        }

        return back()->with('ok', 'Evidencias adjuntadas.');
    }

    public function show(Solicitud $solicitud, EvidenciaSolicitud $evidencia)
    {
        Gate::authorize('view', $solicitud);
        abort_unless((int) $evidencia->id_solicitud === (int) $solicitud->id_solicitud, 404);
        abort_unless(Storage::disk('local')->exists($evidencia->ruta_archivo), 404);

        return Storage::disk('local')->download($evidencia->ruta_archivo);
    }
}
