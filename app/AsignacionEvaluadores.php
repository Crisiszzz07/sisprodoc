<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AsignacionEvaluadores extends Model
{
    protected $table = "investigacion_asignacion";

    protected $fillable = [
        'id_investigacion', 'id_user',
    ];
}
