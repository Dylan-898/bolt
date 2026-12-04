<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServicioRequest;
use App\Models\Servicio;

/** CU-32: administrar el catálogo de servicios. No hay borrado físico. */
class ServicioController extends Controller
{
    public function index()
    {
        return view('servicios.index', ['servicios' => Servicio::orderBy('nombre_servicio')->paginate(15)]);
    }

    public function create()
    {
        return view('servicios.form', ['servicio' => new Servicio]);
    }

    public function store(ServicioRequest $request)
    {
        Servicio::create($request->validated() + ['estado' => 'activo']);

        return redirect()->route('servicios.index')->with('ok', 'Servicio creado.');
    }

    public function edit(Servicio $servicio)
    {
        return view('servicios.form', compact('servicio'));
    }

    public function update(ServicioRequest $request, Servicio $servicio)
    {
        $servicio->update($request->validated());

        return redirect()->route('servicios.index')->with('ok', 'Servicio actualizado.');
    }

    public function cambiarEstado(Servicio $servicio)
    {
        $servicio->update(['estado' => $servicio->estado === 'activo' ? 'inactivo' : 'activo']);

        return back()->with('ok', "Servicio {$servicio->estado}.");
    }
}
