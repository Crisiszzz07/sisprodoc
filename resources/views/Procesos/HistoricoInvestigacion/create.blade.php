@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h4 class="titulo">Crear {{ $opcion }}</h4>
                    </div>
                    <div class="col-4 text-end">
                        <a href="{{ route('HistoricoInvestigacion.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" action="{{ route('HistoricoInvestigacion.store') }}" enctype="multipart/form-data">
                    {{ csrf_field() }}

                        <div class="row">

                            <div class="form-group col-12 col-md-3">
                                <label for="anno">Año:</label>
                                <input type="number" class="form-control @error('anno') is-invalid @enderror" name="anno" id="anno" value="{{ old('anno', 1900) }}" required min="1900">
                                @error('anno')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-12 col-md-3">
                                <label for="periodo">Periodo:</label>
                                <input type="number" class="form-control @error('periodo') is-invalid @enderror" name="periodo" id="periodo" value="{{ old('periodo', 1) }}" required min="1">
                                @error('periodo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label ></label>
                                <div class="input-group mb-3">
                                  <label class="input-group-text" for="area">Area</label>
                                  <select class="form-select @error('area') is-invalid @enderror" id="area" name="area">
                                    <option value="" selected>Ninguno</option>

                                    @foreach($areas as $area)
                                        <option value="{{ $area->nombre }}">{{ $area->nombre }}</option>
                                    @endforeach

                                  </select>
                                    @error('area')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="empresa">Empresa:</label>
                                <input type="text" class="form-control @error('empresa') is-invalid @enderror" name="empresa" id="empresa" value="{{ old('empresa') }}">
                                @error('empresa')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="nombre_trabajo_grado">Nombre trabajo de grado:</label>
                                <input type="text" class="form-control @error('nombre_trabajo_grado') is-invalid @enderror" name="nombre_trabajo_grado" id="nombre_trabajo_grado" value="{{ old('nombre_trabajo_grado') }}" required>
                                @error('nombre_trabajo_grado')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="autores">Autores:</label>
                                <input type="text" class="form-control @error('autores') is-invalid @enderror" name="autores" id="autores" value="{{ old('autores') }}" required>
                                @error('autores')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="asesor_metodologico">Asesor metodológico:</label>
                                <input type="text" class="form-control @error('asesor_metodologico') is-invalid @enderror" name="asesor_metodologico" id="asesor_metodologico" value="{{ old('asesor_metodologico') }}">
                                @error('asesor_metodologico')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="asesor_disciplinar">Asesor disciplinar:</label>
                                <input type="text" class="form-control @error('asesor_disciplinar') is-invalid @enderror" name="asesor_disciplinar" id="asesor_disciplinar" value="{{ old('asesor_disciplinar') }}">
                                @error('asesor_disciplinar')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="jurado">Jurado:</label>
                                <input type="text" class="form-control @error('jurado') is-invalid @enderror" name="jurado" id="jurado" value="{{ old('jurado') }}">
                                @error('jurado')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-md-12">
                                <label for="cita">Cita:</label>
                                <input type="text" class="form-control @error('cita') is-invalid @enderror" name="cita" id="cita" value="{{ old('cita') }}">
                                @error('cita')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="archivoprincipal">Archivo principal</label>
                                <div class="input-group mb-3">
                                    <input type="file" class="form-control form-control-sm" name="archivoprincipal">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="archivosadicionales">Archivos adicionales</label>
                                    <div class="input-group mb-3">
                                        <input type="file" multiple="multiple" class="form-control form-control-sm" name="archivosadicionales[]">
                                    </div>
                                </div>
                            </div>  
                        </div>

                        <button type="submit" class="btn btn-primary mt-2">Crear {{ $opcion }}</button>                
                    </form>
                </div>  
            </div>
        </div>
    </div>
</div>
@endsection


