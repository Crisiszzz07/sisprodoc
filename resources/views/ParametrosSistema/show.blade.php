@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <div class="row">
                    <h4 class="titulo col s12 m6">{{ $opcion }}</h4>
                    <a href="{{ route('LineaInvestigacion.index') }}" class="waves-effect waves-light btn right"><i class="material-icons left">arrow_back</i>Regresar al listado de {{ $opcion }}</a>
                </div>   
                <div class="row">

                        <div class="input-field col s12 m6">
                            <input id="nombre" type="text" class="grey-text text-darken-4" value="{{ old('nombre', $linea_investigacion->nombre) }}" required name="nombre" disabled readonly>
                            <label class="grey-text text-darken-3" for="nombre">Nombre</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input id="descripcion" type="text" class="grey-text text-darken-4" value="{{ old('descripcion', $linea_investigacion->descripcion) }}" required name="descripcion" disabled readonly>
                            <label class="grey-text text-darken-3" for="descripcion">Descripción</label>
                        </div>

                        <p>
                            <label class="right">
                                <input type="checkbox" name="activo" disabled readonly {{ $linea_investigacion->activo ? 'checked':'' }}/>
                                <span class="grey-text text-darken-3">{{ $linea_investigacion->activo ? 'Activo':'Inactivo' }}</span>
                            </label>
                        </p>
                    </div>  
            </div>
        </div>
    </div>
</div>
@endsection
