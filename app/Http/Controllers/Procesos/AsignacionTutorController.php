<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Investigacion;
use App\User;
use App\Events\PropuestaEvaluadaEvent;
use App\Events\ProyectoEvaluadoEvent;
use App\Events\PropuestaAsignadaATutorEvent;
use App\Events\ProyectoAsignadoTutorEvent;

class AsignacionTutorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    
    public function index(){
    	$opcion='asignación de tutores';
        $propuestas_investigacion = Investigacion::where('estado_id', '=', 3)
            ->Where(function($query) {
                $query->orwhere('tipo_investigacion_id','=', 1)
                      ->orwhere('tipo_investigacion_id','=', 3);            })
        	->paginate(10);

    	return view('Procesos.AsignacionTutor.index',compact('opcion','propuestas_investigacion'));
    }

    public function edit(Investigacion $propuesta_investigacion)
    {
        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 3);
            })
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'La propuesta no está pendiente de asignación de tutor.');
        }

        $opcion='asignación de tutores';
        $usuarios = User::select('users.*')
                ->join('responsibility_user', 'users.id', '=', 'responsibility_user.id_user')
                ->where('responsibility_user.id_responsibility', '=', 4)
                ->get();

        $usuariosrelacionados=[];


        foreach($propuesta_investigacion->tutores_asignados() as $tutor_asignado) {
            $usuariosrelacionados[]=$tutor_asignado->id; 
        }

        return view('Procesos.AsignacionTutor.edit',  compact('opcion','propuesta_investigacion','usuarios','usuariosrelacionados'));
    }

    public function update(Investigacion $propuesta_investigacion)
    {
        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 3);
            })
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'La propuesta no está pendiente de asignación de tutor.');
        }

        request()->validate([
            'evaluacion' => 'required',
        ], [
            'evaluacion.required' => 'Debe indicar una acción',
        ]);

        if (request()->get('evaluacion')==6 || request()->get('evaluacion')==12)
        {
            request()->validate([
                'motivo' => 'required',
            ], [
                'motivo.required' => 'debe indicar un motivo de rechazo o modificación',
            ]);

            //Inicio de transaccion
            DB::transaction(function () use ($propuesta_investigacion) {

            DB::table('investigacion_observacion')->insert([
                'id_investigacion' => $propuesta_investigacion->id,
                'texto'=>request()->get('motivo'),
                'id_user' => auth()->user()->id,
                'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                'updated_at' => \Carbon\Carbon::now()->toDateTimeString()
            ]);
            
            if(request()->has('archivorevision')){
                $path = Storage::disk('local')->putFile('documentos/revision/'.$propuesta_investigacion->id,  request()->file('archivorevision'), 'private');
                $dataFile['nombrearchivo'] = request()->file('archivorevision')->getClientOriginalName();
                $dataFile['rutaarchivo'] = $path;
                $dataFile['investigacion_id'] = $propuesta_investigacion->id;

                InvestigacionRevision::create([
                    'nombrearchivo' => $dataFile['nombrearchivo'],
                    'rutaarchivo' => $dataFile['rutaarchivo'],
                    'investigacion_id' => $dataFile['investigacion_id'],
                ]);
            }

            $propuesta_investigacion->update([
                'estado_id' => request()->get('evaluacion')
            ]); 

            if($propuesta_investigacion->tipo_investigacion_id==1){
                event(new PropuestaEvaluadaEvent($propuesta_investigacion));
            }
            
            if($propuesta_investigacion->tipo_investigacion_id==3){
                event(new ProyectoEvaluadoEvent($propuesta_investigacion));
            }

            });//Fin de transaccion
            
            return redirect()->route('AsignacionTutor.index')->with('UpdateMessage','Investigación evaluada.');
        }

        if (request()->get('evaluacion')==4)
        {
            request()->validate([
                'usuariosseleccionados' => 'required',
            ], [
                'usuariosseleccionados.required' => 'debe asignar al menos un tutor',
            ]);
        
            if(is_null(request()->get('usuariosseleccionados'))){           
                return redirect()->route('AsignacionTutor.edit',$propuesta_investigacion);            
            }else{

                //Inicio de transaccion
                DB::transaction(function () use ($propuesta_investigacion) {

                foreach(request()->get('usuariosseleccionados') as $id_usuario_tutor) {
                    if($propuesta_investigacion::select('investigacion_tutor.id')
                        ->from('investigacion_tutor')
                        ->where('investigacion_tutor.id_user', '=', $id_usuario_tutor)
                        ->where('investigacion_tutor.id_investigacion','=', $propuesta_investigacion->id)
                        ->get()->count()<1){
                            DB::table('investigacion_tutor')->insert([
                                'id_investigacion' => $propuesta_investigacion->id,
                                'id_user'=>$id_usuario_tutor,
                                'id_tipo'=>2,
                                'estado_id'=>4
                                ]);
                    }                    
                }

                $propuesta_investigacion->update([
                    'estado_id' => 4
                ]); 

                if($propuesta_investigacion->tipo_investigacion_id==1){
                    event(new PropuestaAsignadaATutorEvent($propuesta_investigacion));
                }

                if($propuesta_investigacion->tipo_investigacion_id==3){
                    event(new ProyectoAsignadoTutorEvent($propuesta_investigacion));
                }

                });//Fin de transaccion

                return redirect()->route('AsignacionTutor.index')->with('UpdateMessage','Tutor asignado correctamente.');
            }
        }

        if (request()->get('evaluacion')==20)
        {
            $propuesta_investigacion->update([
                'estado_id' => 4
            ]); 

            return redirect()->route('AsignacionTutor.index')->with('UpdateMessage','Se omitio la asignación de otro tutor.');
        }

        return redirect()->route('AsignacionTutor.index')->with('InfoMessage','Evaluación no encontrada. No se realizó cambio alguno.');
    }

    public function showpropuesta(Investigacion $propuesta_investigacion)
    {

        $componentes_investigacion = $propuesta_investigacion->componentes_investigacion($propuesta_investigacion)->get();
        $usuarios = $propuesta_investigacion->usuarios()->get();
        $tema_propuesto= $propuesta_investigacion->tema_propuesto()->get();
        $parametros_sistema = \App\ParametrosSistema::get();

        $pdf = \PDF::loadView('PlantillaPdf.propuestainvestigacion', compact('propuesta_investigacion','componentes_investigacion', 'usuarios','tema_propuesto','parametros_sistema'));

        return $pdf->stream('archivo.pdf');
    }
}
