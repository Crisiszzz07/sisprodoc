@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h4 class="titulo">{{ $opcion }}</h4>
                    </div>
                    <div class="col-4 text-end">
                        <a href="{{ route('LineaInvestigacion.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Nombre del {{ $opcion }}" value="{{ old('nombre', $linea_investigacion->nombre) }}" disabled readonly>
                    </div>
                    
                    <div class="form-group col-md-6">
                        <label for="descripcion">Descripción:</label>
                        <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion', $linea_investigacion->descripcion) }}" disabled readonly>
                    </div>

                    <div class="form-check form-switch col-md-2 col-lg-1 offset-md-10 offset-lg-11">
                        <input class="form-check-input" type="checkbox" name="activo" id="activo" disabled readonly {{ $linea_investigacion->activo ? 'checked':'' }}>
                        <label class="form-check-label" for="activo">Activo</label>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

