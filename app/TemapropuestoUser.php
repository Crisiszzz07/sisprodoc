<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TemapropuestoUser extends Model
{
    protected $table = "tema_propuesto_user";

    protected $fillable = [
        'id_tema_propuesto', 'id_user', 
    ];

    /**
     * Un tema puede tener muchos responsables.
     */
    public function responsables(): BelongsToMany
    {
        return $this->belongsToMany(
            config('user.models.user'),
            config('user.table_names.tema_propuesto_user'),
            'id_user',
            'id_tema_propuesto'
        );
    }
}
