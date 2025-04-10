<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Investigacion;
use App\User;

class AsignacionEvaluadoresController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:AsignacionEvaluadores']);
    }
    
    public function index(){
    	$opcion='asignación de evaluadores';
        $propuestas_investigacion = Investigacion::where('estado', '=', 'EN VALIDACION')->paginate(10);

    	return view('AsignacionEvaluadores.index',compact('opcion','propuestas_investigacion'));
    }

    public function edit(Investigacion $propuesta_investigacion)
    {
        $opcion='asignación de evaluadores';
        $usuarios = User::get();
        $usuariosrelacionados=[];


        return view('AsignacionEvaluadores.edit',  compact('opcion','propuesta_investigacion','usuarios','usuariosrelacionados'));
    }

    public function update(Investigacion $propuesta_investigacion){
        return redirect()->route('AsignacionEvaluadores.index');

    }
}
