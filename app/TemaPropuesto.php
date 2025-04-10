<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TemaPropuesto extends Model
{
    protected $table = "temas_propuestos";

    protected $fillable = [
        'nombre', 'descripcion', 'activo','campo_investigacion_id',
    ];

    /**
     * Un tema puede tener muchos responsables.
     */
    public function responsables(): BelongsToMany
    {
        return $this->belongsToMany(User::class,'tema_propuesto_user',
            'tema_propuesto_id',
            'user_id',
            'id',
            'id'
        )->withTimestamps();
    }

    /**
     * Un tema pertenece a un campo de investigación.
     */
    public function campoInvestigacion()
    {
        return $this->belongsTo('App\CampoInvestigacion');
    }

    public static function validarTutorActivo(Int $id_tema){  
        return static::select('tema_propuesto_user.id')
                ->from('tema_propuesto_user')
                ->join('users','tema_propuesto_user.user_id','=','users.id')
                ->where('tema_propuesto_user.tema_propuesto_id', '=', $id_tema)
                ->where('users.activo','=', 1)
                ->get()->count()>0; 
    }
}
