<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvidenciaSolicitud extends Model
{
    protected $table = 'evidencia_solicitud';
    protected $primaryKey = 'id_evidencia';
    public $timestamps = false;
    protected $fillable = ['id_solicitud', 'ruta_archivo', 'fecha_carga'];

    protected $casts = ['fecha_carga' => 'datetime'];
}
