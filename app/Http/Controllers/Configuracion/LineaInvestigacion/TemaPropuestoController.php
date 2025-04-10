<?php

namespace App\Http\Controllers\Configuracion\LineaInvestigacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\TemaPropuesto;
use App\User;
use App\CampoInvestigacion;
use Illuminate\Support\Facades\DB;

class TemaPropuestoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:TemaPropuesto']);
    }
    
    public function index(){
    	$opcion='tema propuesto';
        $temas_propuestos = TemaPropuesto::paginate(10);
    	return view('Configuracion.LineaInvestigacion.TemaPropuesto.index',compact('opcion','temas_propuestos'));
    }

    public function show(TemaPropuesto $tema_propuesto)
    {
        $opcion='tema propuesto';
        $usuarios_tema=[];
        $campoInvestigacionSeleccionado='';

        if($tema_propuesto->campoInvestigacion){
            $campoInvestigacionSeleccionado=$tema_propuesto->campoInvestigacion->nombre;
        }

        return view('Configuracion.LineaInvestigacion.TemaPropuesto.show', compact('opcion','tema_propuesto','campoInvestigacionSeleccionado'));
    }

    public function create(){
    	$opcion='tema propuesto';
        $usuarios = User::select('users.*')
                ->join('responsibility_user', 'users.id', '=', 'responsibility_user.id_user')
                ->where('responsibility_user.id_responsibility', '=', 4)
                ->get();
        $campos_investigacion = CampoInvestigacion::get()->where('activo', '=', 1);

    	return view('Configuracion.LineaInvestigacion.TemaPropuesto.create',compact('opcion','usuarios','campos_investigacion'));
    }

    public function store(){    	
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '', 
            'campoinvestigacionseleccionada' => 'required',
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
            'descripcion.required' => 'El campo descripción es obligatorio',
            'campoinvestigacionseleccionada.required' => 'Debe seleccionar un campo de investigación'
        ]);

        if (is_null(request()->get('usuariosseleccionados'))) {  
            return back()->with('InfoMessage', 'Debe relacionar al menos un responsable.');
        }
        
        $data['activo']= request()->has('activo');

        //Inicio de transaccion
        DB::transaction(function () use ($data) {

        $temapropuesto=TemaPropuesto::create([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'activo' => $data['activo'],
            'campo_investigacion_id' => $data['campoinvestigacionseleccionada']
        ]);

        $temapropuesto->responsables()->attach(request()->get('usuariosseleccionados')); 

        });//Fin de transaccion
        
        return redirect()->route('TemaPropuesto.index')->with('SuccessMessage','Tema creado correctamente.');
    }

    public function edit(TemaPropuesto $tema_propuesto)
    {
        $opcion='tema propuesto';
        $usuarios = User::select('users.*')
                ->join('responsibility_user', 'users.id', '=', 'responsibility_user.id_user')
                ->where('responsibility_user.id_responsibility', '=', 4)
                ->get();
        $usuariosrelacionados=[];
        $campos_investigacion = CampoInvestigacion::get()->where('activo', '=', 1);
        $campoInvestigacionSeleccionado='';

        if($tema_propuesto->campoInvestigacion){
            $campoInvestigacionSeleccionado=$tema_propuesto->campoInvestigacion;
        }

        foreach($tema_propuesto->responsables()->get() as $usuario) {
            $usuariosrelacionados[]=$usuario->id; 
        }

        return view('Configuracion.LineaInvestigacion.TemaPropuesto.edit',  compact('opcion','tema_propuesto','usuarios','usuariosrelacionados','campos_investigacion','campoInvestigacionSeleccionado'));
    }

    public function update(TemaPropuesto $tema_propuesto)
    {
        $data = request()->validate([
            'nombre' => 'required',
            'descripcion' => '',
            'activo' => '',
            'campoinvestigacionseleccionada'=> 'required'
        ], [
            'descripcion.required' => 'El campo descripción es obligatorio',
            'campoinvestigacionseleccionada.required' => 'Debe seleccionar un campo de investigación'
        ]);

        if (is_null(request()->get('usuariosseleccionados'))) {  
            return back()->with('InfoMessage', 'Debe relacionar al menos un responsable.');
        }

        $data['activo']= request()->has('activo');

        $tema_propuesto->update([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'activo' => $data['activo'],
            'campo_investigacion_id' => $data['campoinvestigacionseleccionada']
        ]);

        $tema_propuesto->responsables()->sync(request()->get('usuariosseleccionados')); 

        return redirect()->route('TemaPropuesto.index')->with('UpdateMessage','Tema actualizado correctamente.');
    }

    public function destroy(TemaPropuesto $tema_propuesto)
    {
        $cantidadInvestigacion=$tema_propuesto::select('investigacion.*')
            ->from('investigacion')
            ->where('tema_propuesto_id','=',$tema_propuesto->id)
            ->get()
            ->count();

        if($cantidadInvestigacion>0){
            return redirect()->route('TemaPropuesto.index')->with('InfoMessage', 'Tema usado en investigación. Para mantener la integridad de los registros, no se debe eliminar este tema.');
        }

        $tema_propuesto->responsables()->sync(null); 
        $tema_propuesto->delete();

        return redirect()->route('TemaPropuesto.index')->with('SuccessMessage','Tema eliminado correctamente.');
    }
}
