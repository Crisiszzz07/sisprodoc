<?php

use Illuminate\Database\Seeder;

class OpcionesCalendarioAcademicoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('opciones_calendario_academico')->insert([
            'descripcion' => 'Inscripción de propuesta de investigación',
        ]);

        // DB::table('opciones_calendario_academico')->insert([
        //     'descripcion' => 'Anteproyecto de investigación',
        // ]);

        // DB::table('opciones_calendario_academico')->insert([
        //     'descripcion' => 'Proyecto de investigación ',
        // ]);
    }
}
