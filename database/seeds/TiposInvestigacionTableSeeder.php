<?php

use Illuminate\Database\Seeder;
use App\TipoInvestigacion;

class TiposInvestigacionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoInvestigacion::create(['descripcion' => 'Propuesta de investigación']);
        TipoInvestigacion::create(['descripcion' => 'Anteproyecto de investigación']);
        TipoInvestigacion::create(['descripcion' => 'Proyecto de investigación']);
    }
}
