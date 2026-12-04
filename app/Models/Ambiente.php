<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ambiente extends Model
{
    protected $table = 'ambiente';
    protected $primaryKey = 'id_ambiente';
    public $timestamps = false;
    protected $fillable = ['numero', 'nombre', 'ubicacion', 'capacidad', 'descripcion', 'estado'];
}
