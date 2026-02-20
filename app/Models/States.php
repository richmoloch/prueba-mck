<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class States extends Model
{
    protected $fillable = ['clave_agee', 'nombre_agee', 'abreviacion', 'poblacion', 'poblacion_masculina', 'poblacion_femenina', 'viviendas_habitadas'];
}
