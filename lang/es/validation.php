<?php

return [
    'array' => 'El campo :attribute no es válido.',
    'between' => ['numeric' => 'El campo :attribute debe estar entre :min y :max.'],
    'distinct' => 'El campo :attribute está repetido.',
    'email' => 'Ingrese un correo válido.',
    'exists' => 'El valor elegido en :attribute no está disponible.',
    'file' => 'El campo :attribute debe ser un archivo.',
    'in' => 'El valor elegido en :attribute no es válido.',
    'integer' => 'El campo :attribute no es válido.',
    'max' => [
        'array' => 'El campo :attribute admite máximo :max elementos.',
        'file' => 'El archivo supera los :max KB.',
        'string' => 'El campo :attribute admite máximo :max caracteres.',
    ],
    'mimes' => 'Formato no permitido. Use: :values.',
    'min' => [
        'array' => 'Seleccione al menos :min en :attribute.',
        'string' => 'El campo :attribute requiere mínimo :min caracteres.',
    ],
    'not_in' => 'El valor elegido en :attribute no es válido.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Ya existe un registro con ese :attribute.',
    'uploaded' => 'No se pudo cargar el archivo.',

    'attributes' => [
        'email' => 'correo', 'password' => 'contraseña', 'nombre_servicio' => 'nombre',
        'descripcion' => 'descripción', 'id_ambiente' => 'ambiente', 'servicios' => 'servicio',
        'id_responsable' => 'responsable', 'comentario' => 'observación', 'solucion' => 'solución',
        'calificacion' => 'calificación', 'archivos' => 'archivos',
    ],
];
