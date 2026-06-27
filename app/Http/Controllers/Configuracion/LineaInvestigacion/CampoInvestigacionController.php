<?php

namespace App\Http\Controllers\Configuracion\LineaInvestigacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CampoInvestigacion;
use App\SublineaInvestigacion;

class CampoInvestigacionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:CampoInvestigacion']);
    }
    
    public function index(){
    	$opcion='campo de investigación';
        $campos_investigacion = CampoInvestigacion::paginate(10);

    	return view('Configuracion.LineaInvestigacion.CampoInvestigacion.index',compact('opcion','campos_investigacion'));
    }

    public function show(CampoInvestigacion $campo_investigacion)
    {
        $opcion='campo de investigación';
        $sublinea_investigacion='';

        foreach ($campo_investigacion->sublineaInvestigacion()->get() as $linea) {
            $sublinea_investigacion=$linea;
        }

        return view('Configuracion.LineaInvestigacion.CampoInvestigacion.show', compact('opcion','campo_investigacion','sublinea_investigacion'));
    }

    public function create(){
    	$opcion='campo de investigación';
        $sublineas_investigacion = SublineaInvestigacion::get()->where('activo', '=', 1);

    	return view('Configuracion.LineaInvestigacion.CampoInvestigacion.create',compact('opcion', 'sublineas_investigacion'));
    }

    public function store(){
    	
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '', 
            'sublineainvestigacionseleccionada'=> 'required', 
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
            'sublineainvestigacionseleccionada.required' => 'Debe seleccionar una linea de investigación'
        ]);

        $data['activo']= request()->has('activo');

        CampoInvestigacion::create([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'activo' => $data['activo'],
            'sublinea_investigacion_id'=> $data['sublineainvestigacionseleccionada'],
        ]);

        return redirect()->route('CampoInvestigacion.index')->with('SuccessMessage','Campo de investigación creado correctamente.');
    }

    public function edit(CampoInvestigacion $campo_investigacion)
    {
        $opcion='campo de investigación';
        $sublineas_investigacion = SublineaInvestigacion::get()->where('activo', '=', 1);

        return view('Configuracion.LineaInvestigacion.CampoInvestigacion.edit', compact('opcion','campo_investigacion','sublineas_investigacion'));
    }

    public function update(CampoInvestigacion $campo_investigacion)
    {
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '',
            'activo' => '',
            'sublineainvestigacionseleccionada' => 'required'
        ], [
            'sublineainvestigacionseleccionada.required' => 'Debe seleccionar una sublinea de investigación'
        ]);

        $data['activo']= request()->has('activo');

        $campo_investigacion->update([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'activo' => $data['activo'],
            'sublinea_investigacion_id'=> $data['sublineainvestigacionseleccionada'],
        ]);

        return redirect()->route('CampoInvestigacion.index')->with('UpdateMessage','Campo de investigación actualizado correctamente.');
    }

    public function destroy(CampoInvestigacion $campo_investigacion)
    {
        $cantidadTemasPropuestos=$campo_investigacion::select('temas_propuestos.*')
            ->from('temas_propuestos')
            ->where('campo_investigacion_id','=',$campo_investigacion->id)
            ->get()
            ->count();

        if($cantidadTemasPropuestos>0){
            return redirect()->route('CampoInvestigacion.index')->with('InfoMessage', 'Existen temas propuestos asociados al campo de investigación. No se eliminó,');
        }
        $campo_investigacion->delete();

        return redirect()->route('CampoInvestigacion.index')->with('SuccessMessage','Campo de investigación eliminado correctamente.');
    }
}
