<?php

use Illuminate\Database\Seeder;

class InvestigacionEstadoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('investigacion_estado')->insert([
            'descripcion' => 'CREADO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'ACTUALIZADO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'ENVIADO A REVISIÓN',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'TUTOR ASIGNADO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'APROBADO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'RECHAZADO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'CORREGIR',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'CORREGIDO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'JURADO ASIGNADO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'APROBADO FINALIZADO',
        ]);

        DB::table('investigacion_estado')->insert([
            'descripcion' => 'CERTIFICADO',
        ]);

        //Cuando lo manda a corregir el coordinador
        DB::table('investigacion_estado')->insert([
            'descripcion' => 'CORREGIR',
        ]);

        //Cuando lo manda a corregir el jurado
        DB::table('investigacion_estado')->insert([
            'descripcion' => 'CORREGIR',
        ]);

        //Cuando se corrige luego de que el jurado lo reviso
        DB::table('investigacion_estado')->insert([
            'descripcion' => 'CORREGIDO',
        ]);
    }
}
