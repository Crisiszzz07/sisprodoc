<?php

use Illuminate\Database\Seeder;
use App\Responsibility;

class ResponsibilitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Responsibility::create(['description' => 'Consultor']);
        Responsibility::create(['description' => 'Administrador']);
        Responsibility::create(['description' => 'Estudiante']);
        Responsibility::create(['description' => 'Tutor']);
        Responsibility::create(['description' => 'Coordinador']);
        Responsibility::create(['description' => 'Comite']);
        Responsibility::create(['description' => 'Jurado']);
    }
}
