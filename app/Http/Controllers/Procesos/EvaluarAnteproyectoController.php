<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\AnteproyectoEvaluadoEvent;
use App\Events\ProyectoCreadoEvent;
use App\Investigacion;
use App\InvestigacionRevision;

class EvaluarAnteproyectoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(){
        $opcion='evaluar anteproyecto';
        $anteproyectos = Investigacion::where('estado_id', '=', 4)
            ->where('tipo_investigacion_id', '=', 2)
            ->paginate(10);

        return view('Procesos.EvaluarAnteproyecto.index',compact('opcion','anteproyectos'));
    }

    public function showanteproyecto(Investigacion $anteproyecto)
    {
        $investigacion_principal_document = $anteproyecto::select('investigacion_principal_document.rutaarchivo','investigacion_principal_document.nombrearchivo')
                ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                ->where('investigacion.id', '=', $anteproyecto->id)
                ->get()            
                ->last();

        if(Storage::disk('local')->exists($investigacion_principal_document->rutaarchivo)){
            return Storage::response($investigacion_principal_document->rutaarchivo, $investigacion_principal_document->nombrearchivo);            
        }else{
            return redirect('/')->with('InfoMessage', 'Documento no encontrado.');            
        }
    }

    public function edit(Investigacion $anteproyecto)
    {
        if($anteproyecto->estado_id === 1 || $anteproyecto->estado_id === 2 || $anteproyecto->estado_id === 3 || $anteproyecto->estado_id === 4 || $anteproyecto->estado_id === 6 || $anteproyecto->estado_id === 7 || $anteproyecto->estado_id === 8){
            return redirect()->route('home')->with('InfoMessage', 'Solo debe evaluar una investigación que esté aprobada');
        }

        $opcion='evaluar anteproyecto';

        return view('Procesos.EvaluarAnteproyecto.edit',  compact('opcion','anteproyecto'));
    }

    public function update(Investigacion $anteproyecto)
    {   
        if($anteproyecto->estado_id === 1 || $anteproyecto->estado_id === 2 || $anteproyecto->estado_id === 3 || $anteproyecto->estado_id === 4 || $anteproyecto->estado_id === 6 || $anteproyecto->estado_id === 7 || $anteproyecto->estado_id === 8){
            return redirect()->route('home')->with('InfoMessage', 'Solo debe evaluar una investigación que esté aprobada');
        }

        $data = request()->validate([
            'evaluacion' => 'required',
        ], [
            'evaluacion.required' => 'Debe indicar un estado de evaluación',
        ]);

        if($data['evaluacion']==5 && !(request()->has('archivofirmaelectronica') || request()->has('archivofirmado'))){
            return back()->with('InfoMessage', 'Para aprobar un anteproyecto, debe cargar un archivo de autorización.');
        }

        //Inicio de transaccion
        DB::transaction(function () use ($anteproyecto, $data) {
            
        if(request()->has('archivorevision')){
            $path = Storage::disk('local')->putFile('documentos/revision/anteproyecto/'.$anteproyecto->id,  request()->file('archivorevision'), 'private');
            $dataFile['nombrearchivo'] = request()->file('archivorevision')->getClientOriginalName();
            $dataFile['rutaarchivo'] = $path;
            $dataFile['investigacion_id'] = $anteproyecto->id;

            InvestigacionRevision::create([
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo'],
                'investigacion_id' => $dataFile['investigacion_id'],
            ]);
        }

        $anteproyecto->update([
            'estado_id' => $data['evaluacion']
        ]);

        if($data['evaluacion']==5){

            if(request()->has('archivofirmaelectronica') || request()->has('archivofirmado')){
                $idusers = [];

                if(request()->has('archivofirmado')){
                    $path = Storage::disk('local')->putFile('documentos/autorizacion/anteproyecto/'.$anteproyecto->id,  request()->file('archivofirmado'), 'private');
                    $dataFile['nombrearchivo'] = request()->file('archivofirmado')->getClientOriginalName();
                    $dataFile['rutaarchivo'] = $path;
                    $dataFile['investigacion_id'] = $anteproyecto->id;

                    DB::table('archivo_investigacion_autorizacion')->insert(
                        ['investigacion_id' => $anteproyecto->id, 
                        'nombrearchivo' => $dataFile['nombrearchivo'],
                        'rutaarchivo' => $dataFile['rutaarchivo'],
                        'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                        'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
                    );
                }

                foreach($anteproyecto->usuarios()->get() as $user){
                    $idusers[]=$user->id;
                }

                $proyecto = Investigacion::create([
                    'titulo' => $anteproyecto->titulo,
                    'tema_propuesto_id' => $anteproyecto->tema_propuesto_id,
                    'tipo_investigacion_id' => 3,
                    'estado_id' => 4
                ]);

                $proyecto->usuarios()->attach($idusers); 

                $investigacion_tutores = \App\User::select('investigacion_tutor.*')
                        ->join('investigacion_tutor', 'users.id', '=', 'investigacion_tutor.id_user')
                        ->join('investigacion', 'investigacion_tutor.id_investigacion', '=', 'investigacion.id')
                        ->where('investigacion.id', '=', $anteproyecto->id)
                        ->distinct()
                        ->get();

                foreach($investigacion_tutores as $investigacion_tutor) {
                    DB::table('investigacion_tutor')->insert([
                        'id_investigacion' => $proyecto->id,
                        'id_user'=>$investigacion_tutor->id_user,
                        'id_tipo'=>$investigacion_tutor->id_tipo,
                        'estado_id'=>4
                    ]);
                }
                    
                event(new ProyectoCreadoEvent($proyecto));
            }
        }

        event(new AnteproyectoEvaluadoEvent($anteproyecto));

        });//Fin de transaccion

        return redirect()->route('EvaluarAnteproyecto.index')->with('SuccessMessage','Anteproyecto evaluado.');
    }
}
