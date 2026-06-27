<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TipoInvestigacion extends Model
{
    protected $table = "tipos_investigacion";

    protected $fillable = [
        'descripcion',
    ];
}
