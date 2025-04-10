<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LineaInvestigacion extends Model
{
    protected $table = "lineas_investigacion";

    protected $fillable = [
        'nombre', 'descripcion', 'activo',
    ];
}
