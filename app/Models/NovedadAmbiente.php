<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NovedadAmbiente extends Model
{
    public const ESTADOS = ['pendiente' => 'Pendiente', 'en_atencion' => 'En atención', 'resuelta' => 'Resuelta'];

    protected $table = 'novedad_ambiente';
    protected $primaryKey = 'id_novedad';
    public $timestamps = false;
    protected $fillable = ['id_ambiente', 'id_usuario', 'fecha', 'descripcion', 'estado', 'solucion', 'fecha_cierre'];
    protected $casts = ['fecha' => 'datetime', 'fecha_cierre' => 'datetime'];

    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class, 'id_ambiente');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
