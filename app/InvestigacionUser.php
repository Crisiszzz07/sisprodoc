<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InvestigacionUser extends Model
{
    protected $table = "investigacion_user";

    protected $fillable = [
        'id_investigacion', 'id_user', 
    ];
}
