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
                    
                    <div class="form-group col-md-6 mb-3">
                        <label for="descripcion">Descripción:</label>
                        <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion', $linea_investigacion->descripcion) }}" disabled readonly>
                    </div>

                    <div class="text-end col-md-12">
                        <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                          <input type="radio" class="btn-check" name="activo" id="btnradio1" value="1" autocomplete="off" disabled readonly {{ $linea_investigacion->activo ? 'checked':'' }}>
                          <label class="btn btn-outline-primary" for="btnradio1" disabled readonly >Activo</label>

                          <input type="radio" class="btn-check" name="activo" id="btnradio2" value="0" autocomplete="off" disabled readonly {{ $linea_investigacion->activo ? '':'checked'}}>
                          <label class="btn btn-outline-danger" for="btnradio2" disabled readonly >Inactivo</label>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

