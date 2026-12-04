<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificacion';
    protected $primaryKey = 'id_notificacion';
    public $timestamps = false;
    protected $fillable = ['id_usuario', 'id_solicitud', 'fecha', 'mensaje', 'estado', 'tipo'];
}
