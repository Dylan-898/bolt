<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AmbienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->tieneRol('Administrador');
    }

    public function rules(): array
    {
        return [
            'numero' => ['required', 'string', 'max:20',
                Rule::unique('ambiente', 'numero')->ignore($this->route('ambiente')?->id_ambiente, 'id_ambiente')],
            'nombre' => ['required', 'string', 'max:100'],
            'ubicacion' => ['required', 'string', 'max:150'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:65535'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['numero.unique' => 'Ya existe un ambiente con ese número.'];
    }
}
