<?php

namespace App\Imports;

use App\HistoricoInvestigacion;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\{ToCollection, WithHeadingRow};

class HistoricoInvestigacionImport implements ToCollection, WithHeadingRow
{

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            HistoricoInvestigacion::create([
            'anno' => (integer) $row['ano'],
            'periodo' => (integer) $row['periodo'],
            'area' => $row['area'],
            'empresa' => $row['empresa'],
            'nombre_trabajo_grado' => $row['nombre_trabajo_de_grado'],
            'autores' => $row['autores'],
            'asesor_metodologico' => $row['asesor_metodologico'],
            'asesor_disciplinar' => $row['asesor_disciplinar'],
            'jurado' => $row['jurado'],
            'cita' => $row['cita'],
            'tipo_investigacion_id' => 3,
        ]);
        }
    }
}
