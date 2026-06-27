@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <div class="row">
                    <h4 class="titulo col s12 m6">Crear {{ $opcion }}</h4>
                    <a href="{{ route('LineaInvestigacion.index') }}" class="waves-effect waves-light btn right"><i class="material-icons left">arrow_back</i>Regresar al listado de {{ $opcion }}</a>
                </div>   

                <form method="POST" action="{{ route('LineaInvestigacion.store') }}">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input id="nombre" type="text" class="validate form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required name="nombre">
                            <label for="nombre">Nombre</label>
                            @error('nombre')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="input-field col s12 m6">
                            <input id="descripcion" type="text" class="validate form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion') }}" required name="descripcion">
                            <label for="descripcion">Descripción</label>
                            @error('descripcion')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <p>
                            <label class="right">
                                <input type="checkbox" name="activo" />
                                <span>Activo</span>
                            </label>
                        </p>
                    </div>  
                    <button type="submit" class="btn btn-primary">Crear {{ $opcion }}</button>                
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
