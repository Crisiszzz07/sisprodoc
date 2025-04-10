<?php

namespace App\Http\Controllers\ConsultasInformes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InformeEstadisticasGeneralesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    
    public function index(){
        $opcion='informe estadísticas generales';
        $areas = \App\Area::get();

        return view('ConsultasInformes.EstadisticasGenerales.index',compact('opcion','areas'));
    }

    public function generar()
    {
        $data = request()->validate([
            'annoinicial' => 'required|numeric|min:1000',
            'annofinal' => 'required|numeric|min:1000',
            'periodoinicial' => 'required|numeric|min:1', 
            'periodofinal' => 'required|numeric|min:1', 
            'area'=> '', 
            'empresa'=>'', 
            'nombre_trabajo_grado'=>'', 
            'autores'=>'', 
            'asesor_metodologico'=>'', 
            'asesor_disciplinar'=>'', 
            'jurado'=>'', 
            'cita'=>'', 
        ], [
            'annoinicial.required' => 'El campo año es obligatorio',
            'annofinal.required' => 'El campo año es obligatorio',
            'periodoinicial.required' => 'El campo periodo es obligatorio',
            'periodofinal.required' => 'El campo periodo es obligatorio',
            'area.required' => 'Debe seleccionar un area',
            'nombre_trabajo_grado.required' => 'Debe indicar el nombre del trabajo de grado',
            'autores.required' => 'Debe indicar los autores del trabajo de grado',
            'cita.required' => 'El campo cita es obligatorio',
        ]);

        $totalesporanno = DB::table('historico_investigacion')->select('historico_investigacion.anno',DB::raw('count(*) as total'))
                            ->from('historico_investigacion')        
                            ->groupBy('historico_investigacion.anno')
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.anno','>=',$data['annoinicial']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.anno','<=',$data['annofinal']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.periodo','>=',$data['periodoinicial']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.periodo','<=',$data['periodofinal']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.area','like','%'.$data['area'].'%')
                                        ->orWhereNull('historico_investigacion.area');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.empresa','like','%'.$data['empresa'].'%')
                                        ->orWhereNull('historico_investigacion.empresa');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.nombre_trabajo_grado','like','%'.$data['nombre_trabajo_grado'].'%')
                                        ->orWhereNull('historico_investigacion.nombre_trabajo_grado');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.autores','like','%'.$data['autores'].'%')
                                        ->orWhereNull('historico_investigacion.autores');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.asesor_metodologico','like','%'.$data['asesor_metodologico'].'%')
                                        ->orWhereNull('historico_investigacion.asesor_metodologico');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.asesor_disciplinar','like','%'.$data['asesor_disciplinar'].'%')
                                        ->orWhereNull('historico_investigacion.asesor_disciplinar');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.jurado','like','%'.$data['jurado'].'%')
                                        ->orWhereNull('historico_investigacion.jurado');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.cita','like','%'.$data['cita'].'%')
                                        ->orWhereNull('historico_investigacion.cita');
                            })
                            ->orderBy('historico_investigacion.anno')
                            ->get();
        $labelsporanno=[];
        $datosporanno=[];
        $totaltrabajos=0;

        foreach($totalesporanno as $totalporanno) {
            $labelsporanno[]=$totalporanno->anno; 
        }

        foreach($totalesporanno as $totalporanno) {
            $datosporanno[]=$totalporanno->total; 
            $totaltrabajos+=$totalporanno->total;
        }

        $totalesporperiodo = DB::table('historico_investigacion')->select('historico_investigacion.anno', 'historico_investigacion.periodo',DB::raw('count(*) as total'))
                            ->from('historico_investigacion')
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.anno','>=',$data['annoinicial']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.anno','<=',$data['annofinal']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.periodo','>=',$data['periodoinicial']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.periodo','<=',$data['periodofinal']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.area','like','%'.$data['area'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.empresa','like','%'.$data['empresa'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.nombre_trabajo_grado','like','%'.$data['nombre_trabajo_grado'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.autores','like','%'.$data['autores'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.asesor_metodologico','like','%'.$data['asesor_metodologico'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.asesor_disciplinar','like','%'.$data['asesor_disciplinar'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.jurado','like','%'.$data['jurado'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.cita','like','%'.$data['cita'].'%');
                            })
                            ->groupBy('historico_investigacion.anno')
                            ->groupBy('historico_investigacion.periodo')
                            ->orderBy('historico_investigacion.anno')
                            ->orderBy('historico_investigacion.periodo')
                            ->get();

        $totaltrabajosperiodo=0;

        foreach($totalesporperiodo as $totalporperiodo) {
            $totaltrabajosperiodo+=$totalporperiodo->total;
        }

        $totalesporarea = DB::table('historico_investigacion')->select('historico_investigacion.area',DB::raw('count(*) as total'))
                            ->from('historico_investigacion')
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.anno','>=',$data['annoinicial']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.anno','<=',$data['annofinal']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.periodo','>=',$data['periodoinicial']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.periodo','<=',$data['periodofinal']);
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.area','like','%'.$data['area'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.empresa','like','%'.$data['empresa'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.nombre_trabajo_grado','like','%'.$data['nombre_trabajo_grado'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.autores','like','%'.$data['autores'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.asesor_metodologico','like','%'.$data['asesor_metodologico'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.asesor_disciplinar','like','%'.$data['asesor_disciplinar'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.jurado','like','%'.$data['jurado'].'%');
                            })
                            ->Where(function($query) use($data){
                                $query->where('historico_investigacion.cita','like','%'.$data['cita'].'%');
                            })
                            ->groupBy('historico_investigacion.area')
                            ->orderBy('historico_investigacion.area')
                            ->get();

        $labelsporarea=[];
        $datosporarea=[];
        $totaltrabajosarea=0;

        foreach($totalesporarea as $totalporarea) {
            $labelsporarea[]=$totalporarea->area; 
        }

        foreach($totalesporarea as $totalporarea) {
            $datosporarea[]=$totalporarea->total; 
            $totaltrabajosarea+=$totalporarea->total;
        }

        $parametros_sistema = \App\ParametrosSistema::get();

        $chartjsanno = app()->chartjs
            ->name('GraficoPorAnno')
            ->type('line')
            ->size(['width' => 400, 'height' => 200])
            ->labels($labelsporanno)
            ->datasets([
                [
                    "label" => "TOTAL",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    'data' => $datosporanno,
                ]
            ])
            ->options([]);

        $chartjsarea = app()->chartjs
            ->name('GraficoPorArea')
            ->type('bar')
            ->size(['width' => 400, 'height' => 200])
            ->labels($labelsporarea)
            ->datasets([
                [
                    "label" => "TOTALES",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    'data' => $datosporarea,
                ]
            ])
            ->options([]);


        return view('PlantillaPdf.Informes.estadisticasgenerales', compact('chartjsanno','chartjsarea','parametros_sistema','totalesporperiodo','totalesporanno','totalesporarea','totaltrabajos','totaltrabajosperiodo','totaltrabajosarea'));
    }
}
