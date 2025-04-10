<?php

namespace App\Http\Controllers\Procesos\Estudiante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\AnteproyectoEnviadoRevisionEvent;
use App\Events\AnteproyectoCorregidoEvent;
use App\Investigacion;
use App\Formato;

class AnteproyectoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:Anteproyecto']);
    }
    
    public function index(){
    	$opcion='anteproyecto';

        $anteproyectos = Investigacion::select('investigacion.*')
                ->join('investigacion_user', 'investigacion.id', '=', 'investigacion_user.id_investigacion')
                ->join('users', 'investigacion_user.id_user', '=', 'users.id')
                ->where('investigacion.tipo_investigacion_id', '=', 2)
                ->where('users.id', '=', auth()->user()->id)
                ->paginate(10);

        $formato = Formato::get()->where('codigo', '=', 'fanteproyectoinvestigacion')->last();

    	return view('Procesos.Estudiante.Anteproyecto.index',compact('opcion','anteproyectos', 'formato'));
    }

    public function edit(Investigacion $anteproyecto)
    {
        if(!$anteproyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        if($anteproyecto->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8);
            })
            ->where('id','=',$anteproyecto->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar anteproyecto con el estado actual.');
        }

    	$opcion='anteproyecto';
        $formato = Formato::get()->where('codigo', '=', 'fanteproyectoinvestigacion')->last();
           
        return view('Procesos.Estudiante.Anteproyecto.edit',  compact('opcion','anteproyecto','formato'));        
    }


    public function update(Investigacion $anteproyecto)
    {
        if(!$anteproyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        if($anteproyecto->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8);
            })
            ->where('id','=',$anteproyecto->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar anteproyecto con el estado actual.');
        }
                    
        if(request()->has('archivoprincipal')){            
            //Inicio de transaccion
            DB::transaction(function () use ($anteproyecto) {
                $path = Storage::disk('local')->putFile('documentos/anteproyecto/principal/'.$anteproyecto->id,  request()->file('archivoprincipal'), 'private');
                $dataFile['nombrearchivo'] = request()->file('archivoprincipal')->getClientOriginalName();
                $dataFile['rutaarchivo'] = $path;
                $dataFile['investigacion_id'] = $anteproyecto->id;

                DB::table('investigacion_principal_document')->insert(
                    ['investigacion_id' => $anteproyecto->id, 
                    'nombrearchivo' => $dataFile['nombrearchivo'],
                    'rutaarchivo' => $dataFile['rutaarchivo'],
                    'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                    'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
                );
            });//Fin de transaccion
        }else{
            return back()->with('InfoMessage', 'No se ha cargado un archivo actualizado.');
        }

        if($anteproyecto->estado_id==1){
            $anteproyecto->update([
                'estado_id' => 2
            ]);                
        }

        if($anteproyecto->estado_id==7){
            $anteproyecto->update([
                'estado_id' => 8
            ]);                
        }


        return redirect()->route('Anteproyecto.index')->with('SuccessMessage', 'Anteproyecto actualizado.');
    }

    /**
     * Show the form for download the specified document.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function download(Investigacion $anteproyecto)
    {
        if(!$anteproyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        $investigacion_principal_document = $anteproyecto::select('investigacion_principal_document.rutaarchivo','investigacion_principal_document.nombrearchivo')
                ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                ->where('investigacion.id', '=', $anteproyecto->id)
                ->get()            
                ->last();

        if (is_null($investigacion_principal_document)) {   
            return back()->with('InfoMessage', 'Documento no cargado.');     
        }

        if(Storage::disk('local')->exists($investigacion_principal_document->rutaarchivo)){
            return Storage::response($investigacion_principal_document->rutaarchivo, $investigacion_principal_document->nombrearchivo);            
        }else{
            return redirect('/');            
        }
    }

    public function descargarrevision(Investigacion $anteproyecto)
    {
        if(!$anteproyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        $investigacion_revision = $anteproyecto::select('investigacion_revision.rutaarchivo','investigacion_revision.nombrearchivo')
                ->join('investigacion_revision', 'investigacion.id', '=', 'investigacion_revision.investigacion_id')
                ->where('investigacion.id', '=', $anteproyecto->id)
                ->get()            
                ->last();

        if(Storage::disk('local')->exists($investigacion_revision->rutaarchivo)){
            return Storage::response($investigacion_revision->rutaarchivo, $investigacion_revision->nombrearchivo);            
        }else{
            return redirect('/');            
        }
    }

    public function validar(Investigacion $anteproyecto)
    {
        if(!$anteproyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        $validaciones = $anteproyecto->validar_inscribir_anteproyecto();

        if(!$validaciones[0])
        {
            return back()->with('InfoMessage', $validaciones[1]);
        }
                
        if($anteproyecto->estado_id==2){
            $anteproyecto->update([
                'estado_id' => 4
            ]);  
            event(new AnteproyectoCorregidoEvent($anteproyecto));             
        }

        if($anteproyecto->estado_id==8){
            $anteproyecto->update([
                'estado_id' => 4
            ]);     
            event(new AnteproyectoCorregidoEvent($anteproyecto));             
        }
        
        return redirect()->route('Anteproyecto.index')->with('SuccessMessage','Anteproyecto enviado correctamente.');
    }
}
