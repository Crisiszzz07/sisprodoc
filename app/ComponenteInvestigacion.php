<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ComponenteInvestigacion extends Model
{
    protected $table = "componentes_investigacion";

    protected $fillable = [
        'id_investigacion', 'id_componente', 'id_estado',
    ];

    public function textoComponente(){
        
		return $this::select('componente_texto.texto')
	        ->from('componente_texto')
	        ->where('componente_texto.id_componente_investigacion', '=', $this->id)
	        ->get();   
    }

    public function descripcion_componente(){
        
        return $this::select('componentes.descripcion')
            ->from('componentes')
            ->where('componentes.id', '=', $this->id_componente)
            ->get()->last()->descripcion;   
    }

    public function descripcion_estado()
    {
        return $this::select('componente_estado.descripcion')
                ->join('componente_estado', 'componentes_investigacion.id_estado', '=', 'componente_estado.id')
                ->where('componentes_investigacion.id', '=', $this->id)
                ->get()->last()->descripcion;     
    }

    public function observaciones_componente(){
        return $this::select('componentes_observacion.texto')
            ->from('componentes_observacion')
            ->where('componentes_observacion.id_componente_investigacion','=',$this->id)
            ->get();
    }
      
}
