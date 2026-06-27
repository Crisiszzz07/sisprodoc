@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="row">
            <div class="col-8">
                <h4 class="titulo">{{ $opcion }}</h4>
            </div>
            <div class="col-4 text-end">
                <a href="{{ route('LineaInvestigacion.index') }}" class="btn btn-outline-dark">Regresar al listado de {{ $opcion }}</a>
            </div>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Nombre del grupo de investigación" value="{{ old('nombre', $linea_investigacion->nombre) }}" disabled readonly>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción del grupo de insvestigación" value="{{ old('descripcion', $linea_investigacion->descripcion) }}" disabled readonly>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="activo" id="activo" disabled readonly {{ $linea_investigacion->activo ? 'checked':'' }}>
                <label class="form-check-label" for="activo">Activo</label>
            </div>
        </div>
    </div>

@endsection
