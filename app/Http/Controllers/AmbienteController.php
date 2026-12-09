<?php

namespace App\Http\Controllers;

use App\Http\Requests\AmbienteRequest;
use App\Models\Ambiente;
use Illuminate\Http\Request;

/** CU-08 a CU-13, CU-20: gestión de ambientes. No hay borrado físico. */
class AmbienteController extends Controller
{
    /** Consulta con filtros por ubicación, capacidad mínima y estado (CU-11, CU-20). */
    private function filtrar(Request $request)
    {
        return Ambiente::query()
            ->when($request->filled('ubicacion'), fn ($q) => $q->where('ubicacion', 'like', '%'.$request->ubicacion.'%'))
            ->when($request->filled('capacidad'), fn ($q) => $q->where('capacidad', '>=', (int) $request->capacidad))
            ->when(in_array($request->estado, ['disponible', 'inactivo'], true), fn ($q) => $q->where('estado', $request->estado))
            ->orderBy('numero');
    }

    public function index(Request $request)
    {
        return view('ambientes.index', [
            'ambientes' => $this->filtrar($request)->paginate(15)->withQueryString(),
            'filtros' => $request->only('ubicacion', 'capacidad', 'estado'),
        ]);
    }

    public function show(Ambiente $ambiente)
    {
        return view('ambientes.show', [
            'ambiente' => $ambiente,
            'novedades' => $ambiente->novedades()->with('usuario')->latest('fecha')->get(),
            'solicitudesAbiertas' => $ambiente->solicitudesAbiertas()->get(),
        ]);
    }

    public function create()
    {
        return view('ambientes.form', ['ambiente' => new Ambiente]);
    }

    public function store(AmbienteRequest $request)
    {
        Ambiente::create($request->validated() + ['estado' => 'disponible']);

        return redirect()->route('ambientes.index')->with('ok', 'Ambiente creado.');
    }

    public function edit(Ambiente $ambiente)
    {
        return view('ambientes.form', compact('ambiente'));
    }

    public function update(AmbienteRequest $request, Ambiente $ambiente)
    {
        $ambiente->update($request->validated());

        return redirect()->route('ambientes.index')->with('ok', 'Ambiente actualizado.');
    }

    /** CU-12 activar / CU-13 desactivar. */
    public function cambiarEstado(Ambiente $ambiente)
    {
        if ($ambiente->estado === 'disponible') {
            $abiertas = $ambiente->solicitudesAbiertas()->pluck('solicitud.id_solicitud');
            if ($abiertas->isNotEmpty()) {
                return back()->withErrors('No se puede desactivar: hay solicitudes en curso en este ambiente (#'.$abiertas->implode(', #').'). Ciérrelas o cancélelas primero.');
            }
            $ambiente->update(['estado' => 'inactivo']);
        } else {
            $abiertas = $ambiente->novedadesAbiertas()->pluck('id_novedad');
            if ($abiertas->isNotEmpty()) {
                return back()->withErrors('No se puede activar: hay novedades sin resolver (#'.$abiertas->implode(', #').'). Ciérrelas desde el módulo de Novedades.');
            }
            $ambiente->update(['estado' => 'disponible']);
        }

        return back()->with('ok', "Ambiente {$ambiente->estado}.");
    }

    /** CU-18: reporte de un ambiente con sus novedades (HTML imprimible o CSV). */
    public function reporte(Request $request, Ambiente $ambiente)
    {
        $novedades = $ambiente->novedades()->with('usuario')->latest('fecha')->get();

        if ($request->query('formato') === 'csv') {
            return $this->csv("ambiente-{$ambiente->numero}.csv",
                ['Ambiente', 'Fecha', 'Reportó', 'Estado novedad', 'Descripción'],
                $novedades->map(fn ($n) => [
                    $ambiente->numero.' - '.$ambiente->nombre,
                    $n->fecha?->format('Y-m-d H:i'),
                    $n->usuario?->nombre_completo,
                    $n->estado,
                    $n->descripcion,
                ]));
        }

        return view('ambientes.reporte', compact('ambiente', 'novedades'));
    }

    /** Reporte general de ambientes con los mismos filtros del catálogo. */
    public function reporteGeneral(Request $request)
    {
        $ambientes = $this->filtrar($request)
            ->withCount(['novedades', 'novedadesAbiertas'])
            ->get();

        if ($request->query('formato') === 'csv') {
            return $this->csv('reporte-ambientes.csv',
                ['Número', 'Nombre', 'Ubicación', 'Capacidad', 'Estado', 'Novedades', 'Novedades abiertas'],
                $ambientes->map(fn ($a) => [$a->numero, $a->nombre, $a->ubicacion, $a->capacidad, $a->estado, $a->novedades_count, $a->novedades_abiertas_count]));
        }

        return view('ambientes.reporte-general', ['ambientes' => $ambientes, 'filtros' => $request->only('ubicacion', 'capacidad', 'estado')]);
    }

    private function csv(string $nombre, array $cabecera, $filas)
    {
        return response()->streamDownload(function () use ($cabecera, $filas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM para Excel
            fputcsv($out, $cabecera, ';');
            foreach ($filas as $fila) {
                fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'".$v : $v, $fila), ';');
            }
            fclose($out);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
