<?php

namespace App\Http\Controllers\Procesos\Estudiante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Investigacion;
use App\TemaPropuesto;
use App\Componente;
use App\ComponenteInvestigacion;
use App\Formato;
use App\InvestigacionPrincipalDocument;
use Illuminate\Support\Facades\Storage;
use App\Events\PropuestaEvent;
use App\Events\PropuestaCorregidaEvent;
use Illuminate\Support\Facades\DB;
use Mail;

class PropuestaInvestigacionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:PropuestaInvestigacion']);
    }
    
    public function index(){
    	$opcion='propuesta investigación';

        $propuestas_investigacion = Investigacion::select('investigacion.*')
                ->join('investigacion_user', 'investigacion.id', '=', 'investigacion_user.id_investigacion')
                ->join('users', 'investigacion_user.id_user', '=', 'users.id')
                ->where('investigacion.tipo_investigacion_id', '=', 1)
                ->where('users.id', '=', auth()->user()->id)
                ->paginate(10);

        $formatos = Formato::get()->where('codigo', '=', 'fpropuestainvestigacion');

    	return view('Procesos.Estudiante.PropuestaInvestigacion.index',compact('opcion','propuestas_investigacion', 'formatos'));
    }

    public function show(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        $opcion='propuesta investigación';

        if($propuesta_investigacion->campoInvestigacion){
            $campoInvestigacionSeleccionado=$propuesta_investigacion->campoInvestigacion->nombre;
        }

        foreach($propuesta_investigacion->responsables as $usuario_tema) {
            $usuarios_tema[]=$usuario_tema->name; 
        }

        return view('Procesos.Estudiante.PropuestaInvestigacion.show', compact('opcion','propuesta_investigacion','usuarios_tema','campoInvestigacionSeleccionado'));
    }

    public function create(){
        $cantidadPropuestasActivas =auth()->user()->cantidadPropuestasActivas();
        $periodo = \App\PeriodoAcademico::orderBy('id', 'desc')->first();
        $limitepropuestasactivas = \App\ParametrosSistema::where('codigo','maxpropuestas')->pluck('valor')[0];

        if (is_null($periodo)) 
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','No se ha definido un periodo académico aún.');         
        }

        if ($periodo->fechafin < \Carbon\Carbon::now()->toDateTimeString()) 
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','Periodo academico terminado. No puede agregar mas propuestas de investigación.');         
        }

        if ($periodo->fechainicio > \Carbon\Carbon::now()->toDateTimeString()) 
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','No ha iniciado el periodo academico. No puede agregar mas propuestas de investigación.');         
        }

        if($cantidadPropuestasActivas >= $limitepropuestasactivas)
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','Solo se permite '.$limitepropuestasactivas.' Propuesta activa a la vez.');            
        }else{
            $opcion='propuesta investigación';
            $temas_propuestos = TemaPropuesto::get()->where('activo', '=', 1);

            return view('Procesos.Estudiante.PropuestaInvestigacion.create',compact('opcion','temas_propuestos'));            
        }
    }

    public function store(){    	
        $cantidadPropuestasActivas =auth()->user()->cantidadPropuestasActivas();
        $periodo = \App\PeriodoAcademico::orderBy('id', 'desc')->first();

        if (is_null($periodo)) 
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','No se ha definido un periodo académico aún.');         
        }

        if ($periodo->fechafin < \Carbon\Carbon::now()->toDateTimeString()) 
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','Periodo academico terminado. No puede agregar mas propuestas de investigación.');         
        }

        if ($periodo->fechainicio > \Carbon\Carbon::now()->toDateTimeString()) 
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','No ha iniciado el periodo academico. No puede agregar mas propuestas de investigación.');         
        }

        if($cantidadPropuestasActivas >= \App\ParametrosSistema::where('codigo','maxpropuestas')->pluck('valor')[0])
        {
            return redirect()->route('PropuestaInvestigacion.index')->with('InfoMessage','Solo se permite '.$cantidadPropuestasActivas.' Propuesta activa a la vez por usuario.');            
        }

        //Inicio de transaccion
        DB::transaction(function () {
        
        $data = request()->validate([
            'titulo' => 'required',
            'temapropuestoseleccionado' => 'required',
        ], [
            'titulo.required' => 'El campo título es obligatorio',
            'temapropuestoseleccionado.required' => 'Debe seleccionar un tema propuesto'
        ]);

        if(!(\App\TemaPropuesto::validarTutorActivo($data['temapropuestoseleccionado']))){
            return back()->with('InfoMessage','No existe un tutor activo asociado al tema seleccionado. Comuniquese con el administrador del sistema.');              
        }

        $propuesta_investigacion = Investigacion::create([
            'titulo' => $data['titulo'],
            'tema_propuesto_id' => $data['temapropuestoseleccionado'],
            'tipo_investigacion_id' => 1,
            'estado_id' => 1
        ]);

        $propuesta_investigacion->usuarios()->attach([auth()->user()->id]); 

        //Se identifica usuario como principal
        DB::table('investigacion_user')
        ->where('investigacion_user.id_investigacion','=',$propuesta_investigacion->id)
        ->where('investigacion_user.id_user','=',auth()->user()->id)
        ->update([
            'principal' => true
        ]);
        
        $tutores_metodologicos = \App\User::select('users.*')
                ->join('tema_propuesto_user', 'users.id', '=', 'tema_propuesto_user.user_id')
                ->join('investigacion', 'tema_propuesto_user.tema_propuesto_id', '=', 'investigacion.tema_propuesto_id')
                ->where('investigacion.id', '=', $propuesta_investigacion->id)
                ->where('users.activo','=',1)
                ->distinct()
                ->get();

        foreach($tutores_metodologicos as $tutor_metodologico) {
            DB::table('investigacion_tutor')->insert([
                'id_investigacion' => $propuesta_investigacion->id,
                'id_user'=>$tutor_metodologico->id,
                'id_tipo'=>1,
                'estado_id'=>4
            ]);
        }

        });//Fin de transaccion

        return redirect()->route('PropuestaInvestigacion.index')->with('SuccessMessage','Propuesta de investigación creada correctamente.');
    }

    public function edit(Investigacion $propuesta_investigacion, Componente $componente=null)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8)
                  ->orwhere('estado_id','=', 12);
            })
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar propuesta con el estado actual.');
        }

        $opcion='propuesta investigación';

        if (is_null($componente)) {            
            $componentes = Componente::get();
            $componente_investigacion = ComponenteInvestigacion::where('id_investigacion',$propuesta_investigacion->id)->get();

            $observaciones = $propuesta_investigacion::select('investigacion_observacion.id','investigacion_observacion.texto')
                ->from('investigacion_observacion')
                ->where('investigacion_observacion.id_investigacion','=',$propuesta_investigacion->id)
                ->get();

            return view('Procesos.Estudiante.PropuestaInvestigacion.edit',  compact('opcion','propuesta_investigacion','componentes','componente_investigacion','observaciones'));
        }else{

            $componente_investigacion = ComponenteInvestigacion::where('id_componente',$componente->id)->where('id_investigacion',$propuesta_investigacion->id)->latest()->first();

            if (is_null($componente_investigacion)) { 
                $componente_investigacion = ComponenteInvestigacion::create([
                    'id_investigacion' => $propuesta_investigacion->id,
                    'id_componente' => $componente->id,
                    'id_estado' => 1
                ]);
            } 

            $historial_estudiante = $propuesta_investigacion::select('componente_texto.texto','componente_texto.created_at')
                ->from('componentes_investigacion')
                ->join('componente_texto','componentes_investigacion.id','=','componente_texto.id_componente_investigacion')
                ->where('componentes_investigacion.id_investigacion','=',$propuesta_investigacion->id)
                ->where('componentes_investigacion.id_componente','=',$componente->id);
                
            $historial_estudiante = $historial_estudiante->addSelect(DB::raw("'Componente' as fuente"));

            $historial_tutor = $propuesta_investigacion::select('componentes_observacion.texto','componentes_observacion.created_at')
                ->from('componentes_investigacion')
                ->join('componentes_observacion','componentes_investigacion.id','=','componentes_observacion.id_componente_investigacion')
                ->where('componentes_investigacion.id_investigacion','=',$propuesta_investigacion->id)
                ->where('componentes_investigacion.id_componente','=',$componente->id);

            $historial_tutor = $historial_tutor->addSelect(DB::raw("'Observación' as fuente"));

            $historial = $historial_estudiante->union($historial_tutor)
                ->orderBy('created_at','ASC')
                ->get()
                ->each(function ($row, $index) {
                    $row->no = $index + 1;
                });

            //dd($historial);

            return view('Procesos.Estudiante.PropuestaInvestigacion.Componente.edit', compact('opcion','propuesta_investigacion','componente', 'componente_investigacion','historial'));
        }
    }

    public function update(Investigacion $propuesta_investigacion, ComponenteInvestigacion $componente_investigacion=null)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8)
                  ->orwhere('estado_id','=', 12);
            })
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar propuesta con el estado actual.');
        }
        
        if (is_null($componente_investigacion)) {    
            $data = request()->validate([
                'titulo' => 'required',
            ], [
                'titulo.required' => 'El campo descripción es obligatorio',
            ]);

            //Inicio de transaccion
            DB::transaction(function () use ($propuesta_investigacion, $data){

            if(request()->has('filepropuesta')){
                $path = Storage::disk('local')->putFile('documentos/propuestainvestigacion/'.$propuesta_investigacion->id,  request()->file('filepropuesta'), 'private');
                $dataFile['nombrearchivo'] = request()->file('filepropuesta')->getClientOriginalName();
                $dataFile['rutaarchivo'] = $path;
                $dataFile['investigacion_id'] = $propuesta_investigacion->id;

                InvestigacionPrincipalDocument::create([
                    'nombrearchivo' => $dataFile['nombrearchivo'],
                    'rutaarchivo' => $dataFile['rutaarchivo'],
                    'investigacion_id' => $dataFile['investigacion_id'],
                ]);
            }

            $propuesta_investigacion->update([
                'titulo' => $data['titulo']
            ]);

            });//Fin de transaccion

            return redirect()->route('PropuestaInvestigacion.index')->with('UpdateMessage','Propuesta de investigación actualizada correctamente.');
        }else{
 
            if(request()->get('textocomponente')==''){
                return back()->with('InfoMessage', 'El texto no debe estar vacío');
            }
            
            //Inicio de transaccion
            DB::transaction(function () use ($propuesta_investigacion, $componente_investigacion) {
                
            DB::table('componente_texto')->insert(
                ['id_componente_investigacion' => $componente_investigacion->id, 
                'texto' => request()->get('textocomponente'),
                'id_user' => auth()->user()->id,
                'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
            );

            if($componente_investigacion->id_estado==1){
                $componente_investigacion->update([
                    'id_estado' => 2
                ]);                
            }

            if($componente_investigacion->id_estado==6){
                $componente_investigacion->update([
                    'id_estado' => 7
                ]);                
            }

            if($propuesta_investigacion->estado_id==1 || $propuesta_investigacion->estado_id==12 || !$propuesta_investigacion->TieneTutorAsignado()){
                $propuesta_investigacion->update([
                    'estado_id' => 2
                ]);                
            }
    
            if($propuesta_investigacion->estado_id==7 && $propuesta_investigacion->TieneTutorAsignado()){
                $propuesta_investigacion->update([
                    'estado_id' => 8
                ]);                
            }

            });//Fin de transaccion

            return redirect()->route('PropuestaInvestigacion.edit', $propuesta_investigacion)->with('UpdateMessage','Componente actualizado correctamente.');
        }
    }

    public function destroy(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a eliminar');
        }
        //No se debe poder borrar una propuesta de investigación
        //$propuesta_investigacion->usuarios()->sync(null); 
        //$propuesta_investigacion->delete();

        return redirect()->route('PropuestaInvestigacion.index');
    }

    public function showpropuesta(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        $componentes_investigacion = $propuesta_investigacion->componentes_investigacion($propuesta_investigacion)->get();
        $usuarios = $propuesta_investigacion->usuarios()->get();
        $tema_propuesto= $propuesta_investigacion->tema_propuesto()->get();
        $parametros_sistema = \App\ParametrosSistema::get();

        $pdf = \PDF::loadView('PlantillaPdf.propuestainvestigacion', compact('propuesta_investigacion','componentes_investigacion', 'usuarios','tema_propuesto','parametros_sistema'));

        return $pdf->stream('archivo.pdf');
    }

    /**
     * Show the form for download the specified formato.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function download(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        $investigacion_principal_document = $propuesta_investigacion::select('investigacion_principal_document.rutaarchivo','investigacion_principal_document.nombrearchivo')
                ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                ->where('investigacion.id', '=', $propuesta_investigacion->id)
                ->get()            
                ->last();

        if(Storage::disk('local')->exists($investigacion_principal_document->rutaarchivo)){
            return Storage::response($investigacion_principal_document->rutaarchivo, $investigacion_principal_document->nombrearchivo);            
        }else{
            return redirect('/');            
        }
    }

    public function validar(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        $validaciones = $propuesta_investigacion->validar_inscribir_propuesta();

        if(!$validaciones[0])
        {
            return back()->with('InfoMessage', $validaciones[1]);
        }
                
        if($propuesta_investigacion->estado_id==2){
            $propuesta_investigacion->update([
                'estado_id' => 3
            ]);                
            
            event(new PropuestaEvent($propuesta_investigacion));
        }

        if($propuesta_investigacion->estado_id==8){
            $propuesta_investigacion->update([
                'estado_id' => 4
            ]);     
            event(new PropuestaCorregidaEvent($propuesta_investigacion));           
        }

        
        return redirect()->route('PropuestaInvestigacion.index')->with('SuccessMessage','Propuesta de investigación inscrita correctamente.');
    }

    public function estudiante(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8)
                  ->orwhere('estado_id','=', 12);
            })
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar propuesta con el estado actual.');
        }

        $opcion='agregar estudiante a propuesta';

        $usuarioestudiante=null;

        if (request()->has('codigoconsultar')) {  
            $usuarioestudiante = \App\User::select('users.*')
                    ->where('users.codigo', '=', request()['codigoconsultar'])
                    ->get()->first();            
        }

        return view('Procesos.Estudiante.PropuestaInvestigacion.estudiante',  compact('opcion','propuesta_investigacion','usuarioestudiante'));
        
    }

    public function consultarestudiante(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }
        
        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8)
                  ->orwhere('estado_id','=', 12);
            })
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar propuesta con el estado actual.');
        }

        $data = request()->validate([
            'codigoconsultar' => 'required',
        ], [
            'codigoconsultar.required' => 'Debe indicar un código a consultar'
        ]);
          
        $usuarioestudiante = \App\User::select('users.*')
                ->where('users.codigo', '=', request()['codigoconsultar'])
                ->get()->first();  

        if (is_null($usuarioestudiante)) {  
            return back()->with('InfoMessage', 'Código de estudiante no encontrado.');            
        }  

        if ($usuarioestudiante->activo==0) {  
            return back()->with('InfoMessage', 'Estudiante inactivo.');            
        }  

        return redirect()->route('PropuestaInvestigacion.estudiante',[$propuesta_investigacion,'codigoconsultar'=>$data['codigoconsultar']]);
        
    }

    public function asociarestudiante(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->InvestigacionPerteneceAUsuario(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es titular de la investigación a consultar');
        }

        if($propuesta_investigacion->Where(function($query) {
            $query->orwhere('estado_id','=', 1)
                  ->orwhere('estado_id','=', 2)
                  ->orwhere('estado_id','=', 4)
                  ->orwhere('estado_id','=', 7)
                  ->orwhere('estado_id','=', 8)
                  ->orwhere('estado_id','=', 12);
            })
            ->where('id','=',$propuesta_investigacion->id)
            ->get()
            ->count()<1
        ){
            return back()->with('InfoMessage', 'No se debe editar propuesta con el estado actual.');
        }

        $usuarioestudiante = \App\User::select('users.*')
                ->where('users.codigo', '=', request()['codigoasociar'])
                ->get()->first();  
                
        if (is_null($usuarioestudiante)) {  
            return back()->with('InfoMessage', 'Código de estudiante no encontrado.');            
        }  

        if ($usuarioestudiante->activo==0) {  
            return back()->with('InfoMessage', 'Estudiante inactivo.');            
        }  

        $usuariospendientes = $usuarioestudiante::select('users.*')
                ->join('investigacion_user_asignacion','users.id','=','investigacion_user_asignacion.id_user')
                ->where('investigacion_user_asignacion.id_investigacion', '=', $propuesta_investigacion->id)
                ->where('investigacion_user_asignacion.estado', '=', 'PENDIENTE')
                ->where('users.id', '=', $usuarioestudiante->id)
                ->get();

        if ($usuariospendientes->count()>0) {  
            return back()->with('InfoMessage', 'Estudiante pendiente de asignación.');            
        }    

        DB::table('investigacion_user_asignacion')->insert([
            'id_investigacion' => $propuesta_investigacion->id,
            'id_user'=>$usuarioestudiante->id,
            'estado'=>'PENDIENTE',
            'created_at' => \Carbon\Carbon::now()->toDateTimeString()
        ]);

        return redirect()->route('PropuestaInvestigacion.estudiante',[$propuesta_investigacion]);
        
    }
}
