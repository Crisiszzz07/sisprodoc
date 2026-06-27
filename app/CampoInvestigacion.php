<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CampoInvestigacion extends Model
{
    protected $table = "campos_investigacion";

    protected $fillable = [
        'nombre', 'descripcion', 'activo', 'sublinea_investigacion_id',
    ];

    /**
     * Una sublinea de investigación pertenece a una linea de investigación.
     */
    public function sublineaInvestigacion()
    {
        return $this->belongsTo(SublineaInvestigacion::class,
            'sublinea_investigacion_id',
            'id'
        );
    }
}
