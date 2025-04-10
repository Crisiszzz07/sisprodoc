<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResponsibilityUser extends Model
{
    protected $table = "responsibility_user";

    protected $fillable = [
        'id_responsibility','id_user',
    ];
}
