<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Responsibility extends Model
{
    protected $table = "responsibilities";

    protected $fillable = [
        'description',
    ];

    /**
     * Una responsabilidad puede tener varias opciones.
     */
    public function opciones(): BelongsToMany
    {
        return $this->belongsToMany(SystemOption::class,'responsibility_option',
            'id_responsibility',
            'id_option'
        )->withTimestamps();
    }

    /**
     * Una responsabilidad puede tener varias opciones.
     */
    public function listaopciones()
    {
        return $this::select('system_options.model')
                ->join('responsibility_option', 'responsibilities.id', '=', 'responsibility_option.id_responsibility')
                ->join('system_options', 'responsibility_option.id_option', '=', 'system_options.id')
                ->where('responsibility_option.id_responsibility', '=', $this->id)
                ->get();
    }
}
