<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Permisos de configuración
        //Permisos de Usuario
        Permission::create(['name' => 'Usuario.index','descripcion' => 'Listar Usuarios', 'grupo'=>'Configuración', 'agrupacion'=>'Usuario']);
        Permission::create(['name' => 'Usuario.edit','descripcion' => 'Editar Usuarios', 'grupo'=>'Configuración', 'agrupacion'=>'Usuario']);
        Permission::create(['name' => 'Usuario.show','descripcion' => 'Mostrar Usuarios', 'grupo'=>'Configuración', 'agrupacion'=>'Usuario']);
        Permission::create(['name' => 'Usuario.create','descripcion' => 'Crear Usuarios', 'grupo'=>'Configuración', 'agrupacion'=>'Usuario']);
        Permission::create(['name' => 'Usuario.destroy','descripcion' => 'Eliminar Usuarios', 'grupo'=>'Configuración', 'agrupacion'=>'Usuario']);

        //Permisos de Perfil
        Permission::create(['name' => 'Perfil.index','descripcion' => 'Listar Perfiles', 'grupo'=>'Configuración', 'agrupacion'=>'Perfiles']);
        Permission::create(['name' => 'Perfil.edit','descripcion' => 'Editar Perfiles', 'grupo'=>'Configuración', 'agrupacion'=>'Perfiles']);
        Permission::create(['name' => 'Perfil.show','descripcion' => 'Mostrar Perfiles', 'grupo'=>'Configuración', 'agrupacion'=>'Perfiles']);
        Permission::create(['name' => 'Perfil.create','descripcion' => 'Crear Perfiles', 'grupo'=>'Configuración', 'agrupacion'=>'Perfiles']);
        Permission::create(['name' => 'Perfil.destroy','descripcion' => 'Eliminar Perfiles', 'grupo'=>'Configuración', 'agrupacion'=>'Perfiles']);

        //Parámetros del sistema
        Permission::create(['name' => 'ParametrosSistema.index','descripcion' => 'Listar Parámetros del sistema', 'grupo'=>'Configuración', 'agrupacion'=>'Parámetros del sistema']);
        Permission::create(['name' => 'ParametrosSistema.edit','descripcion' => 'Editar Parámetros del sistema', 'grupo'=>'Configuración', 'agrupacion'=>'Parámetros del sistema']);

        //Servidor de correo electrónico
        Permission::create(['name' => 'ServidorCorreoElectronico.edit','descripcion' => 'Editar Servidor de correo electrónico', 'grupo'=>'Configuración', 'agrupacion'=>'Servidor de correo electrónico']);

        //Calendario Académico
        Permission::create(['name' => 'CalendarioAcademico.index','descripcion' => 'Listar las fechas del Calendario académico.', 'grupo'=>'Configuración', 'agrupacion'=>'Calendario Académico']);
        Permission::create(['name' => 'CalendarioAcademico.edit','descripcion' => 'Editar las fechas del Calendario académico.', 'grupo'=>'Configuración', 'agrupacion'=>'Calendario Académico']);

        //Permisos de Linea de investigación
        Permission::create(['name' => 'LineaInvestigacion.index','descripcion' => 'Listar Lineas de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Linea de investigación']);
        Permission::create(['name' => 'LineaInvestigacion.edit','descripcion' => 'Editar Lineas de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Linea de investigación']);
        Permission::create(['name' => 'LineaInvestigacion.show','descripcion' => 'Mostrar Lineas de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Linea de investigación']);
        Permission::create(['name' => 'LineaInvestigacion.create','descripcion' => 'Crear Lineas de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Linea de investigación']);
        Permission::create(['name' => 'LineaInvestigacion.destroy','descripcion' => 'Eliminar Lineas de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Linea de investigación']);

        //Permisos de Sublinea de Investigación
        Permission::create(['name' => 'SublineaInvestigacion.index','descripcion' => 'Listar Sublinea de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Sublinea de investigación']);
        Permission::create(['name' => 'SublineaInvestigacion.edit','descripcion' => 'Editar Sublinea de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Sublinea de investigación']);
        Permission::create(['name' => 'SublineaInvestigacion.show','descripcion' => 'Mostrar Sublinea de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Sublinea de investigación']);
        Permission::create(['name' => 'SublineaInvestigacion.create','descripcion' => 'Crear Sublinea de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Sublinea de investigación']);
        Permission::create(['name' => 'SublineaInvestigacion.destroy','descripcion' => 'Eliminar Sublinea de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Sublinea de investigación']);

        //Permisos de Campo de Investigación
        Permission::create(['name' => 'CampoInvestigacion.index','descripcion' => 'Listar Campo de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Campo de investigación']);
        Permission::create(['name' => 'CampoInvestigacion.edit','descripcion' => 'Editar Campo de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Campo de investigación']);
        Permission::create(['name' => 'CampoInvestigacion.show','descripcion' => 'Mostrar Campo de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Campo de investigación']);
        Permission::create(['name' => 'CampoInvestigacion.create','descripcion' => 'Crear Campo de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Campo de investigación']);
        Permission::create(['name' => 'CampoInvestigacion.destroy','descripcion' => 'Eliminar Campo de Investigación', 'grupo'=>'Configuración', 'agrupacion'=>'Campo de investigación']);
        
        //Permisos de Tema propuesto
        Permission::create(['name' => 'TemaPropuesto.index','descripcion' => 'Listar Tema Propuesto', 'grupo'=>'Configuración', 'agrupacion'=>'Tema propuesto']);
        Permission::create(['name' => 'TemaPropuesto.edit','descripcion' => 'Editar Tema Propuesto', 'grupo'=>'Configuración', 'agrupacion'=>'Tema propuesto']);
        Permission::create(['name' => 'TemaPropuesto.show','descripcion' => 'Mostrar Tema Propuesto', 'grupo'=>'Configuración', 'agrupacion'=>'Tema propuesto']);
        Permission::create(['name' => 'TemaPropuesto.create','descripcion' => 'Crear Tema Propuesto', 'grupo'=>'Configuración', 'agrupacion'=>'Tema propuesto']);
        Permission::create(['name' => 'TemaPropuesto.destroy','descripcion' => 'Eliminar Tema Propuesto', 'grupo'=>'Configuración', 'agrupacion'=>'Tema propuesto']);

        //Permisos de Componente
        Permission::create(['name' => 'Componente.index','descripcion' => 'Listar Componente', 'grupo'=>'Configuración', 'agrupacion'=>'Componente']);
        Permission::create(['name' => 'Componente.edit','descripcion' => 'Editar Componente', 'grupo'=>'Configuración', 'agrupacion'=>'Componente']);
        Permission::create(['name' => 'Componente.show','descripcion' => 'Mostrar Componente', 'grupo'=>'Configuración', 'agrupacion'=>'Componente']);
        Permission::create(['name' => 'Componente.create','descripcion' => 'Crear Componente', 'grupo'=>'Configuración', 'agrupacion'=>'Componente']);
        Permission::create(['name' => 'Componente.destroy','descripcion' => 'Eliminar Componente', 'grupo'=>'Configuración', 'agrupacion'=>'Componente']);

        //Permisos de Area
        Permission::create(['name' => 'Area.index','descripcion' => 'Listar Area', 'grupo'=>'Configuración', 'agrupacion'=>'Area']);
        Permission::create(['name' => 'Area.edit','descripcion' => 'Editar Area', 'grupo'=>'Configuración', 'agrupacion'=>'Area']);
        Permission::create(['name' => 'Area.show','descripcion' => 'Mostrar Area', 'grupo'=>'Configuración', 'agrupacion'=>'Area']);
        Permission::create(['name' => 'Area.create','descripcion' => 'Crear Area', 'grupo'=>'Configuración', 'agrupacion'=>'Area']);
        Permission::create(['name' => 'Area.destroy','descripcion' => 'Eliminar Area', 'grupo'=>'Configuración', 'agrupacion'=>'Area']);

        //Formatos
        Permission::create(['name' => 'Formato.index','descripcion' => 'Listar Formatos del sistema', 'grupo'=>'Configuración', 'agrupacion'=>'Formatos']);
        Permission::create(['name' => 'Formato.edit','descripcion' => 'Editar Formatos del sistema', 'grupo'=>'Configuración', 'agrupacion'=>'Formatos']);

        //Permisos sobre consultas e informes
        //Informe Proyecto Grado
        Permission::create(['name' => 'InformeProyectoGrado.index','descripcion' => 'Informe sobre Proyectos de Grado', 'grupo'=>'Consultas e Informes', 'agrupacion'=>'Proyectos de Grado', 'visible'=>false]);

        //Informe Estadisticas Generales
        Permission::create(['name' => 'InformeEstadisticasGenerales.index','descripcion' => 'Informe sobre Estadisticas generales de los procesos', 'grupo'=>'Consultas e Informes', 'agrupacion'=>'Estadisticas Generales de los procesos']);

        //Informe Seguimiento Procesos
        Permission::create(['name' => 'InformeSeguimientoProcesos.index','descripcion' => 'Informe sobre los procesos realizados en el sistema', 'grupo'=>'Consultas e Informes', 'agrupacion'=>'Seguimiento de Procesos']);

        //Informe Log Cambios
        Permission::create(['name' => 'InformeLogCambios.index','descripcion' => 'Informe sobre los cambios que se han realizado en el sistema', 'grupo'=>'Consultas e Informes', 'agrupacion'=>'Consulta Log de Cambios', 'visible'=>false]);

        //Permisos de procesos
        //Propuesta de Investigación
        Permission::create(['name' => 'PropuestaInvestigacion.index','descripcion' => 'Listar Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Propuesta de Investigación']);
        Permission::create(['name' => 'PropuestaInvestigacion.edit','descripcion' => 'Editar Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Propuesta de Investigación']);
        Permission::create(['name' => 'PropuestaInvestigacion.show','descripcion' => 'Mostrar Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Propuesta de Investigación']);
        Permission::create(['name' => 'PropuestaInvestigacion.create','descripcion' => 'Crear Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Propuesta de Investigación']);
        Permission::create(['name' => 'PropuestaInvestigacion.destroy','descripcion' => 'Eliminar Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Propuesta de Investigación']);

        //Anteproyecto
        Permission::create(['name' => 'Anteproyecto.index','descripcion' => 'Listar Anteproyectos', 'grupo'=>'Procesos', 'agrupacion'=>'Anteproyecto']);
        Permission::create(['name' => 'Anteproyecto.edit','descripcion' => 'Editar Anteproyectos', 'grupo'=>'Procesos', 'agrupacion'=>'Anteproyecto']);
        Permission::create(['name' => 'Anteproyecto.show','descripcion' => 'Mostrar Anteproyectos', 'grupo'=>'Procesos', 'agrupacion'=>'Anteproyecto']);

        //Proyecto de Grado
        Permission::create(['name' => 'ProyectoGrado.index','descripcion' => 'Listar Proyectos de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Proyecto de Grado']);
        Permission::create(['name' => 'ProyectoGrado.edit','descripcion' => 'Editar Proyectos de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Proyecto de Grado']);
        Permission::create(['name' => 'ProyectoGrado.show','descripcion' => 'Mostrar Proyectos de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Proyecto de Grado']);

        //Asociar Estudiante A Propuesta
        Permission::create(['name' => 'AsociarEstudiantePropuesta.index','descripcion' => 'Listar Propuestas de Investigación para asociar estudiantes', 'grupo'=>'Procesos', 'agrupacion'=>'Asociar Estudiante A Propuesta', 'visible'=>false]);
        Permission::create(['name' => 'AsociarEstudiantePropuesta.edit','descripcion' => 'Asociar estudiantes a Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Asociar Estudiante A Propuesta', 'visible'=>false]);

        //Asignación de tutores
        Permission::create(['name' => 'AsignacionTutor.index','descripcion' => 'Listar Propuestas de Investigación pendientes por asignar a tutor', 'grupo'=>'Procesos', 'agrupacion'=>'Asignación de tutores']);
        Permission::create(['name' => 'AsignacionTutor.edit','descripcion' => 'Asignar tutor a Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Asignación de tutores']);

        //Asignación de jurado
        Permission::create(['name' => 'AsignacionJurado.index','descripcion' => 'Listar proyectos de grado pendientes por asignar jurado', 'grupo'=>'Procesos', 'agrupacion'=>'Asignación de Jurado']);
        Permission::create(['name' => 'AsignacionJurado.edit','descripcion' => 'Asignar jurado a Proyecto de grado', 'grupo'=>'Procesos', 'agrupacion'=>'Asignación de Jurado']);

        //Evaluar Investigación
        Permission::create(['name' => 'EvaluarInvestigacion.index','descripcion' => 'Listar Propuesta de Investigación pendientes por evaluar', 'grupo'=>'Procesos', 'agrupacion'=>'Evaluar Investigación']);
        Permission::create(['name' => 'EvaluarInvestigacion.edit','descripcion' => 'Evaluar Propuesta de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Evaluar Investigación']);

        //Evaluar Anteproyecto
        Permission::create(['name' => 'EvaluarAnteproyecto.index','descripcion' => 'Listar Anteproyectos de Investigación pendientes por evaluar', 'grupo'=>'Procesos', 'agrupacion'=>'Evaluar Anteproyecto']);
        Permission::create(['name' => 'EvaluarAnteproyecto.edit','descripcion' => 'Evaluar Anteproyecto de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Evaluar Anteproyecto']);

        //Evaluar Proyecto de Grado
        Permission::create(['name' => 'EvaluarProyectoGrado.index','descripcion' => 'Listar Proyectos de Grado pendientes por evaluación final', 'grupo'=>'Procesos', 'agrupacion'=>'Evaluar Proyecto de Grado']);
        Permission::create(['name' => 'EvaluarProyectoGrado.edit','descripcion' => 'Evaluar Proyecto de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Evaluar Proyecto de Grado']);

        //Certificar
        Permission::create(['name' => 'Certificar.index','descripcion' => 'Listar Proyectos de Grado a certificar', 'grupo'=>'Procesos', 'agrupacion'=>'Certificar']);
        Permission::create(['name' => 'Certificar.edit','descripcion' => 'Certificar Proyecto de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Certificar']);
        Permission::create(['name' => 'Certificar.show','descripcion' => 'Mostrar Proyecto de Grado a certificar', 'grupo'=>'Procesos', 'agrupacion'=>'Certificar']);

        //Histórico Investigación
        Permission::create(['name' => 'HistoricoInvestigacion.index','descripcion' => 'Listar Histórico de Proyectos de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Histórico Investigación']);
        Permission::create(['name' => 'HistoricoInvestigacion.edit','descripcion' => 'Editar Histórico de Proyecto de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Histórico Investigación']);
        Permission::create(['name' => 'HistoricoInvestigacion.show','descripcion' => 'Mostrar Histórico de Proyecto de Grado', 'grupo'=>'Procesos', 'agrupacion'=>'Histórico Investigación']);
        Permission::create(['name' => 'HistoricoInvestigacion.create','descripcion' => 'Crear Histórico de Proyecto de Investigación', 'grupo'=>'Procesos', 'agrupacion'=>'Histórico Investigación']);
    }
}
