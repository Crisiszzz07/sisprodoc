<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HistoricoInvestigacion extends Model
{
    protected $table = "historico_investigacion";

    protected $fillable = [
        'anno', 'periodo', 'area', 'empresa', 'nombre_trabajo_grado', 'autores', 'asesor_metodologico', 'asesor_disciplinar', 'jurado', 'cita', 'tipo_investigacion_id',
    ];

    /**
     * Una Investigacion es de un tipo de investigación.
     */
    public function tipoInvestigacion()
    {
        return $this->belongsTo(TipoInvestigacion::class,
            'tipo_investigacion_id',
            'id'
        );
    }

    public function archivoPrincipalDisponible()
    {
        $data= $this::select('archivo_historico_investigacion_principal.rutaarchivo','archivo_historico_investigacion_principal.nombrearchivo')
                ->from('archivo_historico_investigacion_principal')
                ->where('archivo_historico_investigacion_principal.historico_id', '=', $this->id)
                ->get()            
                ->last();

        if(!is_null($data)){
            if(Storage::disk('local')->exists($data->rutaarchivo)){
                return true;            
            }
        }
        
        return false;        
    }

    public function nombreArchivoPrincipal()
    {
        return $this::select('archivo_historico_investigacion_principal.nombrearchivo')
                ->from('archivo_historico_investigacion_principal')
                ->where('archivo_historico_investigacion_principal.historico_id', '=', $this->id)
                ->get()->last()->nombrearchivo;     
    }

    public function archivosAdicionales()
    {
        $historico_adicionales = $this::select('archivo_historico_investigacion_adicional.id','archivo_historico_investigacion_adicional.nombrearchivo','archivo_historico_investigacion_adicional.rutaarchivo')
                ->from('archivo_historico_investigacion_adicional')
                ->where('archivo_historico_investigacion_adicional.historico_id', '=', $this->id);     

        $historico_certificados = $this::select('archivo_historico_investigacion_certificado.id','archivo_historico_investigacion_certificado.nombrearchivo','archivo_historico_investigacion_certificado.rutaarchivo')
                ->from('archivo_historico_investigacion_certificado')
                ->where('archivo_historico_investigacion_certificado.historico_id', '=', $this->id);  

        return $historico_certificados->union($historico_adicionales)
            ->get();   
    }
}
