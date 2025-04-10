<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PeriodoAcademico;
use Illuminate\Support\Facades\DB;

class PeriodoAcademicoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:CalendarioAcademico']);
    }
    
    public function index(){
        $opcion='calendario académico';
        $periodo = PeriodoAcademico::orderBy('id', 'desc')->first();

        if (is_null($periodo)) { 
            PeriodoAcademico::create([
                'anno' => 2022,
                'periodo' => 1, 
                'fechainicio' => '20220101',
                'fechafin' => '20220601'
            ]);
        $periodo = PeriodoAcademico::orderBy('id', 'desc')->first();
        } 

        return view('Configuracion.CalendarioAcademico.index',compact('opcion','periodo'));
    }

    public function update(){
        
        $data = request()->validate([
            'anno' => 'required|numeric|min:1000',
            'periodo' => 'required|numeric|min:1', 
            'fechainicial' => ['required','date'], 
            'fechafinal' => ['required','date'], 
        ], [
            'anno.required' => 'El campo año es obligatorio',
            'periodo.required' => 'El campo periodo es obligatorio',
            'fechainicial.required' => 'Debe indicar una fecha de inicio',
            'fechafinal.required' => 'Debe indicar una fecha de cierre'
        ]);

        PeriodoAcademico::create([
            'anno' => $data['anno'],
            'periodo' => $data['periodo'], 
            'fechainicio' => $data['fechainicial'],
            'fechafin' => $data['fechafinal']
        ]);

        return redirect()->route('CalendarioAcademico.index')->with('SuccessMessage','Periodo académico actualizado correctamente.');
    }

}
