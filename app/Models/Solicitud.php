<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    public const ESTADOS = [
        'registrada' => 'Registrada',
        'asignada' => 'Asignada',
        'en_atencion' => 'En atención',
        'cerrada' => 'Cerrada',
        'cancelada' => 'Cancelada',
    ];

    public const PRIORIDADES = ['baja' => 'Baja', 'media' => 'Media', 'alta' => 'Alta'];

    protected $table = 'solicitud';
    protected $primaryKey = 'id_solicitud';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario', 'fecha', 'descripcion', 'prioridad', 'estado',
        'calificacion', 'comentario_calificacion',
    ];

    protected $casts = ['fecha' => 'datetime', 'calificacion' => 'integer'];

    public function solicitante()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function ambientes()
    {
        return $this->belongsToMany(Ambiente::class, 'solicitud_ambiente', 'id_solicitud', 'id_ambiente');
    }

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'solicitud_servicio', 'id_solicitud', 'id_servicio');
    }

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class, 'id_solicitud');
    }

    public function asignacionActiva()
    {
        return $this->hasOne(Asignacion::class, 'id_solicitud')->where('estado_asignacion', 'activa');
    }

    public function evidencias()
    {
        return $this->hasMany(EvidenciaSolicitud::class, 'id_solicitud');
    }

    /** Observaciones y cambios de estado de todas las asignaciones. */
    public function seguimientos()
    {
        return $this->hasManyThrough(Seguimiento::class, Asignacion::class, 'id_solicitud', 'id_asignacion', 'id_solicitud', 'id_asignacion');
    }

    /** CU-25: cada rol ve solo lo que le corresponde. */
    public function scopeVisiblesPara(Builder $query, Usuario $usuario): Builder
    {
        if ($usuario->tieneRol('Administrador')) {
            return $query;
        }

        if ($usuario->tieneRol('TIC', 'Seguridad')) {
            return $query->whereHas('asignaciones', fn ($q) => $q
                ->where('id_usuario_atiende', $usuario->id_usuario)
                ->where('estado_asignacion', 'activa'));
        }

        return $query->where('id_usuario', $usuario->id_usuario);
    }

    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }
}
