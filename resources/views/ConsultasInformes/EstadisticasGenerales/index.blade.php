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
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="GET" target="_blank" action="{{ route('InformeEstadisticasGenerales.generar') }}">

                        <div class="row">

                            <div class="accordion col-12" id="accordionPanelsStayOpenExample">
                              <div class="accordion-item">
                                <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                    Filtros
                                  </button>
                                </h2>
                                <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                                  <div class="accordion-body">

                                        <div class="row">
                                            <div class="form-group col-12 col-md-3">
                                                <label for="annoinicial">Año inicial:</label>
                                                <input type="number" class="form-control @error('annoinicial') is-invalid @enderror" name="annoinicial" id="annoinicial" value="{{ old('annoinicial', 1900) }}" required min="1900">
                                                @error('annoinicial')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-12 col-md-3">
                                                <label for="annofinal">Año final:</label>
                                                <input type="number" class="form-control @error('annofinal') is-invalid @enderror" name="annofinal" id="annofinal" value="{{ old('annofinal', 3000) }}" required min="1900">
                                                @error('annofinal')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-12 col-md-3">
                                                <label for="periodoinicial">Periodo incial:</label>
                                                <input type="number" class="form-control @error('periodoinicial') is-invalid @enderror" name="periodoinicial" id="periodoinicial" value="{{ old('periodoinicial',1) }}" required min="1">
                                                @error('periodoinicial')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-12 col-md-3">
                                                <label for="periodofinal">Periodo final:</label>
                                                <input type="number" class="form-control @error('periodofinal') is-invalid @enderror" name="periodofinal" id="periodofinal" value="{{ old('periodofinal', 2) }}" required min="1">
                                                @error('periodofinal')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="nombre_trabajo_grado">Nombre del trabajo de grado:</label>
                                                <input type="text" class="form-control @error('nombre_trabajo_grado') is-invalid @enderror" name="nombre_trabajo_grado" id="nombre_trabajo_grado" value="{{ old('nombre_trabajo_grado') }}" >
                                                @error('nombre_trabajo_grado')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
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
                                                <label for="autores">Autores:</label>
                                                <input type="text" class="form-control @error('autores') is-invalid @enderror" name="autores" id="autores" value="{{ old('autores') }}" >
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
                                                <input type="text" class="form-control @error('cita') is-invalid @enderror" name="cita" id="cita" value="{{ old('cita') }}" >
                                                @error('cita')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-2">Generar informe</button>                
                    </form>
                </div>  
            </div>
        </div>
    </div>
</div>
@endsection


