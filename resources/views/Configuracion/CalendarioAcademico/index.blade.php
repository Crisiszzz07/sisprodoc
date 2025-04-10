@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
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
                <form method="POST" action="{{ route('CalendarioAcademico.update') }}">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                    <div class="row">
                        <div class="form-group col-12 col-md-3">
                            <label for="anno">Año:</label>
                            <input type="number" class="form-control @error('anno') is-invalid @enderror" name="anno" id="anno" value="{{ old('anno', $periodo->anno) }}" required min="1900">
                            @error('anno')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-12 col-md-3">
                            <label for="periodo">Periodo:</label>
                            <input type="number" class="form-control @error('periodo') is-invalid @enderror" name="periodo" id="periodo" value="{{ old('periodo', $periodo->periodo) }}" required min="1">
                            @error('periodo')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-3">
                            <label for="fechainicial">Fecha de inicio:</label>
                            <input type="date" class="form-control @error('fechainicial') is-invalid @enderror" name="fechainicial" id="fechainicial" placeholder="Fecha de inicio" value="{{ old('fechainicial', $periodo->fechainicio) }}" required>
                            @error('fechainicial')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-3">
                            <label for="fechafinal">Fecha de cierre:</label>
                            <input type="date" class="form-control @error('fechafinal') is-invalid @enderror" name="fechafinal" id="fechafinal" placeholder="Fecha de cierre"  value="{{ old('fechafinal', $periodo->fechafin) }}" required>
                            @error('fechafinal')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>

                    @can('CalendarioAcademico.edit')
                        <button type="submit" class="btn btn-primary mt-3">Actualizar {{ $opcion }}</button> 
                    @endcan               
                </form>
            </div>  
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
    </script>
@endsection