<?php

namespace App\Http\Controllers\Procesos\Estudiante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\ProyectoCorregidoEvent;
use App\Investigacion;
use App\Formato;

class ProyectoGradoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:ProyectoGrado']);
    }
    
    public function index(){
        $opcion='proyecto de grado';

        $proyectos = Investigacion::select('investigacion.*')
                ->join('investigacion_user', 'investigacion.id', '=', 'investigacion_user.id_investigacion')
                ->join('users', 'investigacion_user.id_user', '=', 'users.id')
                ->where('investigacion.tipo_investigacion_id', '=', 3)
                ->where('users.id', '=', auth()->user()->id)
                ->paginate(10);

        $formato = Formato::get()->where('codigo', '=', 'fproyectoinvestigacion')->last();

        return view('Procesos.Estudiante.ProyectoGrado.index',compact('opcion','proyectos', 'formato'));
    }

    public function edit(Investigacion $proyecto)
    {
        if(!$proyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        if($proyecto->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8)
                  ->orwhere('estado_id','=', 13)
                  ->orwhere('estado_id','=', 14);
            })
            ->where('id','=',$proyecto->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar proyecto con el estado actual.');
        }

        $opcion='proyecto de grado';
        $formato = Formato::get()->where('codigo', '=', 'fproyectoinvestigacion')->last();
           
        return view('Procesos.Estudiante.ProyectoGrado.edit',  compact('opcion','proyecto','formato'));        
    }


    public function update(Investigacion $proyecto)
    {
        if(!$proyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        if($proyecto->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8)
                  ->orwhere('estado_id','=', 13)
                  ->orwhere('estado_id','=', 14);
            })
            ->where('id','=',$proyecto->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar proyecto con el estado actual.');
        }
        
        //Inicio de transaccion
        DB::transaction(function() use ($proyecto) {
            
        if(request()->has('archivoprincipal')){
            $path = Storage::disk('local')->putFile('documentos/proyectogrado/principal/'.$proyecto->id,  request()->file('archivoprincipal'), 'private');
            $dataFile['nombrearchivo'] = request()->file('archivoprincipal')->getClientOriginalName();
            $dataFile['rutaarchivo'] = $path;
            $dataFile['investigacion_id'] = $proyecto->id;

            DB::table('investigacion_principal_document')->insert(
                ['investigacion_id' => $proyecto->id, 
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo'],
                'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
            );
        }

        if($proyecto->estado_id==1){
            $proyecto->update([
                'estado_id' => 2
            ]);                
        }

        if($proyecto->estado_id==7){
            $proyecto->update([
                'estado_id' => 8
            ]);                
        }

        if($proyecto->estado_id==13){
            $proyecto->update([
                'estado_id' => 14
            ]);                
        }

        });//Fin de transaccion

        return redirect()->route('ProyectoGrado.index')->with('UpdateMessage','Proyecto de Grado modificado correctamente.');
    }

    /**
     * Show the form for download the specified document.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function download(Investigacion $proyecto)
    {
        if(!$proyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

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

    public function descargarrevision(Investigacion $proyecto)
    {
        if(!$proyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        $investigacion_revision = $proyecto::select('investigacion_revision.rutaarchivo','investigacion_revision.nombrearchivo')
                ->join('investigacion_revision', 'investigacion.id', '=', 'investigacion_revision.investigacion_id')
                ->where('investigacion.id', '=', $proyecto->id)
                ->get()            
                ->last();

        if(Storage::disk('local')->exists($investigacion_revision->rutaarchivo)){
            return Storage::response($investigacion_revision->rutaarchivo, $investigacion_revision->nombrearchivo);            
        }else{
            return redirect('/');            
        }
    }

    public function validar(Investigacion $proyecto)
    {
        if(!$proyecto->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        $validaciones = $proyecto->validar_inscribir_anteproyecto();

        if(!$validaciones[0])
        {
            return back()->with('InfoMessage', $validaciones[1]);
        }
                
        if($proyecto->estado_id==2){
            $proyecto->update([
                'estado_id' => 4
            ]);                
        }

        if($proyecto->estado_id==8){
            $proyecto->update([
                'estado_id' => 4
            ]);                
            event(new ProyectoCorregidoEvent($proyecto));
        }

        if($proyecto->estado_id==14){
            $proyecto->update([
                'estado_id' => 9
            ]);                
            event(new ProyectoCorregidoEvent($proyecto));
        }
        
        return redirect()->route('ProyectoGrado.index')->with('SuccessMessage','Proyecto de Grado enviado correctamente.');
    }
}
