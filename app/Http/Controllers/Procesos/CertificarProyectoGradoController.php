<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\ProyectoCertificadoEvent;
use App\Investigacion;
use App\HistoricoInvestigacion;

class CertificarProyectoGradoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:CertificarProyectoGrado']);
    }

    public function index(){
        $opcion='certificar proyecto de grado';
        $proyectos = Investigacion::where('estado_id', '=', 10)
            ->where('tipo_investigacion_id', '=', 3)
            ->paginate(10);

        return view('Procesos.CertificarProyectoGrado.index',compact('opcion','proyectos'));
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
        if($proyecto->estado_id === 1 || $proyecto->estado_id === 2 || $proyecto->estado_id === 3 || $proyecto->estado_id === 4 || $proyecto->estado_id === 5 || $proyecto->estado_id === 6 || $proyecto->estado_id === 7 || $proyecto->estado_id === 8 || $proyecto->estado_id === 9){
            return redirect()->route('home')->with('InfoMessage', 'Solo debe certificar un proyecto de grado con aprobado finalizado.');
        }

        $opcion='certifica proyecto de grado';

        return view('Procesos.CertificarProyectoGrado.edit',  compact('opcion','proyecto'));
    }

    public function update(Investigacion $proyecto)
    {            
        if($proyecto->estado_id === 1 || $proyecto->estado_id === 2 || $proyecto->estado_id === 3 || $proyecto->estado_id === 4 || $proyecto->estado_id === 5 || $proyecto->estado_id === 6 || $proyecto->estado_id === 7 || $proyecto->estado_id === 8 || $proyecto->estado_id === 9){
            return redirect()->route('home')->with('InfoMessage', 'Solo debe certificar un proyecto de grado con jurados asignados.');
        }


        if(!(request()->has('archivocertificado'))){
            return back()->with('InfoMessage', 'Para certificar un proyecto de grado, debe cargar un archivo de certificación.');
        }

        //Inicio de transaccion
        DB::transaction(function () use ($proyecto) {

        if($proyecto->estado_id==10){            
            if(request()->has('archivocertificado')){

                $anno = \App\PeriodoAcademico::pluck('anno')[0];
                $periodo = \App\PeriodoAcademico::pluck('periodo')[0];                    
                $area = $proyecto::select('campos_investigacion.nombre')
                        ->join('temas_propuestos', 'investigacion.tema_propuesto_id', '=', 'temas_propuestos.id')
                        ->join('campos_investigacion', 'temas_propuestos.campo_investigacion_id', '=', 'campos_investigacion.id')
                        ->where('investigacion.id', '=', $proyecto->id)
                        ->get()            
                        ->last()->nombre;
                $empresa = '';
                $autores = '';
                $asesor_metodologico = '';
                $asesor_disciplinar = '';  
                $jurados = '';
                $cita = '';

                foreach($proyecto->usuarios()->get() as $user){
                    if($autores===''){
                        $autores = $user->name;
                    }else{
                        $autores=$autores.', '.$user->name;
                    }
                }

                foreach($proyecto::select('users.name')
                        ->join('investigacion_tutor', 'investigacion.id', '=', 'investigacion_tutor.id_investigacion')
                        ->join('users', 'investigacion_tutor.id_user', '=', 'users.id')
                        ->where('investigacion.id', '=', $proyecto->id)
                        ->where('investigacion_tutor.id_tipo', '=', 2)
                        ->get() as $tutor){
                    if($asesor_disciplinar===''){
                        $asesor_disciplinar = $tutor->name;
                    }else{
                        $asesor_disciplinar=$asesor_disciplinar.', '.$tutor->name;
                    }
                }

                foreach($proyecto::select('users.name')
                        ->join('investigacion_jurado', 'investigacion.id', '=', 'investigacion_jurado.id_investigacion')
                        ->join('users', 'investigacion_jurado.id_user', '=', 'users.id')
                        ->where('investigacion.id', '=', $proyecto->id)
                        ->get() as $jurado){
                    if($jurados===''){
                        $jurados = $jurado->name;
                    }else{
                        $jurados=$jurados.', '.$jurado->name;
                    }
                }

                $historico_investigacion = HistoricoInvestigacion::create([
                    'anno' => $anno,
                    'periodo' => $periodo, 
                    'area'=> $area, 
                    'empresa'=>$empresa, 
                    'nombre_trabajo_grado'=>$proyecto->titulo, 
                    'autores'=>$autores, 
                    'asesor_metodologico'=>$asesor_metodologico, 
                    'asesor_disciplinar'=>$asesor_disciplinar, 
                    'jurado'=>$jurados, 
                    'cita'=>$cita, 
                    'tipo_investigacion_id'=>3
                ]);
                

                if(request()->has('archivosadicionalescargar')){
                    foreach(request()->file('archivosadicionalescargar') as $archivoadicional){
                        $path = Storage::disk('local')->putFile('documentos/historico/adicional/proyecto/'.$historico_investigacion->id, $archivoadicional, 'private');
                        $dataFile['nombrearchivo'] = $archivoadicional->getClientOriginalName();
                        $dataFile['rutaarchivo'] = $path;

                        DB::table('archivo_historico_investigacion_adicional')->insert(
                            ['historico_id' => $historico_investigacion->id, 
                            'nombrearchivo' => $dataFile['nombrearchivo'],
                            'rutaarchivo' => $dataFile['rutaarchivo'],
                            'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                            'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
                        );
                    }
                }

                if(request()->has('archivocertificado')){
                    $path = Storage::disk('local')->putFile('documentos/historico/autorizacion/proyecto/'.$historico_investigacion->id,  request()->file('archivocertificado'), 'private');
                    $dataFile['nombrearchivo'] = request()->file('archivocertificado')->getClientOriginalName();
                    $dataFile['rutaarchivo'] = $path;

                    DB::table('archivo_historico_investigacion_certificado')->insert(
                        ['historico_id' => $historico_investigacion->id, 
                        'nombrearchivo' => $dataFile['nombrearchivo'],
                        'rutaarchivo' => $dataFile['rutaarchivo'],
                        'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                        'updated_at' => \Carbon\Carbon::now()->toDateTimeString()]
                    );

                    $proyecto->update([
                        'estado_id' => 11
                    ]);
                }

                $document=$proyecto::select('investigacion_principal_document.*')
                    ->join('investigacion_principal_document', 'investigacion.id', '=', 'investigacion_principal_document.investigacion_id')
                    ->where('investigacion.id', '=', $proyecto->id)
                    ->get()
                    ->last();

                $destinoarchivo = 'documentos/historico/principal/proyecto/'.$historico_investigacion->id.'/'.$document->nombrearchivo;
                Storage::disk('local')->copy($document->rutaarchivo,$destinoarchivo);

                $dataFile['nombrearchivo'] = $document->nombrearchivo;
                $dataFile['rutaarchivo'] = $destinoarchivo;

                DB::table('archivo_historico_investigacion_principal')->insert([
                    'historico_id' => $historico_investigacion->id,
                    'nombrearchivo' => $dataFile['nombrearchivo'],
                    'rutaarchivo' => $dataFile['rutaarchivo'],
                    'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
                    'updated_at' => \Carbon\Carbon::now()->toDateTimeString()
                ]);

                event(new ProyectoCertificadoEvent($proyecto));
            }
        }

        });//Fin de transaccion

        return redirect()->route('CertificarProyectoGrado.index')->with('SuccessMessage','Proyecto de grado certificado.');
    }
}
