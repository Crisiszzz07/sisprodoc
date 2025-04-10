<?php

use Illuminate\Database\Seeder;
use App\Formato;

class FormatosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Formato::create(['codigo' => 'fpropuestainvestigacion',
            'descripcion' => 'Formato de Propuesta de investigación'
        ]);
        Formato::create(['codigo' => 'fanteproyectoinvestigacion',
            'descripcion' => 'Formato de Anteproyecto de investigación'
        ]);
        Formato::create(['codigo' => 'fproyectoinvestigacion',
            'descripcion' => 'Formato de Proyecto de investigación'
        ]);
        Formato::create(['codigo' => 'fevaluaciontuyordisciplinar',
            'descripcion' => 'Formato de evaluación de los tutores disciplinares'
        ]);
        Formato::create(['codigo' => 'casignaciontutores',
            'descripcion' => 'Carta asignación de tutores'
        ]);
        Formato::create(['codigo' => 'cavalanteproyecto',
            'descripcion' => 'Carta aval anteproyecto'
        ]);
        Formato::create(['codigo' => 'cavalproyecto',
            'descripcion' => 'Carta aval proyecto'
        ]);
        Formato::create(['codigo' => 'casignacionjurados',
            'descripcion' => 'Carta asignación de jurados'
        ]);
        Formato::create(['codigo' => 'ccesionderechosautor',
            'descripcion' => 'Carta de cesión de derechos de autor'
        ]);
        Formato::create(['codigo' => 'rsustentaciontrabajosgrado',
            'descripcion' => 'Rubrica de sustentación de trabajos de grado'
        ]);
        Formato::create(['codigo' => 'eproductosbiblioteca',
            'descripcion' => 'Oficio de entrega de productos a la biblioteca'
        ]);
    }
}
