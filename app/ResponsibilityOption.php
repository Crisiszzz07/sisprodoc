<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResponsibilityOption extends Model
{
    protected $table = "responsibility_option";

    protected $fillable = [
        'id_responsibility','id_option',
    ];
}
