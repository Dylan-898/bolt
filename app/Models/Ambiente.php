<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ambiente extends Model
{
    protected $table = 'ambiente';
    protected $primaryKey = 'id_ambiente';
    public $timestamps = false;
    protected $fillable = ['numero', 'nombre', 'ubicacion', 'capacidad', 'descripcion', 'estado'];

    public function novedades()
    {
        return $this->hasMany(NovedadAmbiente::class, 'id_ambiente');
    }

    public function solicitudes()
    {
        return $this->belongsToMany(Solicitud::class, 'solicitud_ambiente', 'id_ambiente', 'id_solicitud');
    }

    /** CU-12: novedades sin resolver. */
    public function novedadesAbiertas()
    {
        return $this->novedades()->where('estado', '!=', 'resuelta');
    }

    /** CU-13: solicitudes (y por tanto asignaciones) aún en curso. */
    public function solicitudesAbiertas()
    {
        return $this->solicitudes()->whereNotIn('solicitud.estado', ['cerrada', 'cancelada']);
    }
}
