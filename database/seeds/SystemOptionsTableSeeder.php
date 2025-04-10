<?php

use Illuminate\Database\Seeder;
use App\SystemOption;

class SystemOptionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SystemOption::create(['model' => 'Usuario']);//.................................1
        SystemOption::create(['model' => 'Perfil']);//__________________________________2
        SystemOption::create(['model' => 'ParametrosSistema']);//.......................3
        SystemOption::create(['model' => 'Componente']);//______________________________4
        SystemOption::create(['model' => 'LineaInvestigacion']);//......................5
        SystemOption::create(['model' => 'SublineaInvestigacion']);//___________________6
        SystemOption::create(['model' => 'CampoInvestigacion']);//......................7
        SystemOption::create(['model' => 'TemaPropuesto']);//___________________________8
        SystemOption::create(['model' => 'Formato']);//.................................9
        SystemOption::create(['model' => 'InformeProyectoGrado']);//___________________10
        SystemOption::create(['model' => 'InformeEstadisticasGenerales']);//...........11
        SystemOption::create(['model' => 'InformeSeguimientoProcesos']);//_____________12
        SystemOption::create(['model' => 'InformeLogCambios']);//......................13
        SystemOption::create(['model' => 'PropuestaInvestigacion']);//_________________14
        SystemOption::create(['model' => 'Anteproyecto']);//...........................15
        SystemOption::create(['model' => 'ProyectoGrado']);//__________________________16
        SystemOption::create(['model' => 'AsignacionTutor']);//........................17
        SystemOption::create(['model' => 'AsignacionJurado']);//_______________________18
        SystemOption::create(['model' => 'EvaluarInvestigacion']);//...................19
        SystemOption::create(['model' => 'Certificar']);//_____________________________20
        SystemOption::create(['model' => 'HistoricoInvestigacion']);//.................21
        SystemOption::create(['model' => 'ServidorCorreoElectronico']);//______________22
        SystemOption::create(['model' => 'CalendarioAcademico']);//....................23
        SystemOption::create(['model' => 'AsociarEstudiantePropuesta']);//_____________24
        SystemOption::create(['model' => 'EvaluarAnteproyecto']);//....................25
        SystemOption::create(['model' => 'EvaluarProyectoGrado']);//___________________26
        SystemOption::create(['model' => 'Area']);//...................................27
    }
}
