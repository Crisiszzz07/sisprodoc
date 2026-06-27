<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Investigacion;
use App\User;

class AsociarEstudiantePropuestaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    
    public function index(){
    	$opcion='asociar estudiantes a propuesta';
        $propuestas_investigacion = Investigacion::
            Where(function($query) {
                $query->orwhere('estado_id','=', 1)
                      ->orwhere('estado_id','=', 2)
                      ->orwhere('estado_id','=', 7);
            })
            ->where('tipo_investigacion_id', '=', 1)
        	->paginate(10);

    	return view('Procesos.AsociarEstudiantePropuesta.index',compact('opcion','propuestas_investigacion'));
    }

    public function edit(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->PuedeAsociarEstudiantePorCantidad()){
            return back()->with('InfoMessage', 'Se ha asociado la cantidad máxima de estudiantes permitida.');
        }

        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 7);
            })
            ->where('tipo_investigacion_id', '=', 1)
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe asociar estudiantes a propuestas con el estado actual.');
        }

        $opcion='Asociar estudiante a propuesta';
        $usuarios = User::select('users.*')
                ->join('responsibility_user', 'users.id', '=', 'responsibility_user.id_user')
                ->leftJoin('investigacion_user', 'users.id', '=', 'investigacion_user.id_user')
                ->where('responsibility_user.id_responsibility', '=', 3)
                ->where('investigacion_user.id_investigacion', '<>', $propuesta_investigacion->id)
                ->distinct()
                ->get();


        return view('Procesos.AsociarEstudiantePropuesta.edit',  compact('opcion','propuesta_investigacion','usuarios'));
    }

    public function update(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->PuedeAsociarEstudiantePorCantidad()){
            return back()->with('InfoMessage', 'Se ha asociado la cantidad máxima de estudiantes permitida.');
        }

        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 7);
            })
            ->where('tipo_investigacion_id', '=', 1)
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe asociar estudiantes a propuestas con el estado actual.');
        }


        request()->validate([
            'usuariosseleccionados' => 'required',
        ], [
            'usuariosseleccionados.required' => 'debe asignar al menos un estudiante',
        ]);
    
        if(is_null(request()->get('usuariosseleccionados'))){           
            return redirect()->route('AsociarEstudiantePropuesta.edit',$propuesta_investigacion);            
        }else{            
            $CantidadMaximaEstudiantes=0;
            $CantidadMaximaEstudiantes=\App\ParametrosSistema::where('codigo','maxestudianteinvestigacion')->pluck('valor')[0];
            if((count(request()->get('usuariosseleccionados')) + count($propuesta_investigacion->usuarios()->get())) > $CantidadMaximaEstudiantes){
                return back()->with('InfoMessage', 'La cantidad de estudiantes a asociar excede la cantidad máxima permitida.');
            }

            //Inicio de transaccion
            DB::transaction(function () use ($propuesta_investigacion) {
                
            foreach(request()->get('usuariosseleccionados') as $id_usuario_estudiante) {

                if(DB::table('investigacion_user')
                    ->select('investigacion_user.id')
                    ->where('investigacion_user.id_user', '=', $id_usuario_estudiante)
                    ->where('investigacion_user.id_investigacion','=', $propuesta_investigacion->id)
                    ->get()->count()<1){

                    DB::table('investigacion_user')->insert([
                        'id_investigacion' => $propuesta_investigacion->id,
                        'id_user'=>$id_usuario_estudiante
                    ]);
                }

            }

            });//Fin de transaccion

            return redirect()->route('AsociarEstudiantePropuesta.index')->with('UpdateMessage','Estudiante asociado correctamente.');
        }

        return redirect()->route('AsociarEstudiantePropuesta.index');
    }
}
