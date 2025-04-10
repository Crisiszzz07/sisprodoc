<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'codigo', 'name', 'email', 'password','activo', 'programa',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Un usuario puede estar relacionado a muchos temas.
     */
    public function temasPropuestos(): BelongsToMany
    {
        return $this->belongsToMany(TemaPropuesto::class,'tema_propuesto_user',
            'codigo_tema_propuesto',
            'codigo_user'            
        )->withTimestamps();
    }

    /**
     * Un usuario puede tener varias responsabilidades.
     */
    public function responsabilidades(): BelongsToMany
    {
        return $this->belongsToMany(Responsibility::class,'responsibility_user',
            'id_user',
            'id_responsibility'
        )->withTimestamps();
    }

    public function contieneResponsabilidad($ability){        
        $contiene_responsabilidad = false;

        foreach ($this->responsabilidades as $responsabilidad) {            
            foreach ($responsabilidad->opciones as $opcion) {
                if(Str::contains($ability,$opcion->model)){
                    $contiene_responsabilidad=true;
                }
            }
        }

        return $contiene_responsabilidad;
    }

    public function cantidadPropuestasActivas(){
        
        return $this::select('investigacion_user.id')
                ->from('investigacion_user')
                ->join('investigacion','investigacion_user.id_investigacion','=', 'investigacion.id')
                ->where('investigacion_user.id_user', '=', $this->id)          
                ->where('investigacion.tipo_investigacion_id', '=', 1)        
                ->Where(function($query) {
                    $query->orwhere('investigacion.estado_id','=', 1)
                          ->orwhere('investigacion.estado_id','=', 2)
                          ->orwhere('investigacion.estado_id','=', 3)
                          ->orwhere('investigacion.estado_id','=', 4)
                          ->orwhere('investigacion.estado_id','=', 5)
                          ->orwhere('investigacion.estado_id','=', 7)
                          ->orwhere('investigacion.estado_id','=', 8)
                          ->orwhere('investigacion.estado_id','=', 9)
                          ->orwhere('investigacion.estado_id','=', 10)
                          ->orwhere('investigacion.estado_id','=', 11);
                })
                ->get()->count();    
    }

    public function cantidadPropuestasAsignadas(){
        
        return $this::select('investigacion_tutor.id')
                ->from('investigacion_tutor')
                ->join('investigacion','investigacion_tutor.id_investigacion','=', 'investigacion.id')
                ->where('investigacion_tutor.id_user', '=', $this->id)
                ->where('investigacion.tipo_investigacion_id', '=', 1)
                ->Where(function($query) {
                    $query->orwhere('investigacion.estado_id','=', 1)
                          ->orwhere('investigacion.estado_id','=', 2)
                          ->orwhere('investigacion.estado_id','=', 3)
                          ->orwhere('investigacion.estado_id','=', 4)
                          ->orwhere('investigacion.estado_id','=', 5)
                          ->orwhere('investigacion.estado_id','=', 7)
                          ->orwhere('investigacion.estado_id','=', 8);
                })
                ->get()->count();    
    }

    public function cantidadUsuariosAdministradorActivos(){
        
        return $this::select('users.id')
                ->from('users')
                ->join('responsibility_user', 'users.id', '=', 'responsibility_user.id_user')
                ->where('users.activo', '=', 1)
                ->where('responsibility_user.id_responsibility', '=', 2)//2-Administrador
                ->get()->count();    
    }

    public function esAdministrador(){        
        $esAdministrador = false;

        foreach ($this->responsabilidades as $responsabilidad) {            
            if($responsabilidad->id==2) {
                $esAdministrador=true;
            }
        }

        return $esAdministrador;
    }

    public function cantidadProyectosAsignadosJurado(){
        
        return $this::select('investigacion_jurado.id')
                ->from('investigacion_jurado')
                ->join('investigacion','investigacion_jurado.id_investigacion','=', 'investigacion.id')
                ->where('investigacion_jurado.id_user', '=', $this->id)
                ->where('investigacion.tipo_investigacion_id', '=', 3)
                ->Where(function($query) {
                    $query->orwhere('investigacion.estado_id','=', 9);
                })
                ->get()->count();    
    }

    public function validar_eliminar_usuario(){
        $resultado = [true,''];

        $investigacion_user = $this::select('investigacion_user.id')
                ->from('investigacion_user')
                ->where('investigacion_user.id_user','=',$this->id)
                ->get()->count();

        $investigacion_tutor = $this::select('investigacion_tutor.id')
                ->from('investigacion_tutor')
                ->where('investigacion_tutor.id_user','=',$this->id)
                ->get()->count();

        $investigacion_jurado = $this::select('investigacion_jurado.id')
                ->from('investigacion_jurado')
                ->where('investigacion_jurado.id_user','=',$this->id)
                ->get()->count();

        if($investigacion_user>0)
        {
            $resultado = [false,'Este usuario tiene propuestas de investigación asociadas. Para mantener la integridad de los registros, no se debe eliminar al usuario pero puede desactivarlo.'];
        }
       
        if($investigacion_tutor>0)
        {
            $resultado = [false,'Este usuario es tutor de al menos una investigación. Para mantener la integridad de los registros, no se debe eliminar al usuario pero puede desactivarlo.'];
        }

        if($investigacion_jurado>0)
        {
            $resultado = [false,'Este usuario fue asignado como jurado de al menos una investigación. Para mantener la integridad de los registros, no se debe eliminar al usuario pero puede desactivarlo.'];
        }

        return $resultado;
    }

    public function investigaciones_pendientes_usuario(){
        return $this::select('investigacion.*')
            ->from('investigacion')
            ->join('investigacion_user_asignacion','investigacion.id','=','investigacion_user_asignacion.id_investigacion')
            ->where('investigacion_user_asignacion.id_user','=',$this->id)
            ->where('investigacion_user_asignacion.estado','=','PENDIENTE')
            ->get();
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
