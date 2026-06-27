<?php

namespace App\Http\Controllers\ConsultasInformes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Investigacion;

class SeguimientoProcesosController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    
    public function index(){
        $opcion='seguimiento de procesos';

        $data = request()->validate([
            'nombre_trabajo_grado' => '',
            'tipo_investigcacion' => '',
            'estado' => '', 
            'autor' => '', 
            'asesor'=>'', 
            'jurado'=>'', 
            'area'=>'', 
        ]);

        if(!request()->has('nombre_trabajo_grado')){
            $data['nombre_trabajo_grado']='';
        }
        if(!request()->has('tipo_investigcacion')){
            $data['tipo_investigcacion']='';
        }
        if(!request()->has('estado')){
            $data['estado']='';
        }
        if(!request()->has('autor')){
            $data['autor']='';
        }
        if(!request()->has('asesor')){
            $data['asesor']='';
        }
        if(!request()->has('jurado')){
            $data['jurado']='';
        }
        if(!request()->has('area')){
            $data['area']='';
        }

        $investigaciones = Investigacion::select('investigacion.id', 'investigacion.titulo')
                ->join('tipos_investigacion','investigacion.tipo_investigacion_id','=', 'tipos_investigacion.id')
                ->join('investigacion_estado','investigacion.estado_id','=', 'investigacion_estado.id')
                ->leftjoin('investigacion_user','investigacion.id','=', 'investigacion_user.id_investigacion')
                ->leftjoin('users as autor','investigacion_user.id_user','=', 'autor.id')
                ->leftjoin('investigacion_tutor','investigacion.id','=', 'investigacion_tutor.id_investigacion')
                ->leftjoin('users as tutor','investigacion_tutor.id_user','=', 'tutor.id')
                ->leftjoin('investigacion_jurado','investigacion.id','=', 'investigacion_jurado.id_investigacion')
                ->leftjoin('users as jurado','investigacion_jurado.id_user','=', 'jurado.id')
                ->leftjoin('temas_propuestos','investigacion.tema_propuesto_id','=', 'temas_propuestos.id')
                ->leftjoin('campos_investigacion','temas_propuestos.campo_investigacion_id','=', 'campos_investigacion.id')
                ->Where(function($query) use($data){
                    $query->where('investigacion.titulo','like','%'.$data['nombre_trabajo_grado'].'%');
                })
                ->Where(function($query) use($data){
                    $query->where('tipos_investigacion.descripcion','like','%'.$data['tipo_investigcacion'].'%');
                })
                ->Where(function($query) use($data){
                    $query->where('investigacion_estado.descripcion','like','%'.$data['estado'].'%');
                })
                ->Where(function($query) use($data){
                    $query->orwhere('autor.name','like','%'.$data['autor'].'%');
                    $query->orWhereNull('autor.name');
                })
                ->Where(function($query) use($data){
                    $query->orwhere('tutor.name','like','%'.$data['asesor'].'%');
                    $query->orWhereNull('tutor.name');
                })
                ->Where(function($query) use($data){
                    $query->orwhere('jurado.name','like','%'.$data['jurado'].'%');
                    $query->orWhereNull('jurado.name');
                })
                ->Where(function($query) use($data){
                    $query->where('campos_investigacion.nombre','like','%'.$data['area'].'%');
                })
                ->groupBy('investigacion.id','investigacion.titulo')
                ->orderBy('investigacion.tipo_investigacion_id')
                ->paginate(10);

        return view('ConsultasInformes.SeguimientoProcesos.index',compact('opcion','investigaciones','data'));
    }

    public function show(Investigacion $investigacion)
    {
        $opcion='investigación';

        $investigacion_tutores = \App\User::select('users.*','investigacion_estado.descripcion as descripcion_estado')
                ->join('investigacion_tutor', 'users.id', '=', 'investigacion_tutor.id_user')
                ->join('investigacion', 'investigacion_tutor.id_investigacion', '=', 'investigacion.id')
                ->join('investigacion_estado', 'investigacion_tutor.estado_id', '=', 'investigacion_estado.id')
                ->where('investigacion.id', '=', $investigacion->id)
                ->distinct()
                ->get();

        $investigacion_jurados = \App\User::select('users.*','investigacion_estado.descripcion as descripcion_estado')
                ->join('investigacion_jurado', 'users.id', '=', 'investigacion_jurado.id_user')
                ->join('investigacion', 'investigacion_jurado.id_investigacion', '=', 'investigacion.id')
                ->join('investigacion_estado', 'investigacion_jurado.estado_id', '=', 'investigacion_estado.id')
                ->where('investigacion.id', '=', $investigacion->id)
                ->distinct()
                ->get();
                
        return view('ConsultasInformes.SeguimientoProcesos.show', compact('opcion','investigacion','investigacion_tutores','investigacion_jurados'));
    }

    public function download(Investigacion $investigacion)
    {
        if($investigacion->tipo_investigacion_id==1){
            $componentes_investigacion = $investigacion->componentes_investigacion($investigacion)->get();
            $usuarios = $investigacion->usuarios()->get();
            $tema_propuesto= $investigacion->tema_propuesto()->get();
            $parametros_sistema = \App\ParametrosSistema::get();
            $propuesta_investigacion = $investigacion;

            $pdf = \PDF::loadView('PlantillaPdf.propuestainvestigacion', compact('propuesta_investigacion','componentes_investigacion', 'usuarios','tema_propuesto','parametros_sistema'));

            return $pdf->stream($investigacion->titulo.'.pdf');
        }

        if($investigacion->tipo_investigacion_id==2 || $investigacion->tipo_investigacion_id==3){
            $investigacion_principal_document = $investigacion::select('investigacion_principal_document.rutaarchivo','investigacion_principal_document.nombrearchivo')
                    ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                    ->where('investigacion.id', '=', $investigacion->id)
                    ->get()            
                    ->last();

            if (is_null($investigacion_principal_document)) {   
                return redirect('/')->with('InfoMessage', 'Documento no cargado.');     
            }

            if(Storage::disk('local')->exists($investigacion_principal_document->rutaarchivo)){
                return Storage::response($investigacion_principal_document->rutaarchivo, $investigacion_principal_document->nombrearchivo);            
            }else{
                return redirect('/')->with('InfoMessage', 'Documento no encontrado.');            
            }
        }
    }

    public function downloadautorizacion(Investigacion $investigacion)
    {
        $archivo_investigacion_autorizacion = $investigacion::select('archivo_investigacion_autorizacion.rutaarchivo','archivo_investigacion_autorizacion.nombrearchivo')
                ->join('archivo_investigacion_autorizacion', 'investigacion.id', '=', 'archivo_investigacion_autorizacion.investigacion_id')
                ->where('investigacion.id', '=', $investigacion->id)
                ->get()            
                ->last();

        if (is_null($archivo_investigacion_autorizacion)) {   
            return redirect('/')->with('InfoMessage', 'Documento no cargado.');     
        }

        if(Storage::disk('local')->exists($archivo_investigacion_autorizacion->rutaarchivo)){
            return Storage::response($archivo_investigacion_autorizacion->rutaarchivo, $archivo_investigacion_autorizacion->nombrearchivo);            
        }else{
            return redirect('/')->with('InfoMessage', 'Documento no encontrado.');            
        }
    }
}
