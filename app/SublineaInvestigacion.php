<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SublineaInvestigacion extends Model
{
    protected $table = "sublineas_investigacion";

    protected $fillable = [
        'nombre', 'descripcion', 'activo', 'linea_investigacion_id',
    ];

    /**
     * Una sublinea de investigación pertenece a una linea de investigación.
     */
    public function lineaInvestigacion()
    {
        return $this->belongsTo(LineaInvestigacion::class,
            'linea_investigacion_id',
            'id'
        );
    }
}
