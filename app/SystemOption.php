<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SystemOption extends Model
{
    protected $table = "system_options";

    protected $fillable = [
        'model',
    ];
}
