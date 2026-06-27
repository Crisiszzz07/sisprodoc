<?php

use Illuminate\Database\Seeder;
use App\ParametrosSistema;

class ParametrosSistemaTableSeeder extends Seeder
{
    /**
     * Tipos de datos
     -FILE - Archivos
     -ALPHA - Caracteres alfabeticos
     -ALPHA_NUM - Caracteres alfanumericos
     -ALPHA_DASH - Caracteres alfanumericos y especiales
     -CHOICE - Seleccionar una de las opciones
     -COLOR - Código Hexadecimal
     -NUM - Numerico
     -NUMP - Numerico Positivo
     -NUMN - Numerico Negativo
     *
     * @return void
     */
    public function run()
    {
    	ParametrosSistema::create(['codigo' => 'imgdoc','descripcionparametro' => 'Ruta logo que aparece en los documentos', 'valor' => '', 'descripcionvalor' => '', 'tipo' => 'FILE', 'validacion' => '.png,.img','visible' => true]);
    	// ParametrosSistema::create(['codigo' => 'propca','descripcionparametro' => 'Manejar propuesta de investigación por componente (C) o por archivo (A)', 'valor' => 'C', 'descripcionvalor' => 'C', 'tipo' => 'CHOICE', 'validacion' => 'C,A','visible' => false]);
        ParametrosSistema::create(['codigo' => 'maxpropuestas','descripcionparametro' => 'Cantidad máxima de propuestas de investigación activas a la vez.', 'valor' => '1', 'descripcionvalor' => '1', 'tipo' => 'NUMP', 'validacion' => 'INT','visible' => true]);
        ParametrosSistema::create(['codigo' => 'maxestudianteinvestigacion','descripcionparametro' => 'Cantidad máxima de estudiantes que pueden estar asociados a una propuesta de investigación.', 'valor' => '1', 'descripcionvalor' => '1', 'tipo' => 'NUMP', 'validacion' => 'INT','visible' => true]);
        ParametrosSistema::create(['codigo' => 'planti','descripcionparametro' => 'Plantilla principal de aplicativo utilizada. Limpia (1). Administrativa (2)', 'valor' => '1', 'descripcionvalor' => '1', 'tipo' => 'CHOICE', 'validacion' => '1,2','visible' => false]);
        ParametrosSistema::create(['codigo' => 'nombreu','descripcionparametro' => 'Nombre de universidad en que está utilizando el aplicativo.', 'valor' => '', 'descripcionvalor' => '', 'tipo' => 'ALPHA_DASH', 'validacion' => '','visible' => true]);
        ParametrosSistema::create(['codigo' => 'colorapp','descripcionparametro' => 'Color de la cabecera principal del aplicativo.', 'valor' => '#1565c0', 'descripcionvalor' => '#1565c0', 'tipo' => 'COLOR', 'validacion' => '','visible' => true]);
    }
}
