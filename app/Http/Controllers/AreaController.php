<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Area;

class AreaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:Area']);
    }
    
    public function index(){
        $opcion='area';
        $areas = Area::paginate(10);

        return view('Configuracion.Area.index',compact('opcion','areas'));
    }

    public function show(Area $area)
    {
        $opcion='area';

        return view('Configuracion.Area.show',  ['area' => $area], compact('opcion'));
    }

    public function create(){
        $opcion='area';

        return view('Configuracion.Area.create',compact('opcion'));
    }

    public function store(){
        
        $data = request()->validate([
            'nombre' => 'required',
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
        ]);

        Area::create([
            'nombre' => $data['nombre']
        ]);

        return redirect()->route('Area.index')->with('SuccessMessage','Area creada correctamente.');
    }

    public function edit(Area $area)
    {
        $opcion='area';

        return view('Configuracion.Area.edit',  ['area' => $area], compact('opcion'));
    }

    public function update(Area $area)
    {
        $data = request()->validate([
            'nombre' => 'required',
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
        ]);

        $area->update($data);

        return redirect()->route('Area.index')->with('UpdateMessage','Area actualizada correctamente.');
    }

    public function destroy(Area $area)
    {
        $area->delete();

        return redirect()->route('Area.index')->with('SuccessMessage','Area eliminada correctamente.');
    }
}
