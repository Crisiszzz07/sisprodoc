<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InvestigacionPrincipalDocument extends Model
{
    protected $table = "investigacion_principal_document";

    protected $fillable = [
        'investigacion_id', 'nombrearchivo','rutaarchivo',
    ];
}
