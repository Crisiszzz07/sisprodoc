<?php

namespace App\Http\Controllers\Procesos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\HistoricoInvestigacion;
use App\TipoInvestigacion;
use App\Area;
use App\Imports\HistoricoInvestigacionImport;
use Maatwebsite\Excel\Facades\Excel;

class HistoricoInvestigacionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:HistoricoInvestigacion']);
    }
    
    public function index(){
    	$opcion='histórico de investigación';
        $historico_investigaciones = HistoricoInvestigacion::paginate(10);
        
    	return view('Procesos.HistoricoInvestigacion.index',compact('opcion','historico_investigaciones'));
    }

    public function show(HistoricoInvestigacion $historico_investigacion)
    {
        $opcion='historico investigacion';
        $tipo_investigacion=$historico_investigacion->lineaInvestigacion;


        return view('Procesos.HistoricoInvestigacion.show', compact('opcion','historico_investigacion','tipo_investigacion'));
    }

    public function create(){
    	$opcion='historico investigacion';
        $tipos_investigacion = TipoInvestigacion::get();
        $areas = Area::get();

    	return view('Procesos.HistoricoInvestigacion.create',compact('opcion', 'tipos_investigacion','areas'));
    }

    public function store(){
    	
        $data = request()->validate([
            'anno' => 'required|numeric|min:1000',
            'periodo' => 'required|numeric|min:1', 
            'area'=> 'required', 
            'empresa'=>'', 
            'nombre_trabajo_grado'=>'required', 
            'autores'=>'required', 
            'asesor_metodologico'=>'', 
            'asesor_disciplinar'=>'', 
            'jurado'=>'', 
            'cita'=>'', 
        ], [
            'anno.required' => 'El campo año es obligatorio',
            'periodo.required' => 'El campo periodo es obligatorio',
            'area.required' => 'Debe seleccionar un area',
            'nombre_trabajo_grado.required' => 'Debe indicar el nombre del trabajo de grado',
            'autores.required' => 'Debe indicar los autores del trabajo de grado',
            'cita.required' => 'El campo cita es obligatorio',
        ]);

        //Inicio de transaccion
        DB::transaction(function () use ($data) {

        $historico_investigacion = HistoricoInvestigacion::create([
            'anno' => $data['anno'],
            'periodo' => $data['periodo'], 
            'area'=> $data['area'], 
            'empresa'=>$data['empresa'], 
            'nombre_trabajo_grado'=>$data['nombre_trabajo_grado'], 
            'autores'=>$data['autores'], 
            'asesor_metodologico'=>$data['asesor_metodologico'], 
            'asesor_disciplinar'=>$data['asesor_disciplinar'], 
            'jurado'=>$data['jurado'], 
            'cita'=>$data['cita'], 
            'tipo_investigacion_id'=>3
        ]);

        if(request()->has('archivoprincipal')){
            $path = Storage::disk('local')->putFile('documentos/historico/principal/proyecto/'.$historico_investigacion->id,  request()->file('archivoprincipal'), 'private');
            $dataFile['nombrearchivo'] = request()->file('archivoprincipal')->getClientOriginalName();
            $dataFile['rutaarchivo'] = $path;
            $dataFile['historico_id'] = $historico_investigacion->id;

            DB::table('archivo_historico_investigacion_principal')->insert([
                'historico_id' => $historico_investigacion->id,
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo']
            ]);
        }

        if(request()->has('archivosadicionales')){
            foreach (request()->file("archivosadicionales") as $archivoadicional) {
                $path = Storage::disk('local')->putFile('documentos/historico/adicional/proyecto/'.$historico_investigacion->id,$archivoadicional , 'private');
                $dataFile['nombrearchivo'] = $archivoadicional->getClientOriginalName();
                $dataFile['rutaarchivo'] = $path;
                $dataFile['historico_id'] = $historico_investigacion->id;

                DB::table('archivo_historico_investigacion_adicional')->insert([
                    'historico_id' => $historico_investigacion->id,
                    'nombrearchivo' => $dataFile['nombrearchivo'],
                    'rutaarchivo' => $dataFile['rutaarchivo']
                ]);
            }
        }

        });//Fin de transaccion
        
        return redirect()->route('HistoricoInvestigacion.index');
    }

    public function edit(HistoricoInvestigacion $historico_investigacion)
    {
        $opcion='historico investigacion';
        $areas = Area::get();

        return view('Procesos.HistoricoInvestigacion.edit', compact('opcion','historico_investigacion','areas'));
    }

    public function update(HistoricoInvestigacion $historico_investigacion)
    {
        $data = request()->validate([
            'anno' => 'required|numeric|min:1000',
            'periodo' => 'required|numeric|min:1', 
            'area'=> 'required', 
            'empresa'=>'', 
            'nombre_trabajo_grado'=>'required', 
            'autores'=>'required', 
            'asesor_metodologico'=>'', 
            'asesor_disciplinar'=>'', 
            'jurado'=>'', 
            'cita'=>'', 
        ], [
            'anno.required' => 'El campo año es obligatorio',
            'periodo.required' => 'El campo periodo es obligatorio',
            'area.required' => 'Debe seleccionar un area',
            'nombre_trabajo_grado.required' => 'Debe indicar el nombre del trabajo de grado',
            'autores.required' => 'Debe indicar los autores del trabajo de grado',
            'cita.required' => 'El campo cita es obligatorio',
        ]);

        //Inicio de transaccion
        DB::transaction(function () use ($historico_investigacion, $data) {
            
        if(request()->has('archivoprincipal')){
            $path = Storage::disk('local')->putFile('documentos/historico/investigacion/principal/'.$historico_investigacion->id,  request()->file('archivoprincipal'), 'private');
            $dataFile['nombrearchivo'] = request()->file('archivoprincipal')->getClientOriginalName();
            $dataFile['rutaarchivo'] = $path;
            $dataFile['historico_id'] = $historico_investigacion->id;

            DB::table('archivo_historico_investigacion_principal')->insert([
                'historico_id' => $historico_investigacion->id,
                'nombrearchivo' => $dataFile['nombrearchivo'],
                'rutaarchivo' => $dataFile['rutaarchivo']
            ]);
        }

        if(request()->has('archivosadicionales')){
            foreach (request()->file("archivosadicionales") as $archivoadicional) {
                $path = Storage::disk('local')->putFile('documentos/historico/investigacion/adicional/'.$historico_investigacion->id,$archivoadicional , 'private');
                $dataFile['nombrearchivo'] = $archivoadicional->getClientOriginalName();
                $dataFile['rutaarchivo'] = $path;
                $dataFile['historico_id'] = $historico_investigacion->id;

                DB::table('archivo_historico_investigacion_adicional')->insert([
                    'historico_id' => $historico_investigacion->id,
                    'nombrearchivo' => $dataFile['nombrearchivo'],
                    'rutaarchivo' => $dataFile['rutaarchivo']
                ]);
            }
        }

        $historico_investigacion->update([
            'anno' => $data['anno'],
            'periodo' => $data['periodo'], 
            'area'=> $data['area'], 
            'empresa'=>$data['empresa'], 
            'nombre_trabajo_grado'=>$data['nombre_trabajo_grado'], 
            'autores'=>$data['autores'], 
            'asesor_metodologico'=>$data['asesor_metodologico'], 
            'asesor_disciplinar'=>$data['asesor_disciplinar'], 
            'jurado'=>$data['jurado'], 
            'cita'=>$data['cita'], 
            'tipo_investigacion_id'=>3
        ]);

        });//Fin de transaccion

        return redirect()->route('HistoricoInvestigacion.index');
    }

    /**
     * Show the form for download the specified historico_investigacion.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function download(HistoricoInvestigacion $historico_investigacion)
    {
        $archivo=$historico_investigacion::select('archivo_historico_investigacion_principal.rutaarchivo','archivo_historico_investigacion_principal.nombrearchivo')
                ->from('archivo_historico_investigacion_principal')
                ->where('archivo_historico_investigacion_principal.historico_id', '=', $historico_investigacion->id)
                ->get()->last(); 

        if(Storage::disk('local')->exists($archivo->rutaarchivo)){
            return Storage::response($archivo->rutaarchivo, $archivo->nombrearchivo);            
        }else{
            return redirect('/');            
        }
    }

    /**
     * Show the form for download the specified historico_investigacion.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function downloadadicional(Int $id_adicional)
    {
        $archivo=auth()->user()::select('archivo_historico_investigacion_adicional.rutaarchivo','archivo_historico_investigacion_adicional.nombrearchivo')
                ->from('archivo_historico_investigacion_adicional')
                ->where('archivo_historico_investigacion_adicional.id', '=', $id_adicional)
                ->get()->last(); 

        if(Storage::disk('local')->exists($archivo->rutaarchivo)){
            return Storage::response($archivo->rutaarchivo, $archivo->nombrearchivo);            
        }else{
            return redirect('/');            
        }
    }

    public function destroy(HistoricoInvestigacion $historico_investigacion)
    {
        //$historico_investigacion->delete();//No se debería poder borrar un histórico

        return redirect()->route('HistoricoInvestigacion.index');
    }

    public function import()
    {
        if(request()->has('datosimportar')){
            Excel::import(new HistoricoInvestigacionImport, request()->file('datosimportar'));
        return redirect()->route('HistoricoInvestigacion.index')->with('SuccessMessage', 'Datos importados con exito.');
        }else{
            return back()->with('InfoMessage', 'Debe cargar un archivo con los datos a importar.');              
        }
    }

    public function downloadplantilla()
    {
        if(Storage::disk('local')->exists('documentos/historico/PlantillaHistoricoInvestigacion.xlsx')){
            return Storage::response('documentos/historico/PlantillaHistoricoInvestigacion.xlsx', 'Plantilla historico de investigacion.xlsx');            
        }else{
            return back()->with('InfoMessage', 'No se encontró plantilla. Comuniquese con el administrador del sistema');     
        }
    }
}
