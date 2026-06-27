<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Componente;

class ComponenteController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:Componente']);
    }
    
    public function index(){
    	$opcion='componente';
        $componentes = Componente::orderBy('orden')->paginate(10);
        
    	return view('Configuracion.Componente.index',compact('opcion','componentes'));
    }

    public function show(Componente $componente)
    {
        $opcion='componente';

        return view('Configuracion.Componente.show', compact('opcion','componente'));
    }

    public function create(){
    	$opcion='componente';

    	return view('Configuracion.Componente.create',compact('opcion'));
    }

    public function store(){
    	
        $data = request()->validate([
            'descripcion' => 'required', 
            'orden'=>'numeric|min:1',
            'ayuda' =>''
        ], [
            'descripcion.required' => 'El campo descripcion es obligatorio'
        ]);

        Componente::create([
            'descripcion' => $data['descripcion'],
            'orden'=> $data['orden'],
            'ayuda'=> $data['ayuda']
        ]);

        return redirect()->route('Componente.index')->with('SuccessMessage','Componente creada correctamente.');
    }

    public function edit(Componente $componente)
    {
        $opcion='componente';

        return view('Configuracion.Componente.edit', compact('opcion','componente'));
    }

    public function update(Componente $componente)
    {
        $data = request()->validate([
            'descripcion' => 'required',
            'orden' => 'numeric|min:1',
            'ayuda' =>''
        ], [
            'descripcion.required' => 'El campo descripcion es obligatorio'
        ]);

        $componente->update([
            'descripcion' => $data['descripcion'],
            'orden' => $data['orden'],
            'ayuda'=> $data['ayuda']
        ]);

        return redirect()->route('Componente.index')->with('UpdateMessage','Componente actualizado correctamente.');
    }

    public function destroy(Componente $componente)
    {
        $componente->delete();

        return redirect()->route('Componente.index')->with('SuccessMessage','Componente eliminado correctamente.');
    }
}
