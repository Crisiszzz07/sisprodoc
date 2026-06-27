<?php

use Illuminate\Database\Seeder;
use App\ResponsibilityOption;

class ResponsibilityOptionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Consultor
        ResponsibilityOption::create(['id_responsibility' => '1', 'id_option' => '10']);
        ResponsibilityOption::create(['id_responsibility' => '1', 'id_option' => '11']);
        ResponsibilityOption::create(['id_responsibility' => '1', 'id_option' => '12']);
        ResponsibilityOption::create(['id_responsibility' => '1', 'id_option' => '13']);

        //Administrador
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '1']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '2']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '3']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '4']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '5']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '6']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '7']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '8']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '9']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '22']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '23']);
        ResponsibilityOption::create(['id_responsibility' => '2', 'id_option' => '27']);

        //Estudiante
        ResponsibilityOption::create(['id_responsibility' => '3', 'id_option' => '14']);
        ResponsibilityOption::create(['id_responsibility' => '3', 'id_option' => '15']);
        ResponsibilityOption::create(['id_responsibility' => '3', 'id_option' => '16']);

        //Tutor
        ResponsibilityOption::create(['id_responsibility' => '4', 'id_option' => '19']);   

        //Coordinador   
        ResponsibilityOption::create(['id_responsibility' => '5', 'id_option' => '1']); 
        ResponsibilityOption::create(['id_responsibility' => '6', 'id_option' => '17']);
        ResponsibilityOption::create(['id_responsibility' => '5', 'id_option' => '18']);
        ResponsibilityOption::create(['id_responsibility' => '5', 'id_option' => '20']);
        ResponsibilityOption::create(['id_responsibility' => '5', 'id_option' => '21']); 

        //Comite
        ResponsibilityOption::create(['id_responsibility' => '6', 'id_option' => '17']);
        ResponsibilityOption::create(['id_responsibility' => '6', 'id_option' => '18']); 
        ResponsibilityOption::create(['id_responsibility' => '6', 'id_option' => '25']); 

        //Jurado
        ResponsibilityOption::create(['id_responsibility' => '7', 'id_option' => '26']); 

    }
}
