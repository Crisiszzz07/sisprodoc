<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Formato;
use Illuminate\Support\Facades\DB;

class FormatoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    
    /**
     * Display a listing of the formatos.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    	$opcion='formatos';
        $formatos = Formato::paginate(10);
        
    	return view('Configuracion.Formato.index',compact('opcion','formatos'));
    }

    /**
     * Show the form for download the specified formato.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function download(Formato $formato)
    {
        if(Storage::disk('local')->exists($formato->rutaarchivo)){
            return Storage::response($formato->rutaarchivo, $formato->nombrearchivo);            
        }else{
            return redirect('/');            
        }
    }

    /**
     * Update the specified formato in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Formato $formato)
    {
        //Inicio de transaccion
        DB::transaction(function () use ($formato) {
            
        if(request()->has('archivoformato')){
            $path = Storage::disk('local')->putFile('documentos/formato/'.$formato->id,  request()->file('archivoformato'), 'private');
            $dataFile['nombrearchivo'] = request()->file('archivoformato')->getClientOriginalName();
            $dataFile['rutaarchivo'] = $path;

            $formato->update($dataFile);
        }

        });//Fin de transaccion

        return redirect()->route('Formato.index')->with('UpdateMessage','Formato cargado correctamente.');
    }
}
