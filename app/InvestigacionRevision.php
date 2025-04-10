<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InvestigacionRevision extends Model
{
    protected $table = "investigacion_revision";

    protected $fillable = [
        'investigacion_id', 'nombrearchivo','rutaarchivo',
    ];
}
