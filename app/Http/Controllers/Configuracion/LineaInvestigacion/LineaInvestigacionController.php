<?php

namespace App\Http\Controllers\Configuracion\LineaInvestigacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\LineaInvestigacion;

class LineaInvestigacionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:LineaInvestigacion']);
    }
    
    public function index(){
    	$opcion='linea de investigación';
        $lineas_investigacion = LineaInvestigacion::paginate(10);
    	return view('Configuracion.LineaInvestigacion.LineaInvestigacion.index',compact('opcion','lineas_investigacion'));
    }

    public function show(LineaInvestigacion $linea_investigacion)
    {
        $opcion='linea de investigación';

        return view('Configuracion.LineaInvestigacion.LineaInvestigacion.show',  ['linea_investigacion' => $linea_investigacion], compact('opcion'));
    }

    public function create(){
    	$opcion='linea de investigación';

    	return view('Configuracion.LineaInvestigacion.LineaInvestigacion.create',compact('opcion'));
    }

    public function store(){
    	
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '', 
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
            'descripcion.required' => 'El campo descripción es obligatorio'
        ]);

        
        $data['activo']= request()->has('activo');

        LineaInvestigacion::create([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'activo' => $data['activo']
        ]);

        return redirect()->route('LineaInvestigacion.index')->with('SuccessMessage','Linea de investigación creada correctamente.');
    }

    public function edit(LineaInvestigacion $linea_investigacion)
    {
        $opcion='linea de investigación';

        return view('Configuracion.LineaInvestigacion.LineaInvestigacion.edit',  ['linea_investigacion' => $linea_investigacion], compact('opcion'));
    }

    public function update(LineaInvestigacion $linea_investigacion)
    {
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '',
            'activo' => ''
        ], [
            'descripcion.required' => 'El campo descripción es obligatorio'
        ]);

        $data['activo']= request()->has('activo');

        $linea_investigacion->update($data);

        return redirect()->route('LineaInvestigacion.index')->with('UpdateMessage','Linea de investigación actualizada correctamente.');
    }

    public function destroy(LineaInvestigacion $linea_investigacion)
    {
        $cantidadSublineasInvestigacion=$linea_investigacion::select('sublineas_investigacion.*')
            ->from('sublineas_investigacion')
            ->where('linea_investigacion_id','=',$linea_investigacion->id)
            ->get()
            ->count();

        if($cantidadSublineasInvestigacion>0){
            return redirect()->route('LineaInvestigacion.index')->with('InfoMessage', 'Existen sublineas de investigación asociadas a la linea de investigación. No se eliminó,');
        }
        $linea_investigacion->delete();

        return redirect()->route('LineaInvestigacion.index')->with('SuccessMessage','Linea de investigación eliminada correctamente.');

    }
}
