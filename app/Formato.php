<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Formato extends Model
{
    protected $table = "formatos";

    protected $fillable = [
        'codigo', 'descripcion', 'nombrearchivo','rutaarchivo',
    ];

    /**
     * Valida que el formato especificado esté disponible.
     *
     * @param  int  $id
     * @return bool
     */
    public function disponible()
    {
        if(Storage::disk('local')->exists($this->rutaarchivo)){
            return true;            
        }else{
            return false;            
        }
    }
}
