<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Responsibility;
use App\Events\UsuarioCambioPerfilEvent;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:Usuario']);
    }
    
    public function index(){
    	$opcion='usuario';
        $usuarios = User::paginate(10);
        return view('Configuracion.Usuario.index',compact('opcion','usuarios'));
    }

    public function show(User $usuario)
    {
        $opcion='usuario';
        $perfil='';
        $responsibilities_user=[];

        foreach ($usuario->roles as $role) {
            $perfil=$role;
        }
        
        foreach($usuario->responsabilidades as $responsabilidad) {
            $responsibilities_user[]=$responsabilidad->description; 
        }

        return view('Configuracion.Usuario.show', compact('opcion','usuario','perfil','responsibilities_user'));
    }

    public function create(){
    	$opcion='usuario';

        $perfiles = Role::get();
        $responsabilidades = Responsibility::get();

        return view('Configuracion.Usuario.create',compact('opcion', 'perfiles','responsabilidades'));
    }

    public function store(){    	
        $data = request()->validate([
            'codigo' => ['max:255', Rule::unique('users', 'codigo')->where(function ($query) {
                    return $query->whereNotNull('codigo');
                }),],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'perfil' => '',
            'activo' => '',
            'programa' => '',
        ], [
            'codigo.required' => 'El campo código es obligatorio',
            'name.required' => 'El campo nombre es obligatorio',
            'email.required' => 'El campo correo electrónico es obligatorio',
            'password.required' => 'El campo contraseña es obligatorio'
        ]);

        if(!$data['codigo'] && Role::PerfilEsEstudiante($data['perfil'])){
            return back()->with('InfoMessage', 'Los usuarios con perfil de estudiante deben tener un código asociado.');
        }

        //Inicio de transaccion
        DB::transaction(function () use ($data){

        $user=User::create([
            'codigo' => $data['codigo'],
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'activo' => $data['activo'],
            'programa' => $data['programa']
        ]);

        $user->responsabilidades()->sync(request()->get('responsabilidadesseleccionadas'));
        
        if (Role::where('name', $data['perfil'])->first()) {
            $user->assignRole($data['perfil']);
        }

        });//Fin de transaccion
        
        return redirect()->route('Usuario.index')->with('SuccessMessage','Usuario creado correctamente.');
    }

    public function edit(User $usuario)
    {
        $opcion='usuario';
        $perfiles = Role::get();
        $responsabilidades = Responsibility::get();
        $perfilactual='';
        $responsibilities_user=[];
        
        foreach ($usuario->roles as $role) {
            $perfilactual=$role;
        }

        foreach($usuario->responsabilidades as $responsabilidad) {
            $responsibilities_user[]=$responsabilidad->id; 
        }

        return view('Configuracion.Usuario.edit', compact('opcion', 'usuario', 'perfiles', 'perfilactual','responsabilidades', 'responsibilities_user'));
    }

    public function update(User $usuario)
    {
        $data = request()->validate([
            'codigo' => ['max:255', Rule::unique('users','codigo')->where(function ($query) {
                    return $query->whereNotNull('codigo');
                })->ignore($usuario->id),],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users','email')->ignore($usuario->id),],
            'perfil' => '',
            'activo' => '',
            'programa' => '',
        ], [
            'codigo.required' => 'El campo código es obligatorio',
            'name.required' => 'El campo nombre es obligatorio',
            'email.required' => 'El campo correo electrónico es obligatorio'
        ]);

        if(!$data['codigo'] && Role::PerfilEsEstudiante($data['perfil'])){
            return back()->with('InfoMessage', 'Los usuarios con perfil de estudiante deben tener un código asociado.');
        }

        if($usuario->esAdministrador() && $usuario->cantidadUsuariosAdministradorActivos()<2 && $usuario->activo){
            if(!$data['activo'] || !Role::PerfilEsAdministrador($data['perfil'])){
                return back()->with('InfoMessage', 'No se actualizó al usuario. Debe existir, al menos, un usuario activo con perfil administrador en el sistema.');
            }

            if(request()->has('responsabilidadesseleccionadas')){
                $contiene_responsabilidad_administrador = false;
                foreach (request()->get('responsabilidadesseleccionadas') as $responsabilidad) {

                    if($responsabilidad==2){
                        $contiene_responsabilidad_administrador = true;
                    }
                }
                if(!$contiene_responsabilidad_administrador){
                    return back()->with('InfoMessage', 'No se actualizó el usuario. Debe existir, al menos, un usuario activo con responsabilidad administrador en el sistema.');
                }
            }else{
                return back()->with('InfoMessage', 'No se actualizó el usuario. Debe existir, al menos, un usuario activo con responsabilidad administrador en el sistema.');
            }
        }

        $usuario->update($data);

        $usuario->responsabilidades()->sync(request()->get('responsabilidadesseleccionadas'));

        if (Role::where('name', $data['perfil'])->first()) {
            if(count($usuario->roles)==0){
                $usuario->syncRoles($data['perfil']);
                event(new UsuarioCambioPerfilEvent($usuario));
            }else{
                $usuario->syncRoles($data['perfil']);
            }
        }else
        {            
            if(count($usuario->roles)>0){
                $perfilactual='';
                foreach ($usuario->roles as $role) {
                    $perfilactual=$role;
                }
                $usuario->removeRole($perfilactual);
            }
        }

        return redirect()->route('Usuario.index')->with('UpdateMessage','Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        if($usuario->esAdministrador() && $usuario->cantidadUsuariosAdministradorActivos()<2 && $usuario->activo){
            if(!$data['activo'] || !Role::PerfilEsAdministrador($data['perfil'])){
                return back()->with('InfoMessage', 'No se eliminó el usuario. Debe existir, al menos, un usuario activo con perfil administrador en el sistema.');
            }
            if(request()->has('responsabilidadesseleccionadas')){
                $contiene_responsabilidad_administrador = false;
                foreach (request()->get('responsabilidadesseleccionadas') as $responsabilidad) {
                    if($responsabilidad=2){
                        $contiene_responsabilidad_administrador = true;
                    }
                }
                if(!$contiene_responsabilidad_administrador){
                    return back()->with('InfoMessage', 'No se eliminó el usuario. Debe existir, al menos, un usuario activo con responsabilidad administrador en el sistema.');
                }
            }else{
                return back()->with('InfoMessage', 'No se eliminó el usuario. Debe existir, al menos, un usuario activo con responsabilidad administrador en el sistema.');
            }
        }
        $validaciones = $usuario->validar_eliminar_usuario();

        if(!$validaciones[0])
        {
            return back()->with('InfoMessage', $validaciones[1]);
        }

        //Si pasó las validaciones anteriores, es porque se puede eliminar
        $usuario->responsabilidades()->detach();
        $usuario->delete();

        return redirect()->route('Usuario.index')->with('SuccessMessage','Usuario eliminado.');
    }
}
