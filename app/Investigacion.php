<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Investigacion extends Model
{
    protected $table = "investigacion";

    protected $fillable = [
        'titulo', 'tema_propuesto_id','tipo_investigacion_id', 'estado_id',
    ];

    public function componentes_investigacion(Investigacion $investigacion)
    {
        $latestcomponentes_investigacion_texto = DB::table('componente_texto')
                   ->select('componente_texto.id_componente_investigacion', DB::raw('MAX(componente_texto.created_at) as latestcomponentes_investigacion_texto_created_at'))
                   ->join('componentes_investigacion', 'componente_texto.id_componente_investigacion', '=', 'componentes_investigacion.id')
                   ->where('componentes_investigacion.id_investigacion', $investigacion->id)
                   ->groupBy('componente_texto.id_componente_investigacion');

        return DB::table('componente_texto')
            ->joinSub($latestcomponentes_investigacion_texto, 'latestcomponentes_investigacion_texto', function ($join) {
                $join->on('latestcomponentes_investigacion_texto.id_componente_investigacion', '=', 'componente_texto.id_componente_investigacion')
                    ->On('latestcomponentes_investigacion_texto.latestcomponentes_investigacion_texto_created_at', '=', 'componente_texto.created_at');
            })
            ->join('componentes_investigacion', 'componente_texto.id_componente_investigacion', '=', 'componentes_investigacion.id')
            ->join('investigacion', 'componentes_investigacion.id_investigacion', '=', 'investigacion.id')
            ->join('componentes', 'componentes_investigacion.id_componente', '=', 'componentes.id')
            ->where('investigacion.id', '=', $investigacion->id)
            ->orderBy('componentes.orden')
            ->select('componentes_investigacion.id','investigacion.titulo', 'componentes.descripcion','componente_texto.texto');
    }

    /**
     * Una propuesta de investigación puede pertenecer a varios usuarios.
     */
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(User::class,'investigacion_user',
            'id_investigacion',
            'id_user',
            'id',
            'id'
        )->withTimestamps();
    }

    public function tema_propuesto()
    {
        return $this->belongsTo('App\TemaPropuesto','tema_propuesto_id','id');
    }

    public function disponible()
    {
        $data= $this::select('investigacion_principal_document.rutaarchivo')
                ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                ->where('investigacion.id', '=', $this->id)
                ->get()            
                ->last();

        if(!is_null($data)){
            if(Storage::disk('local')->exists($data->rutaarchivo)){
                return true;            
            }
        }
        
        return false;        
    }

    public function descripcion_estado()
    {
        return $this::select('investigacion_estado.descripcion')
                ->join('investigacion_estado', 'investigacion.estado_id', '=', 'investigacion_estado.id')
                ->where('investigacion.id', '=', $this->id)
                ->get()->last()->descripcion;     
    }

    public function descripcion_tipo()
    {
        return $this::select('tipos_investigacion.descripcion')
                ->join('tipos_investigacion', 'investigacion.tipo_investigacion_id', '=', 'tipos_investigacion.id')
                ->where('investigacion.id', '=', $this->id)
                ->get()->last()->descripcion;     
    }

    public function validar_inscribir_propuesta(){
        $resultado = [true,''];
        $total_componentes = $this::select('componentes.id')
                            ->from('componentes')
                            ->get()->count();

        $componentes_investigacion = $this::select('componentes_investigacion.id_estado')
                ->from('componentes_investigacion')
                ->join('componentes','componentes_investigacion.id_componente','=','componentes.id')
                ->where('componentes_investigacion.id_investigacion','=',$this->id)
                ->get();

        if($componentes_investigacion->count()<$total_componentes)
        {
            $resultado = [false,'Existen componentes sin crear.'];
        }

        if($componentes_investigacion->where('id_estado','=',1)->count()>0)
        {
            $resultado = [false,'Existen componentes creados sin modificación. Actualice los componentes en estado Creado y vuelva a intentarlo.'];
        }

        if($componentes_investigacion->where('id_estado','=',6)->count()>0)
        {
            $resultado = [false,'Existen componentes pendientes por corregir. Actualice los componentes en estado Corregir y vuelva a intentarlo.'];
        }

        return $resultado;
    }

    public function validar_inscribir_anteproyecto(){
        $resultado = [true,''];

        return $resultado;
    }

    public function observaciones_investigacion(){
        return $this::select('investigacion_observacion.texto')
            ->from('investigacion_observacion')
            ->where('investigacion_observacion.id_investigacion','=',$this->id)
            ->get();
    }

    public function InvestigacionPerteneceAUsuario(Int $id_usuario){        
        return $this::select('investigacion_user.id')
                ->from('investigacion_user')
                ->where('investigacion_user.id_user', '=', $id_usuario)
                ->where('investigacion_user.id_investigacion','=', $this->id)
                ->get()->count()>0;  
    }

    public function EsTutorAsignadoAInvestigacion(Int $id_usuario){        
        return $this::select('investigacion_tutor.id')
                ->from('investigacion_tutor')
                ->where('investigacion_tutor.id_user', '=', $id_usuario)
                ->where('investigacion_tutor.id_investigacion','=', $this->id)
                ->get()->count()>0;  
    }

    public function TieneTutorAsignado(){        
        return $this::select('investigacion_tutor.id')
                ->from('investigacion_tutor')
                ->where('investigacion_tutor.id_investigacion','=', $this->id)
                ->get()->count()>0;  
    }

    public function PuedeAsociarEstudiantePorCantidad(){        
        $CantidadMaximaEstudiantes=0;
        $CantidadMaximaEstudiantes=\App\ParametrosSistema::where('codigo','maxestudianteinvestigacion')->pluck('valor')[0];

        return $this::select('investigacion_user.id')
                ->from('investigacion_user')
                ->where('investigacion_user.id_investigacion','=', $this->id)
                ->get()->count()<$CantidadMaximaEstudiantes;  
    }

    public function contieneArchivoRevision()
    {
        $data= $this::select('investigacion_revision.rutaarchivo')
                ->join('investigacion_revision', 'investigacion.id', '=', 'investigacion_revision.investigacion_id')
                ->where('investigacion.id', '=', $this->id)
                ->get()            
                ->last();

        if(!is_null($data)){
            if(Storage::disk('local')->exists($data->rutaarchivo)){
                return true;            
            }
        }
        
        return false;        
    }

    public function usuarios_pendientes_investigacion(){
        return $this::select('users.*')
            ->from('users')
            ->join('investigacion_user_asignacion','users.id','=','investigacion_user_asignacion.id_user')
            ->where('investigacion_user_asignacion.id_investigacion','=',$this->id)
            ->where('investigacion_user_asignacion.estado','=','PENDIENTE')
            ->get();
    }

    public function validar_rechazar_asignacion_propuesta(Int $id_usuario){
        $resultado = [true,''];

        $investigacion_asociada = $this::select('investigacion_user_asignacion.id')
                ->from('investigacion_user_asignacion')
                ->where('investigacion_user_asignacion.id_investigacion','=',$this->id)
                ->where('investigacion_user_asignacion.id_user','=',$id_usuario)
                ->where('investigacion_user_asignacion.estado','=','PENDIENTE')
                ->get();

        if($investigacion_asociada->count()<1)
        {
            $resultado = [false,'No tiene solicitudes pendientes de asignación a esta propuesta.'];
        }

        return $resultado;
    }

    public function validar_aceptar_asignacion_propuesta(Int $id_usuario){
        $resultado = [true,''];

        $investigacion_asociada = $this::select('investigacion_user_asignacion.id')
                ->from('investigacion_user_asignacion')
                ->where('investigacion_user_asignacion.id_investigacion','=',$this->id)
                ->where('investigacion_user_asignacion.id_user','=',$id_usuario)
                ->where('investigacion_user_asignacion.estado','=','PENDIENTE')
                ->get();

        if($investigacion_asociada->count()<1)
        {
            $resultado = [false,'No tiene solicitudes pendientes de asignación a esta propuesta.'];
        }

        return $resultado;
    }

    public function tutores_asignados(){
        return $this::select('users.*')
            ->from('users')
            ->join('investigacion_tutor','users.id','=','investigacion_tutor.id_user')
            ->where('investigacion_tutor.id_investigacion','=',$this->id)
            ->get();
    }

    public function autorizacion_generada()
    {
        $data= $this::select('archivo_investigacion_autorizacion.rutaarchivo')
                ->join('archivo_investigacion_autorizacion', 'investigacion.id', '=', 'archivo_investigacion_autorizacion.investigacion_id')
                ->where('investigacion.id', '=', $this->id)
                ->get()            
                ->last();

        if(!is_null($data)){
            return true;      
        }
        
        return false;        
    }

    public function autorizacion_disponible()
    {
        $data= $this::select('archivo_investigacion_autorizacion.rutaarchivo')
                ->join('archivo_investigacion_autorizacion', 'investigacion.id', '=', 'archivo_investigacion_autorizacion.investigacion_id')
                ->where('investigacion.id', '=', $this->id)
                ->get()            
                ->last();

        if(!is_null($data)){
            if(Storage::disk('local')->exists($data->rutaarchivo)){
                return true;            
            }
        }
        
        return false;        
    }

    public function EsJuradoAsignadoAInvestigacion(Int $id_usuario){        
        return $this::select('investigacion_jurado.id')
                ->from('investigacion_jurado')
                ->where('investigacion_jurado.id_user', '=', $id_usuario)
                ->where('investigacion_jurado.id_investigacion','=', $this->id)
                ->get()->count()>0;  
    }

    public function tieneTutorPendienteEvaluar(Int $id_usuario)
    {
        $data= $this::select('investigacion_tutor.id')
                ->join('investigacion_tutor', 'investigacion.id', '=', 'investigacion_tutor.id_investigacion')
                ->where('investigacion.id', '=', $this->id)
                ->where('investigacion_tutor.id_user', '=', $id_usuario)
                ->where('investigacion_tutor.estado_id', '!=', 10)
                ->where('investigacion_tutor.estado_id', '!=', 5)
                ->get()            
                ->last();

        if(!is_null($data)){
            return true; 
        }
        
        return false;        
    }

    public function tieneJuradoPendienteEvaluar(Int $id_usuario)
    {
        $data= $this::select('investigacion_jurado.estado_id')
                ->from('investigacion') 
                ->join('investigacion_jurado', 'investigacion.id', '=', 'investigacion_jurado.id_investigacion')
                ->where('investigacion.id', '=', $this->id)
                ->where('investigacion_jurado.id_user', '=', $id_usuario)
                ->where('investigacion_jurado.estado_id', '!=', 10)
                ->get()            
                ->last();

        if(!is_null($data)){
            return true; 
        }
        
        return false;        
    }
}
