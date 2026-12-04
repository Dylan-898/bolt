<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    protected $table = 'asignacion';
    protected $primaryKey = 'id_asignacion';
    public $timestamps = false;
    protected $fillable = ['id_solicitud', 'id_usuario_asigna', 'id_usuario_atiende', 'fecha_asignacion', 'estado_asignacion'];

    protected $casts = ['fecha_asignacion' => 'datetime'];

    public function responsable()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario_atiende');
    }

    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class, 'id_asignacion');
    }
}
