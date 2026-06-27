<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PeriodoAcademico extends Model
{
    protected $table = "periodo_academico";

    protected $fillable = [
        'anno', 'periodo', 'fechainicio', 'fechafin', 
    ];

    /**
     * Retorna la fecha inicial de un proceso
     */
    public function fechaInicialProceso(Int $idProceso)
    {
        return $this::select('calendario_academico.fechainicio')
                ->from('calendario_academico')
                ->where('calendario_academico.periodo_academico_id', '=', $this->id)
                ->where('calendario_academico.opciones_calendario_academico_id', '=', $idProceso)
                ->get();
    }

    /**
     * Retorna la fecha final de un proceso
     */
    public function fechaFinalProceso(Int $idProceso)
    {
        return $this::select('calendario_academico.fechafin')
                ->from('calendario_academico')
                ->where('calendario_academico.periodo_academico_id', '=', $this->id)
                ->where('calendario_academico.opciones_calendario_academico_id', '=', $idProceso)
                ->get();
    }
}
