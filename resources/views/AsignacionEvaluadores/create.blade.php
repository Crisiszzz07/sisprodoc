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
                        <a href="{{ route('PropuestaInvestigacion.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" action="{{ route('PropuestaInvestigacion.store') }}">
                    {{ csrf_field() }}

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="titulo">Título:</label>
                                <input type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo" id="titulo" placeholder="Título de {{ $opcion }}" value="{{ old('titulo') }}" required>
                                @error('titulo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label ></label>
                                <div class="input-group mb-3">
                                    <label class="input-group-text" for="temapropuestoseleccionado">Tema propuesto</label>
                                    <select class="form-select  @error('temapropuestoseleccionado') is-invalid @enderror" id="temapropuestoseleccionado" name="temapropuestoseleccionado">
                                        <option value="" selected>Ninguno</option>

                                        @foreach($temas_propuestos as $tema_propuesto)
                                            <option value="{{ $tema_propuesto->codigo }}">{{ $tema_propuesto->descripcion }}</option>
                                        @endforeach
                                    </select>
                                    @error('temapropuestoseleccionado')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Crear {{ $opcion }}</button>                
                    </form>
                </div>  
            </div>
        </div>
    </div>
</div>
@endsection
