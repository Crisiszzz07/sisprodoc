<?php

namespace App\Http\Controllers\Procesos\Estudiante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Investigacion;

class InvestigacionAsociadaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:PropuestaInvestigacion']);
    }
    
    public function index(){
        $opcion='propuesta asociada';

        $propuestas_investigacion = Investigacion::select('investigacion.*')
                ->join('investigacion_user_asignacion', 'investigacion.id', '=', 'investigacion_user_asignacion.id_investigacion')
                ->where('investigacion_user_asignacion.id_user', '=', auth()->user()->id)
                ->where('investigacion_user_asignacion.estado', '=', 'PENDIENTE')
                ->paginate(10);

        return view('Procesos.Estudiante.InvestigacionAsociada.index',compact('opcion','propuestas_investigacion'));
    }

    public function aceptar(Investigacion $propuesta_investigacion)
    {
        $validaciones = $propuesta_investigacion->validar_aceptar_asignacion_propuesta(auth()->user()->id);

        if(!$validaciones[0])
        {
            return back()->with('InfoMessage', $validaciones[1]);
        }

        if(!$propuesta_investigacion->PuedeAsociarEstudiantePorCantidad()){
            return back()->with('InfoMessage', 'Se ha asociado la cantidad máxima de estudiantes permitida por propuesta.');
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
            return redirect()->route('home')->with('InfoMessage', 'No se debe asociar estudiantes a propuestas con el estado actual.');
        }

        //Inicio de transaccion
        DB::transaction(function () use ($propuesta_investigacion) {

        if(DB::table('investigacion_user')
            ->select('investigacion_user.id')
            ->where('investigacion_user.id_user', '=', auth()->user()->id)
            ->where('investigacion_user.id_investigacion','=', $propuesta_investigacion->id)
            ->get()->count()<1){

            DB::table('investigacion_user')->insert([
                'id_investigacion' => $propuesta_investigacion->id,
                'id_user'=>auth()->user()->id,
                'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                'updated_at' => \Carbon\Carbon::now()->toDateTimeString()
            ]);
        }

        DB::table('investigacion_user_asignacion')
        ->where('investigacion_user_asignacion.id_investigacion','=',$propuesta_investigacion->id)
        ->where('investigacion_user_asignacion.id_user','=',auth()->user()->id)
        ->update([
            'estado' => 'ACEPTADA',
            'motivo' => 'Usuario aceptó la solicitud',
            'updated_at' => \Carbon\Carbon::now()->toDateTimeString()
        ]);

        });//Fin de transaccion
        
        return redirect()->route('home')->with('InfoMessage','Propuesta aceptada.');
    }

    public function rechazar(Investigacion $propuesta_investigacion)
    {
        $validaciones = $propuesta_investigacion->validar_rechazar_asignacion_propuesta(auth()->user()->id);

        if(!$validaciones[0])
        {
            return redirect()->route('home')->with('InfoMessage', $validaciones[1]);
        }

        DB::table('investigacion_user_asignacion')
        ->where('investigacion_user_asignacion.id_investigacion','=',$propuesta_investigacion->id)
        ->where('investigacion_user_asignacion.id_user','=',auth()->user()->id)
        ->update([
            'estado' => 'RECHAZADA',
            'motivo' => 'Usuario rechazó la solicitud',
            'updated_at' => \Carbon\Carbon::now()->toDateTimeString()
        ]);

        return redirect()->route('home')->with('InfoMessage','Propuesta rechazada.');
    }

}
