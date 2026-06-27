<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ParametrosSistema extends Model
{
    protected $table = "parametros_sistema";

    protected $fillable = [
        'codigo', 'descripcionparametro', 'valor', 'tipo', 'validacion','descripcionvalor', 'visible',
    ];
}
