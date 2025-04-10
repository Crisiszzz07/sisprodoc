<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\ParametrosSistema;
use RealRashid\SweetAlert\Facades\Alert;

class ParametrosSistemaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:ParametrosSistema']);
    }
    
    public function index(){
    	$opcion='parámetros del sistema';
        $parametros_sistema = ParametrosSistema::where('parametros_sistema.visible','=',true)->paginate(10);
        
    	return view('ParametrosSistema.index',compact('opcion','parametros_sistema'));
    }

    public function update(ParametrosSistema $parametro_sistema){

        if(!$parametro_sistema->visible){
            return redirect()->route('ParametrosSistema.index')->with('InfoMessage', 'No se modificó el parametro. Comuníquese con el administrador del sistema.');
        }

    	if ($parametro_sistema->tipo=='FILE') {    		

	        $data = request()->validate([
	            'fileparametro' => 'required|mimes:'.str_replace(".","",$parametro_sistema->validacion),
	        ], [
	            'fileparametro.required' => 'Es obligatorio cargar un archivo',
	            'fileparametro.mimes' => 'El archivo debe ser en formato: :values',
	        ]);

            $path = Storage::disk('public')->putFile('imagenes/parametro/'.$parametro_sistema->id,  request()->file('fileparametro'), 'public');
            $dataFile['descripcionvalor'] = request()->file('fileparametro')->getClientOriginalName();
            $dataFile['valor'] = $path;

            $parametro_sistema->update($dataFile);	        
    	}elseif ($parametro_sistema->tipo=='CHOICE') {    		

	        $data = request()->validate([
	            'choiceparametro' => 'required|in:'.$parametro_sistema->validacion,
	        ], [
	            'choiceparametro.required' => 'Es obligatorio seleccionar una opción',
	            'choiceparametro.in' => 'Debe seleccionar una de las siguientes opciones: :values',
	        ]);

            $dataChoice['descripcionvalor'] = $data['choiceparametro'];
            $dataChoice['valor'] = $data['choiceparametro'];

            $parametro_sistema->update($dataChoice);
        }elseif ($parametro_sistema->tipo=='NUMP') {          

            $data = request()->validate([
                'numparametro' => 'required|min:'.$parametro_sistema->validacion,
            ], [
                'numparametro.required' => 'Es obligatorio colocar un valor',
                'numparametro.min' => 'Debe indicar un valor mayor o igual a: :values',
            ]);

            $dataNum['descripcionvalor'] = $data['numparametro'];
            $dataNum['valor'] = $data['numparametro'];

            $parametro_sistema->update($dataNum);            
        }elseif ($parametro_sistema->tipo=='ALPHA_DASH') {          

            $data = request()->validate([
                'alphaparametro' => 'required',
            ], [
                'alphaparametro.required' => 'Es obligatorio colocar un valor',
            ]);

            $dataAlpha['descripcionvalor'] = $data['alphaparametro'];
            $dataAlpha['valor'] = $data['alphaparametro'];

            $parametro_sistema->update($dataAlpha);            
        }elseif ($parametro_sistema->tipo=='COLOR') {          

            $data = request()->validate([
                'colorparametro' => 'required',
            ], [
                'colorparametro.required' => 'Es obligatorio colocar un valor',
            ]);

            $dataColor['descripcionvalor'] = $data['colorparametro'];
            $dataColor['valor'] = $data['colorparametro'];

            $parametro_sistema->update($dataColor);            
        }
        
        return redirect()->route('ParametrosSistema.index')->with('UpdateMessage','Parámetro actualizado correctamente.');
    }
}
