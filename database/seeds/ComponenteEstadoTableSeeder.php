<?php

use Illuminate\Database\Seeder;

class ComponenteEstadoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('componente_estado')->insert([
            'descripcion' => 'CREADO',
        ]);

        DB::table('componente_estado')->insert([
            'descripcion' => 'ACTUALIZADO',
        ]);

        DB::table('componente_estado')->insert([
            'descripcion' => 'ENVIADO A REVISIÓN',
        ]);
        
        DB::table('componente_estado')->insert([
            'descripcion' => 'APROBADO',
        ]);

        DB::table('componente_estado')->insert([
            'descripcion' => 'RECHAZADO',
        ]);

        DB::table('componente_estado')->insert([
            'descripcion' => 'CORREGIR',
        ]);

        DB::table('componente_estado')->insert([
            'descripcion' => 'CORREGIDO',
        ]);
    }
}
