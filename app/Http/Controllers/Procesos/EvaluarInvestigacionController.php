<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\PropuestaEvaluadaEvent;
use App\Events\ProyectoEvaluadoEvent;
use App\Events\ProyectoAprobadoEvent;
use App\Events\AnteproyectoEnviadoRevisionEvent;
use App\Events\AnteproyectoEvaluadoEvent;
use App\Investigacion;
use App\InvestigacionRevision;
use App\ComponenteInvestigacion;
use TCPDF;


class EvaluarInvestigacionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    
    public function index(){
    	$opcion='evaluar investigación';
        
        $propuestas_investigacion = Investigacion::select('investigacion.*','investigacion_estado.descripcion as descripcion_estado_tutor')
                ->join('investigacion_tutor', 'investigacion.id', '=', 'investigacion_tutor.id_investigacion')
                ->join('users', 'investigacion_tutor.id_user', '=', 'users.id')
                ->join('investigacion_estado', 'investigacion_tutor.estado_id', '=', 'investigacion_estado.id')
                ->Where(function($query) {
                    $query->orwhere('tipo_investigacion_id','=', 1)
                        ->orwhere('tipo_investigacion_id','=', 2)
                        ->orwhere('tipo_investigacion_id','=', 3); 
                      })
                ->where('users.id', '=', auth()->user()->id)
                ->where('investigacion.estado_id', '=', 4)  
                ->distinct()
                ->paginate(10);

    	return view('Procesos.EvaluarInvestigacion.index',compact('opcion','propuestas_investigacion'));
    }

    public function edit(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->EsTutorAsignadoAInvestigacion(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es un tutor asignado a la investigación a consultar');
        }
        
        if($propuesta_investigacion->estado_id === 1 || $propuesta_investigacion->estado_id === 2 || $propuesta_investigacion->estado_id === 3 || $propuesta_investigacion->estado_id === 5 || $propuesta_investigacion->estado_id === 6 || $propuesta_investigacion->estado_id === 7 || $propuesta_investigacion->estado_id === 8  || $propuesta_investigacion->estado_id === 10  || $propuesta_investigacion->estado_id === 11 || $propuesta_investigacion->estado_id === 12 || $propuesta_investigacion->estado_id === 13 || $propuesta_investigacion->estado_id === 14){
            return redirect()->route('home')->with('InfoMessage', 'Solo debe evaluar una investigación que esté pendiente de revisión');
        }

        $opcion='evaluar investigación';

        $componentes_investigacion = ComponenteInvestigacion::where('id_investigacion',$propuesta_investigacion->id)->get();

        return view('Procesos.EvaluarInvestigacion.edit',  compact('opcion','propuesta_investigacion','componentes_investigacion'));
    }

    public function update(Investigacion $propuesta_investigacion)
    {   
        if(!$propuesta_investigacion->EsTutorAsignadoAInvestigacion(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es un tutor asignado a la investigación a consultar');
        }

        if($propuesta_investigacion->estado_id === 1 || $propuesta_investigacion->estado_id === 2 || $propuesta_investigacion->estado_id === 3 || $propuesta_investigacion->estado_id === 5 || $propuesta_investigacion->estado_id === 6 || $propuesta_investigacion->estado_id === 7 || $propuesta_investigacion->estado_id === 8  || $propuesta_investigacion->estado_id === 10  || $propuesta_investigacion->estado_id === 11 || $propuesta_investigacion->estado_id === 12 || $propuesta_investigacion->estado_id === 13 || $propuesta_investigacion->estado_id === 14){
            return redirect()->route('home')->with('InfoMessage', 'Solo debe evaluar una investigación que esté pendiente de revisión');
        }

        $data = request()->validate([
            'evaluacion' => 'required',
        ], [
            'evaluacion.required' => 'Debe indicar un estado de evaluación',
        ]);

        if(($propuesta_investigacion->tipo_investigacion_id===2 || $propuesta_investigacion->tipo_investigacion_id===3) && (request()->evaluacion==6 || request()->evaluacion==7)){
            
            if(!request()->has('archivorevision')){
                return back()->with('InfoMessage', 'Para no aprobar la investigación, debe cargar un archivo de revisión.');                
            }
        }
        
        try {
        //Inicio de transaccion
        DB::transaction(function () use ($propuesta_investigacion, $data){

        if(($propuesta_investigacion->tipo_investigacion_id===2 || $propuesta_investigacion->tipo_investigacion_id===3) && (request()->evaluacion==6 || request()->evaluacion==7) && request()->has('archivorevision')){
            $path = Storage::disk('local')->putFile('documentos/revision/propuesta/'.$propuesta_investigacion->id,  request()->file('archivorevision'), 'private');
            $dataFile['nombrearchivo'] = request()->file('archivorevision')->getClientOriginalName();
            $dataFile['rutaarchivo'] = $path;
            $dataFile['investigacion_id'] = $propuesta_investigacion->id;

            InvestigacionRevision::create([
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo'],
                'investigacion_id' => $dataFile['investigacion_id'],
            ]);
        }

        if($propuesta_investigacion->tipo_investigacion_id===1 && ($data['evaluacion']==6 || $data['evaluacion']==7)){
            $contador_posicion = 0;
            foreach(request()->idComponenteObservacion as $ComponenteObservacion) {
                if(request()->observacion[$contador_posicion]){
                    DB::table('componentes_observacion')->insert([
                        'id_componente_investigacion' => $ComponenteObservacion,
                        'texto'=>request()->observacion[$contador_posicion],
                        'id_user' => auth()->user()->id,
                        'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                        'updated_at' => \Carbon\Carbon::now()->toDateTimeString()
                    ]); 

                    DB::table('componentes_investigacion')
                        ->where('id', $ComponenteObservacion)
                        ->update(['id_estado' => 6]);       
                }
                $contador_posicion=$contador_posicion+1;
            }
        }

        if($data['evaluacion']==5){

            DB::table('investigacion_tutor')
                  ->where('id_investigacion', $propuesta_investigacion->id)
                  ->where('id_user', auth()->user()->id)
                  ->update(['estado_id' => $data['evaluacion']]);

            //Empieza autorización
            if(!request()->has('chkaprobarsinautorizar')) {
            // create new PDF document
            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // set document information
            $pdf->setCreator(PDF_CREATOR);
            $pdf->setAuthor(auth()->user()->name);
            $pdf->setTitle('Certificado de aprobación de investigación');
            $pdf->setSubject('Certificado de aprobación');
            $pdf->setKeywords('Certificado, Investigacion, Aprobacion');
            
            $logo='';
            if(Storage::disk('public')->exists(\App\ParametrosSistema::where('codigo','imgdoc')->pluck('valor')[0])){
                $logo=\App\ParametrosSistema::where('codigo','imgdoc')->pluck('valor')[0];
            }else{
                $logo='img/logopordefecto.png';
            }

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
                require_once(dirname(__FILE__).'/lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // set certificate file
            $certificate = Storage::disk('public')->putFileAs('documentos/firmas/investigacion/'.$propuesta_investigacion->id.'/'.auth()->user()->id,  request()->file('archivocertificado'), request()->file('archivocertificado')->getClientOriginalName());
            $privatekey = Storage::disk('public')->putFileAs('documentos/firmas/investigacion/'.$propuesta_investigacion->id.'/'.auth()->user()->id,  request()->file('archivollaveprivada'), request()->file('archivollaveprivada')->getClientOriginalName());

            // set additional information
            $info = array(
                'Name' => 'Certificado de aprobación',
                'Location' => 'SisProDoc',
                'Reason' => 'Certificar',
                'ContactInfo' => config('app.url'),
                );

            // set document signature
            $pdf->setSignature('file://'.$certificate, 'file://'.$privatekey, request()->clave, '', 2, $info);

            // set font
            $pdf->setFont('helvetica', '', 12);

            // add a page
            $pdf->AddPage();

            $responsables ='';
            $idresponsables ='';
            $titulo='';

            $path = 'documentos/autorizacion/propuesta/'.$propuesta_investigacion->id.'autorizacion'.auth()->user()->id.'.pdf';

            if($propuesta_investigacion->tipo_investigacion_id===1 ){
                $titulo='Aprobacion de propuesta de investigación';
                $path = 'documentos/autorizacion/propuesta/'.$propuesta_investigacion->id.'autorizacion'.auth()->user()->id.'.pdf';
            }

            if($propuesta_investigacion->tipo_investigacion_id===2 ){
                $titulo='Aprobacion de anteproyecto investigación';
                $path = 'documentos/autorizacion/anteproyecto/'.$propuesta_investigacion->id.'autorizacion'.auth()->user()->id.'.pdf';
            }

            if($propuesta_investigacion->tipo_investigacion_id===3 ){
                $titulo='Aprobacion de proyecto de investigación';
                $path = 'documentos/autorizacion/proyecto/'.$propuesta_investigacion->id.'autorizacion'.auth()->user()->id.'.pdf';
            }

            foreach($propuesta_investigacion->usuarios as $usuario){
              $responsables = $responsables.$usuario->name.' - '.$usuario->email.'; ';
              $idresponsables = $idresponsables.$usuario->id.'; ';
            }
            

            // print a line of text
            $text = '<h2>'.$titulo.'</h2>

            <table >
                <thead >
                    <tr>
                        <th scope="col" style="background-color: rgb(238, 238, 238); text-align: center;">Documento relacionado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><p>T&iacute;tulo:&nbsp;'.$propuesta_investigacion->titulo.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Responsables: '.$responsables.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Identificador de documento: '.$propuesta_investigacion->id.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Identificador de responsables: '.$idresponsables.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Autorizante: '.auth()->user()->name.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Correo electr&oacute;nico de autorizante: '.auth()->user()->email.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Identificador de autorizante: '.auth()->user()->id.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Fecha: '.\Carbon\Carbon::now()->toDateTimeString().'</p></td>
                    </tr>
                </tbody>
             </table>
             ';
            
            $pdf->writeHTML($text, false, 0, false, 0);
 


            Storage::disk('local')->put($path,  $pdf->Output('', 'S'), 'private');
            $dataFile['nombrearchivo'] = $titulo;
            $dataFile['rutaarchivo'] = $path;
            $dataFile['investigacion_id'] = $propuesta_investigacion->id;

            DB::table('archivo_investigacion_autorizacion')->insert(
                ['investigacion_id' => $propuesta_investigacion->id, 
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo'],
                'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
            );

            Storage::disk('public')->delete($certificate);
            Storage::disk('public')->delete($privatekey);

            }//Termina autorización

            $idusers = [];
            if(($propuesta_investigacion->tipo_investigacion_id===1 || $propuesta_investigacion->tipo_investigacion_id==2) && !$propuesta_investigacion->tieneTutorPendienteEvaluar(auth()->user()->id)){
                foreach($propuesta_investigacion->usuarios()->get() as $user){
                    $idusers[]=$user->id;
                }

                $tipo_investigacion_crear=2;

                if($propuesta_investigacion->tipo_investigacion_id===2 ){
                    $tipo_investigacion_crear=3;
                }

                $anteproyecto = Investigacion::create([
                    'titulo' => $propuesta_investigacion->titulo,
                    'tema_propuesto_id' => $propuesta_investigacion->tema_propuesto_id,
                    'tipo_investigacion_id' => $tipo_investigacion_crear,
                    'estado_id' => 1
                ]);

                $anteproyecto->usuarios()->attach($idusers); 

                $investigacion_tutores = \App\User::select('investigacion_tutor.*')
                        ->join('investigacion_tutor', 'users.id', '=', 'investigacion_tutor.id_user')
                        ->join('investigacion', 'investigacion_tutor.id_investigacion', '=', 'investigacion.id')
                        ->where('investigacion.id', '=', $propuesta_investigacion->id)
                        ->distinct()
                        ->get();

                foreach($investigacion_tutores as $investigacion_tutor) {
                    DB::table('investigacion_tutor')->insert([
                        'id_investigacion' => $anteproyecto->id,
                        'id_user'=>$investigacion_tutor->id_user,
                        'id_tipo'=>$investigacion_tutor->id_tipo,
                        'estado_id'=>4
                    ]);
                }
            }

            if($propuesta_investigacion->tipo_investigacion_id==2){
                event(new AnteproyectoEnviadoRevisionEvent($propuesta_investigacion));
            }

            if($propuesta_investigacion->tipo_investigacion_id==3){
                event(new ProyectoAprobadoEvent($propuesta_investigacion));
            }
        }
        

        if($data['evaluacion']!=5 || ($data['evaluacion']==5 && !$propuesta_investigacion->tieneTutorPendienteEvaluar(auth()->user()->id))){
            $propuesta_investigacion->update([
                'estado_id' => $data['evaluacion']
            ]);
        }

        if($propuesta_investigacion->tipo_investigacion_id==1){
            event(new PropuestaEvaluadaEvent($propuesta_investigacion));
        }

        if($propuesta_investigacion->tipo_investigacion_id==2){
            event(new AnteproyectoEvaluadoEvent($propuesta_investigacion));
        }

        if($propuesta_investigacion->tipo_investigacion_id==3){
            event(new ProyectoEvaluadoEvent($propuesta_investigacion));
        }
            
        });//Fin de transaccion

        return redirect()->route('EvaluarInvestigacion.index')->with('SuccessMessage','Investigación evaluada.');
        } catch (\Exception $e) {
            return back()->with('InfoMessage', 'Inconveniente con el certificado, llave privada y/o contraseña. Intente nuevamente o comuniquese con el administrador del sistema.');
        }
    }

    public function showpropuesta(Investigacion $propuesta_investigacion)
    {
        if(!$propuesta_investigacion->EsTutorAsignadoAInvestigacion(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es un tutor asignado a la investigación a consultar');
        }

        if($propuesta_investigacion->tipo_investigacion_id==1){
            $componentes_investigacion = $propuesta_investigacion->componentes_investigacion($propuesta_investigacion)->get();
            $usuarios = $propuesta_investigacion->usuarios()->get();
            $tema_propuesto= $propuesta_investigacion->tema_propuesto()->get();
            $parametros_sistema = \App\ParametrosSistema::get();

            $pdf = \PDF::loadView('PlantillaPdf.propuestainvestigacion', compact('propuesta_investigacion','componentes_investigacion', 'usuarios','tema_propuesto','parametros_sistema'));

            return $pdf->stream($propuesta_investigacion->titulo.'.pdf');
        }

        if($propuesta_investigacion->tipo_investigacion_id==2 || $propuesta_investigacion->tipo_investigacion_id==3){
            $investigacion_principal_document = $propuesta_investigacion::select('investigacion_principal_document.rutaarchivo','investigacion_principal_document.nombrearchivo')
                    ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                    ->where('investigacion.id', '=', $propuesta_investigacion->id)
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

    public function observacion(ComponenteInvestigacion $componente)
    {   
        $data = request()->validate([
            'evaluacion' => 'required',
        ], [
            'evaluacion.required' => 'Debe indicar un estado de evaluación',
        ]);

        $anteproyecto = Investigacion::create([
            'titulo' => $propuesta_investigacion->titulo,
            'tema_propuesto_codigo' => $propuesta_investigacion->tema_propuesto_codigo,
            'tipo_investigacion_id' => 2,
            'estado_id' => 1
        ]);


        return redirect()->route('EvaluarInvestigacion.index');
    }
}
