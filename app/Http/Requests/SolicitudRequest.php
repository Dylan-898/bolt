<?php

namespace App\Http\Requests;

use App\Models\Solicitud;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        $solicitud = $this->route('solicitud');

        return $solicitud
            ? $this->user()->can('update', $solicitud)
            : $this->user()->can('create', Solicitud::class);
    }

    public function rules(): array
    {
        // Al editar se aceptan los servicios que ya tenía, aunque luego se desactivaran.
        $actuales = $this->route('solicitud')?->servicios->pluck('id_servicio')->all() ?? [];

        return [
            'id_ambiente' => ['required', 'integer', Rule::exists('ambiente', 'id_ambiente')->where('estado', 'disponible')],
            'servicios' => ['required', 'array', 'min:1'],
            'servicios.*' => [
                'integer', 'distinct',
                Rule::exists('servicio', 'id_servicio')->where(fn ($q) => $q->where(
                    fn ($w) => $w->where('estado', 'activo')->orWhereIn('id_servicio', $actuales)
                )),
            ],
            'prioridad' => ['required', Rule::in(array_keys(Solicitud::PRIORIDADES))],
            'descripcion' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }
}
