<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $authPasswordName = 'contrasena';
    protected $rememberTokenName = '';

    protected $fillable = [
        'id_rol', 'nombre', 'apellido', 'documento', 'correo', 'telefono',
        'contrasena', 'estado', 'turno', 'es_tecnica', 'ficha', 'jornada',
    ];

    protected $hidden = ['contrasena'];

    protected function casts(): array
    {
        return ['contrasena' => 'hashed', 'es_tecnica' => 'boolean'];
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol?->nombre_rol, $roles, true);
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
