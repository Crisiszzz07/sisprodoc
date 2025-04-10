<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
    	$this->call(UsersTableSeeder::class);
        $this->call(PermissionsTableSeeder::class);
        $this->call(RolesTableSeeder::class);
        $this->call(TiposInvestigacionTableSeeder::class);
        //$this->call(InvestigacionTableSeeder::class);
        $this->call(InvestigacionEstadoTableSeeder::class);
        $this->call(ParametrosSistemaTableSeeder::class);
        $this->call(FormatosTableSeeder::class);
        $this->call(SystemOptionsTableSeeder::class);
        $this->call(ResponsibilitiesTableSeeder::class);
        $this->call(ResponsibilityOptionTableSeeder::class);
        $this->call(ResponsibilityUserTableSeeder::class);
        $this->call(ComponenteEstadoTableSeeder::class);
        $this->call(OpcionesCalendarioAcademicoTableSeeder::class);
    }
}
