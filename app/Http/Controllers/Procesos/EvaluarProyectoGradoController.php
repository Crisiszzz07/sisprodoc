<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\ProyectoEvaluadoEvent;
use App\Events\ProyectoAprobadoEvent;
use App\Investigacion;
use TCPDF;

class EvaluarProyectoGradoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(){
        $opcion='evaluar proyecto de grado';
        $proyectos = Investigacion::select('investigacion.*','investigacion_estado.descripcion as descripcion_estado_jurado')
            ->join('investigacion_jurado', 'investigacion.id', '=', 'investigacion_jurado.id_investigacion')
            ->join('investigacion_estado', 'investigacion_jurado.estado_id', '=', 'investigacion_estado.id')
            ->Where(function($query) {
            $query->orwhere('investigacion.estado_id','=', 9)
                  ->orwhere('investigacion.estado_id','=', 13)
                  ->orwhere('investigacion.estado_id','=', 14);
            })
            ->where('tipo_investigacion_id', '=', 3)
            ->where('investigacion_jurado.id_user', '=', auth()->user()->id)
            ->paginate(10);

        return view('Procesos.EvaluarProyectoGrado.index',compact('opcion','proyectos'));
    }

    public function showproyecto(Investigacion $proyecto)
    {
        $investigacion_principal_document = $proyecto::select('investigacion_principal_document.rutaarchivo','investigacion_principal_document.nombrearchivo')
                ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                ->where('investigacion.id', '=', $proyecto->id)
                ->get()            
                ->last();

        if(Storage::disk('local')->exists($investigacion_principal_document->rutaarchivo)){
            return Storage::response($investigacion_principal_document->rutaarchivo, $investigacion_principal_document->nombrearchivo);            
        }else{
            return redirect('/')->with('InfoMessage', 'Documento no encontrado.');            
        }
    }

    public function edit(Investigacion $proyecto)
    {
        if($proyecto->estado_id === 1 || $proyecto->estado_id === 2 || $proyecto->estado_id === 3 || $proyecto->estado_id === 4 || $proyecto->estado_id === 5 || $proyecto->estado_id === 6 || $proyecto->estado_id === 7 || $proyecto->estado_id === 8  || $proyecto->estado_id === 10  || $proyecto->estado_id === 11){
            return redirect()->route('home')->with('InfoMessage', 'No debe evaluar un proyecto de grado con el estado actual.');
        }

        if(!$proyecto->EsJuradoAsignadoAInvestigacion(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es un jurado asignado a la investigación a evaluar');
        }

        $opcion='evaluar proyecto de grado';

        return view('Procesos.EvaluarProyectoGrado.edit',  compact('opcion','proyecto'));
    }

    public function update(Investigacion $proyecto)
    {   
        if($proyecto->estado_id === 1 || $proyecto->estado_id === 2 || $proyecto->estado_id === 3 || $proyecto->estado_id === 4 || $proyecto->estado_id === 5 || $proyecto->estado_id === 6 || $proyecto->estado_id === 7 || $proyecto->estado_id === 8  || $proyecto->estado_id === 10  || $proyecto->estado_id === 11){
            return redirect()->route('home')->with('InfoMessage', 'No debe evaluar un proyecto de grado con el estado actual.');
        }

        if(!$proyecto->EsJuradoAsignadoAInvestigacion(auth()->user()->id)){
            return redirect()->route('home')->with('InfoMessage', 'No es un jurado asignado a la investigación a evaluar');
        }

        $data = request()->validate([
            'evaluacion' => 'required',
        ], [
            'evaluacion.required' => 'Debe indicar un estado de evaluación',
        ]);

        if((request()->evaluacion==6 || request()->evaluacion==13)){
            
            if(!request()->has('archivorevision')){
                return back()->with('InfoMessage', 'Para no aprobar la investigación, debe cargar un archivo de revisión.');                
            }
        }

        try {

        //Inicio de transaccion
        DB::transaction(function () use ($proyecto, $data) {
        
        if((request()->evaluacion==6 || request()->evaluacion==13) && request()->has('archivorevision')){
            $path = Storage::disk('local')->putFile('documentos/revision/proyecto/'.$proyecto->id,  request()->file('archivorevision'), 'private');
            $dataFile['nombrearchivo'] = request()->file('archivorevision')->getClientOriginalName();
            $dataFile['rutaarchivo'] = $path;
            $dataFile['investigacion_id'] = $proyecto->id;

            InvestigacionRevision::create([
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo'],
                'investigacion_id' => $dataFile['investigacion_id'],
            ]);
        }

        if($data['evaluacion']==10){
            //Empieza autorización
            if(!request()->has('chkaprobarsinautorizar')) {
            // create new PDF document
            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // set document information
            $pdf->setCreator(PDF_CREATOR);
            $pdf->setAuthor(auth()->user()->name);
            $pdf->setTitle('Certificado de visto bueno por parte de los jurados de la investigación');
            $pdf->setSubject('Certificado de visto bueno de jurados');
            $pdf->setKeywords('Certificado, Investigacion, Aprobacion, Jurado');
            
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
            $certificate = Storage::disk('public')->putFileAs('documentos/firmas/investigacion/'.$proyecto->id.'/'.auth()->user()->id,  request()->file('archivocertificado'), request()->file('archivocertificado')->getClientOriginalName());
            $privatekey = Storage::disk('public')->putFileAs('documentos/firmas/investigacion/'.$proyecto->id.'/'.auth()->user()->id,  request()->file('archivollaveprivada'), request()->file('archivollaveprivada')->getClientOriginalName());

            // set additional information
            $info = array(
                'Name' => 'Certificado de visto bueno por parte de los jurados',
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

            $path = 'documentos/vistobueno/proyecto/'.$proyecto->id.'vistobuenojurado'.auth()->user()->id.'.pdf';
            $titulo='Visto bueno de proyecto de investigación';

            foreach($proyecto->usuarios as $usuario){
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
                        <td><p>T&iacute;tulo:&nbsp;'.$proyecto->titulo.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Responsables: '.$responsables.'</p></td>
                    </tr>
                    <tr>
                        <td><p>Identificador de documento: '.$proyecto->id.'</p></td>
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
            $dataFile['investigacion_id'] = $proyecto->id;

            DB::table('archivo_investigacion_autorizacion')->insert(
                ['investigacion_id' => $proyecto->id, 
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo'],
                'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
            );

            Storage::disk('public')->delete($certificate);
            Storage::disk('public')->delete($privatekey);

            }//Termina autorización

            event(new ProyectoAprobadoEvent($proyecto));
        }

        DB::table('investigacion_jurado')
              ->where('id_investigacion', $proyecto->id)
              ->where('id_user', auth()->user()->id)
              ->update(['estado_id' => $data['evaluacion']]);

        if($data['evaluacion']!=10 || ($data['evaluacion']==10 && !$proyecto->tieneJuradoPendienteEvaluar(auth()->user()->id))){
            $proyecto->update([
                'estado_id' => $data['evaluacion']
            ]);
        }

        event(new ProyectoEvaluadoEvent($proyecto));

        });//Fin de transaccion

        return redirect()->route('EvaluarProyectoGrado.index')->with('SuccessMessage','Proyecto de grado evaluado.');
        
        } catch (\Exception $e) {
            return back()->with('InfoMessage', 'Inconveniente con el certificado, llave privada y/o contraseña. Intente nuevamente o comuniquese con el administrador del sistema.');
        }
    }
}
