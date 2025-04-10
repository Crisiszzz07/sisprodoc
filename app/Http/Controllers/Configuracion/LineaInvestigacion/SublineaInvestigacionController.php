<?php

namespace App\Http\Controllers\Configuracion\LineaInvestigacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\SublineaInvestigacion;
use App\LineaInvestigacion;

class SublineaInvestigacionController extends Controller
{    
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:SublineaInvestigacion']);
    }
    
    public function index(){
    	$opcion='subsublinea de investigación';
        $sublineas_investigacion = SublineaInvestigacion::paginate(10);
        
    	return view('Configuracion.LineaInvestigacion.SublineaInvestigacion.index',compact('opcion','sublineas_investigacion'));
    }

    public function show(SublineaInvestigacion $sublinea_investigacion)
    {
        $opcion='sublinea de investigación';
        $linea_investigacion='';

        if ($sublinea_investigacion->lineaInvestigacion) {
            $linea_investigacion=$sublinea_investigacion->lineaInvestigacion;
        }

        return view('Configuracion.LineaInvestigacion.SublineaInvestigacion.show', compact('opcion','sublinea_investigacion','linea_investigacion'));
    }

    public function create(){
    	$opcion='sublinea de investigación';
        $lineas_investigacion = LineaInvestigacion::get()->where('activo', '=', 1);

    	return view('Configuracion.LineaInvestigacion.SublineaInvestigacion.create',compact('opcion', 'lineas_investigacion'));
    }

    public function store(){
    	
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '', 
            'lineainvestigacionseleccionada'=> 'required', 
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
            'lineainvestigacionseleccionada.required' => 'Debe seleccionar una linea de investigación'
        ]);

        $data['activo']= request()->has('activo');

        SublineaInvestigacion::create([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'activo' => $data['activo'],
            'linea_investigacion_id'=> $data['lineainvestigacionseleccionada'],
        ]);

        return redirect()->route('SublineaInvestigacion.index')->with('SuccessMessage','Sublinea de investigación creada correctamente.');
    }

    public function edit(SublineaInvestigacion $sublinea_investigacion)
    {
        $opcion='sublinea de investigación';
        $lineas_investigacion = LineaInvestigacion::get()->where('activo', '=', 1);

        return view('Configuracion.LineaInvestigacion.SublineaInvestigacion.edit', compact('opcion','sublinea_investigacion','lineas_investigacion'));
    }

    public function update(SublineaInvestigacion $sublinea_investigacion)
    {
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '', 
            'lineainvestigacionseleccionada'=> 'required', 
        ], [
            'lineainvestigacionseleccionada.required' => 'Debe seleccionar una linea de investigación'
        ]);

        $data['activo']= request()->has('activo');

        $sublinea_investigacion->update([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'activo' => $data['activo'],
            'linea_investigacion_id'=> $data['lineainvestigacionseleccionada'],
        ]);

        return redirect()->route('SublineaInvestigacion.index')->with('UpdateMessage','Sublinea de investigación actualizada correctamente.');
    }

    public function destroy(SublineaInvestigacion $sublinea_investigacion)
    {
        $cantidadCamposInvestigacion=$sublinea_investigacion::select('campos_investigacion.*')
            ->from('campos_investigacion')
            ->where('sublinea_investigacion_id','=',$sublinea_investigacion->id)
            ->get()
            ->count();

        if($cantidadCamposInvestigacion>0){
            return redirect()->route('SublineaInvestigacion.index')->with('InfoMessage', 'Existen campos de investigación asociados a la sublinea de investigación. No se eliminó,');
        }
        $sublinea_investigacion->delete();

        return redirect()->route('SublineaInvestigacion.index')->with('SuccessMessage','Sublinea de investigación eliminada correctamente.');
    }
}
