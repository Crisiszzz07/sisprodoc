<?php

use Illuminate\Database\Seeder;
use App\LineaInvestigacion;
use App\SublineaInvestigacion;
use App\CampoInvestigacion;
use App\TemaPropuesto;
use App\Componente;

class InvestigacionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {   
    	$lineainvestigacion = LineaInvestigacion::create(['nombre' => 'Desarrollo Empresarial','descripcion' => 'Desarrollo Empresarial', 'activo' => true]);
        LineaInvestigacion::create(['nombre' => 'Desarrollo Económico','descripcion' => 'Desarrollo Económico']);

        $sublineainvestigacion = SublineaInvestigacion::create(['nombre' => 'Gestión y desarrollo de la empresa','descripcion' => 'Gestión y desarrollo de la empresa', 'linea_investigacion_id' => $lineainvestigacion->id, 'activo' => true ]);
        SublineaInvestigacion::create(['nombre' => 'Innovación y emprendimiento','descripcion' => 'Innovación y emprendimiento']);
        SublineaInvestigacion::create(['nombre' => 'Pedagogía y administración en el Aula','descripcion' => 'Pedagogía y administración en el Aula']);

        $campoinvestigacion = CampoInvestigacion::create(['nombre' => 'Área administrativa','descripcion' => 'Área administrativa','sublinea_investigacion_id' => $sublineainvestigacion->id, 'activo' => true]);
        CampoInvestigacion::create(['nombre' => 'Área de mercadeo','descripcion' => 'Área de mercadeo','sublinea_investigacion_id' => $sublineainvestigacion->id]);
        CampoInvestigacion::create(['nombre' => 'Problematica de las oprtunidades de negocio en un mundo globalizado','descripcion' => 'Problematica de las oprtunidades de negocio en un mundo globalizado','sublinea_investigacion_id' => $sublineainvestigacion->id]);

        $temapropuesto=TemaPropuesto::create(['codigo' => 'GE','descripcion' => 'Gestión empresarial', 'activo' => false, 'campo_investigacion_id' => $campoinvestigacion->id, 'activo' => true]);
        $temapropuesto->responsables()->attach(2); 

        Componente::create(['descripcion' => 'Breve descripción general del problema', 'orden' => 10]);
        Componente::create(['descripcion' => 'Objetivo preliminar', 'orden' => 15]);
        Componente::create(['descripcion' => 'Justificación inicial o preliminar', 'orden' => 20]);
        Componente::create(['descripcion' => 'Metodología propuesta', 'orden' => 25]);
        Componente::create(['descripcion' => 'Cronograma', 'orden' => 30]);
        Componente::create(['descripcion' => 'Presupuesto', 'orden' => 35]);
        Componente::create(['descripcion' => 'Bibliografía', 'orden' => 40]);

    }
}
