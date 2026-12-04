<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->tieneRol('Administrador');
    }

    public function rules(): array
    {
        return [
            'nombre_servicio' => [
                'required', 'string', 'max:100',
                Rule::unique('servicio', 'nombre_servicio')->ignore($this->route('servicio')?->id_servicio, 'id_servicio'),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }
}
