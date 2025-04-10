<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\ProyectoEvaluadoEvent;
use App\Events\ProyectoAsignadoJuradoEvent;
use App\Investigacion;
use App\User;

class AsignacionJuradoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:AsignacionJurado']);
    }
    
    public function index(){
        $opcion='asignación de jurado';
        $proyectos = Investigacion::where('estado_id', '=', 5)
            ->where('tipo_investigacion_id', '=', 3)
            ->paginate(10);

        return view('Procesos.AsignacionJurado.index',compact('opcion','proyectos'));
    }

    public function edit(Investigacion $proyecto)
    {
        $opcion='asignación de jurado';
        $usuarios = User::select('users.*')
                ->join('responsibility_user', 'users.id', '=', 'responsibility_user.id_user')
                ->where('responsibility_user.id_responsibility', '=', 7)
                ->get();

        $usuariosrelacionados=[];


        return view('Procesos.AsignacionJurado.edit',  compact('opcion','proyecto','usuarios','usuariosrelacionados'));
    }

    public function update(Investigacion $proyecto)
    {
        request()->validate([
            'evaluacion' => 'required',
        ], [
            'evaluacion.required' => 'Debe indicar una acción',
        ]);


        //Inicio de transaccion
        DB::transaction(function () use ($proyecto) {
                
        if (request()->get('evaluacion')==6 || request()->get('evaluacion')==7)
        {
            request()->validate([
                'motivo' => 'required',
            ], [
                'motivo.required' => 'debe indicar un motivo de rechazo o modificación',
            ]);

            DB::table('investigacion_observacion')->insert([
                'id_investigacion' => $proyecto->id,
                'texto'=>request()->get('motivo')
            ]);
            
            if(request()->has('archivorevision')){
                $path = Storage::disk('local')->putFile('documentos/revision/'.$proyecto->id,  request()->file('archivorevision'), 'private');
                $dataFile['nombrearchivo'] = request()->file('archivorevision')->getClientOriginalName();
                $dataFile['rutaarchivo'] = $path;
                $dataFile['investigacion_id'] = $proyecto->id;

                InvestigacionRevision::create([
                    'nombrearchivo' => $dataFile['nombrearchivo'],
                    'rutaarchivo' => $dataFile['rutaarchivo'],
                    'investigacion_id' => $dataFile['investigacion_id'],
                ]);
            }

            $proyecto->update([
                'estado_id' => request()->get('evaluacion')
            ]); 

            event(new ProyectoEvaluadoEvent($proyecto));
        }

        if (request()->get('evaluacion')==9)
        {
            request()->validate([
                'usuariosseleccionados' => 'required',
            ], [
                'usuariosseleccionados.required' => 'debe asignar al menos un jurado',
            ]);
        
            if(is_null(request()->get('usuariosseleccionados'))){           
                return redirect()->route('AsignacionJurado.edit',$proyecto);            
            }else{
                foreach(request()->get('usuariosseleccionados') as $id_usuario_jurado) {
                    DB::table('investigacion_jurado')->insert([
                        'id_investigacion' => $proyecto->id,
                        'id_user'=>$id_usuario_jurado,
                        'estado_id'=>9
                    ]);
                }

                $proyecto->update([
                    'estado_id' => 9
                ]); 

                event(new ProyectoAsignadoJuradoEvent($proyecto));
            }
        }

        });//Fin de transaccion

        return redirect()->route('AsignacionJurado.index')->with('UpdateMessage','Jurado asignado correctamente.');
    }

    public function download(Investigacion $proyecto)
    {
        $investigacion_principal_document = $proyecto::select('investigacion_principal_document.rutaarchivo','investigacion_principal_document.nombrearchivo')
                ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                ->where('investigacion.id', '=', $proyecto->id)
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
