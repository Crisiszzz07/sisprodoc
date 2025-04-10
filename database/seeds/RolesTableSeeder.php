<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\User;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Perfiles iniciales
        $consultor = Role::create(['name' => 'Consultor','descripcion' => 'Consultor']);
        $admin = Role::create(['name' => 'Administrador','descripcion' => 'Administrador']);
        $student = Role::create(['name' => 'Estudiante','descripcion' => 'Estudiante']);
        $tutor = Role::create(['name' => 'Tutor','descripcion' => 'Tutor']);
        $coordinador = Role::create(['name' => 'Coordinador','descripcion' => 'Coordinador']);
        $comite = Role::create(['name' => 'Comite','descripcion' => 'Comite']);
        $jurado = Role::create(['name' => 'Jurado','descripcion' => 'Jurado']);

        $consultor->givePermissionTo([            
            'InformeProyectoGrado.index',     
            'InformeEstadisticasGenerales.index',     
            'InformeSeguimientoProcesos.index',     
            'InformeLogCambios.index'
        ]);

        $admin->givePermissionTo([
            'Usuario.index',
            'Usuario.edit',
            'Usuario.show',
            'Usuario.create',
            'Usuario.destroy',

            'Perfil.index',
            'Perfil.edit',
            'Perfil.show',
            'Perfil.create',
            'Perfil.destroy',

            'ParametrosSistema.index',
            'ParametrosSistema.edit',

            'ServidorCorreoElectronico.edit',

            'CalendarioAcademico.index',
            'CalendarioAcademico.edit',
                        
            'LineaInvestigacion.index',
            'LineaInvestigacion.edit',
            'LineaInvestigacion.show',
            'LineaInvestigacion.create',
            'LineaInvestigacion.destroy',

            'SublineaInvestigacion.index',
            'SublineaInvestigacion.edit',
            'SublineaInvestigacion.show',
            'SublineaInvestigacion.create',
            'SublineaInvestigacion.destroy',

            'CampoInvestigacion.index',
            'CampoInvestigacion.edit',
            'CampoInvestigacion.show',
            'CampoInvestigacion.create',
            'CampoInvestigacion.destroy',

            'TemaPropuesto.index',
            'TemaPropuesto.edit',
            'TemaPropuesto.show',
            'TemaPropuesto.create',
            'TemaPropuesto.destroy',

            'Componente.index',
            'Componente.edit',
            'Componente.show',
            'Componente.create',
            'Componente.destroy',

            'Area.index',
            'Area.edit',
            'Area.show',
            'Area.create',
            'Area.destroy',

            'Formato.index',
            'Formato.edit',

            'InformeEstadisticasGenerales.index',     
            'InformeSeguimientoProcesos.index',

            'AsignacionTutor.index',
            'AsignacionTutor.edit',

            'AsignacionJurado.index',
            'AsignacionJurado.edit',
            
            'HistoricoInvestigacion.index',
            'HistoricoInvestigacion.edit',
            'HistoricoInvestigacion.show',
            'HistoricoInvestigacion.create',

            'AsociarEstudiantePropuesta.index',
            'AsociarEstudiantePropuesta.edit',

            'Certificar.index',
            'Certificar.edit',
            'Certificar.show'
            
        ]);

        $student->givePermissionTo([
            'PropuestaInvestigacion.index',
            'PropuestaInvestigacion.edit',
            'PropuestaInvestigacion.show',
            'PropuestaInvestigacion.create',
            'PropuestaInvestigacion.destroy',

            'Anteproyecto.index',
            'Anteproyecto.edit',
            'Anteproyecto.show',

            'ProyectoGrado.index',
            'ProyectoGrado.edit',
            'ProyectoGrado.show'

        ]);

        $tutor->givePermissionTo([            
            'EvaluarInvestigacion.index',
            'EvaluarInvestigacion.edit'
        ]);

        $coordinador->givePermissionTo([
            'Usuario.index',
            'Usuario.edit',
            'Usuario.show',
            
            'InformeEstadisticasGenerales.index',     
            'InformeSeguimientoProcesos.index',

            'AsignacionTutor.index',
            'AsignacionTutor.edit',
            
            'AsignacionJurado.index',
            'AsignacionJurado.edit',
            
            'HistoricoInvestigacion.index',
            'HistoricoInvestigacion.edit',
            'HistoricoInvestigacion.show',
            'HistoricoInvestigacion.create',

            'AsociarEstudiantePropuesta.index',
            'AsociarEstudiantePropuesta.edit',

            'Certificar.index',
            'Certificar.edit',
            'Certificar.show'
        ]);

        $comite->givePermissionTo([
            'InformeEstadisticasGenerales.index',     
            'InformeSeguimientoProcesos.index',

            'AsignacionTutor.index',
            'AsignacionTutor.edit'
        ]);

        $jurado->givePermissionTo([
            'EvaluarProyectoGrado.index',
            'EvaluarProyectoGrado.edit'
        ]);

        $user = User::find(1); 
        $user->assignRole('Administrador');
    }
}
