<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class PerfilController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:Perfil']);
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $opcion='perfil';
        $perfiles = Role::paginate(10);
        return view('Configuracion.Perfil.index',compact('opcion','perfiles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $opcion='perfil';
        $permisos = Permission::where('visible','=',true)->get();

        return view('Configuracion.Perfil.create',compact('opcion','permisos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:255'],
            'perfil' => '',
        ], [
            'name.required' => 'El campo nombre es obligatorio',
            'descripcion.required' => 'El campo Descripción es obligatorio',
        ]);

        //Inicio de transaccion
        DB::transaction(function () use ($data) {

        $perfil=Role::create(['name' => str_replace(' ', '', $data['name']),'descripcion' => $data['descripcion']]);
        $perfil->permissions()->sync(request()->get('permission')); 
        
        });//Fin de transaccion

        return redirect()->route('Perfil.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $opcion='perfil';
        $permisos_perfil=[];
        $perfil = Role::find($id);

        foreach($perfil->permissions as $permiso) {
            $permisos_perfil[]=$permiso->descripcion; 
        }

        return view('Configuracion.Perfil.show', compact('opcion', 'perfil', 'permisos_perfil'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $opcion='perfil';
        $permisos_perfil=[];
        $perfil = Role::find($id);
        $permisos = Permission::where('visible','=',true)->get();

        foreach($perfil->permissions as $permiso) {
            $permisos_perfil[]=$permiso->id; 
        }

        return view('Configuracion.Perfil.edit', compact('opcion', 'perfil', 'permisos', 'permisos_perfil'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Role $perfil)
    {
        $data = request()->validate([
            'descripcion' => ['required', 'string', 'max:255'],
        ], [
            'descripcion.required' => 'El campo Descripción es obligatorio',
        ]);

        if(Role::esUnicoPerfilAdministradorEnUso($perfil) && !Role::tienePermisosAdministrador(request()->permission)){
            return back()->with('InfoMessage', 'No se actualizó el Perfil. Debe existir, al menos, un perfil administrador asociado a un usuario activo en el sistema con permisos sobre Usuarios y Perfiles.');
        }

        //Inicio de transaccion
        DB::transaction(function () use($perfil, $data) {
            
        $perfil->update($data);  
        
        $perfil->permissions()->sync(request()->get('permission'));      

        });//Fin de transaccion

        return redirect()->route('Perfil.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $perfil)
    {
        if($perfil->users()->count()>0){
            return back()->with('InfoMessage', 'No debe eliminar el perfil indicado. Existen usuarios asociados a este perfil.');
        }
        $perfil->delete();

        return redirect()->route('Perfil.index')->with('SuccessMessage', 'Perfil eliminado con éxito.');
    }
}
