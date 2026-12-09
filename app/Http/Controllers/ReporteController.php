<?php

namespace App\Http\Controllers;

use App\Models\NovedadAmbiente;
use App\Models\Seguimiento;
use App\Models\Solicitud;
use Illuminate\Http\Request;

/** CU-41: reporte general de gestión por periodo (solo Administrador). */
class ReporteController extends Controller
{
    public function general(Request $request)
    {
        $datos = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);
        $desde = ($datos['desde'] ?? null) ? $datos['desde'].' 00:00:00' : now()->startOfMonth()->toDateTimeString();
        $hasta = ($datos['hasta'] ?? null) ? $datos['hasta'].' 23:59:59' : now()->endOfDay()->toDateTimeString();

        $solicitudes = Solicitud::whereBetween('fecha', [$desde, $hasta])->get();
        $novedades = NovedadAmbiente::with('ambiente')->whereBetween('fecha', [$desde, $hasta])->get();

        $porEstado = $solicitudes->groupBy('estado')->map->count();
        $horas = $solicitudes->where('estado', 'cerrada')->map(function ($s) {
            $cierre = Seguimiento::where('estado_nuevo', 'cerrada')
                ->whereIn('id_asignacion', $s->asignaciones()->pluck('id_asignacion'))->latest('fecha')->first();

            return $cierre ? $s->fecha->diffInMinutes($cierre->fecha) / 60 : null;
        })->filter(fn ($h) => $h !== null);

        $topAmbientes = $novedades->groupBy('id_ambiente')
            ->map(fn ($g) => ['ambiente' => $g->first()->ambiente, 'total' => $g->count()])
            ->sortByDesc('total')->take(10)->values();

        $vacio = $solicitudes->isEmpty() && $novedades->isEmpty();
        $resumen = [
            'estados' => Solicitud::ESTADOS,
            'porEstado' => $porEstado,
            'promedioHoras' => $horas->isEmpty() ? null : round($horas->avg(), 1),
            'topAmbientes' => $topAmbientes,
            'totalSolicitudes' => $solicitudes->count(),
            'totalNovedades' => $novedades->count(),
        ];

        if ($request->query('formato') === 'csv' && ! $vacio) {
            return response()->streamDownload(function () use ($resumen, $desde, $hasta) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, ['Periodo', $desde, $hasta], ';');
                fputcsv($out, [], ';');
                fputcsv($out, ['Estado de solicitud', 'Total'], ';');
                foreach ($resumen['estados'] as $k => $texto) {
                    fputcsv($out, [$texto, $resumen['porEstado'][$k] ?? 0], ';');
                }
                fputcsv($out, ['Tiempo promedio de atención (h)', $resumen['promedioHoras'] ?? 'N/D'], ';');
                fputcsv($out, [], ';');
                fputcsv($out, ['Ambiente', 'Novedades'], ';');
                foreach ($resumen['topAmbientes'] as $f) {
                    fputcsv($out, [$f['ambiente']->numero.' - '.$f['ambiente']->nombre, $f['total']], ';');
                }
                fclose($out);
            }, 'reporte-general.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        return view('reportes.general', $resumen + [
            'desde' => substr($desde, 0, 10), 'hasta' => substr($hasta, 0, 10), 'vacio' => $vacio,
        ]);
    }
}
