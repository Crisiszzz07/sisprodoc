@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="row">
            <div class="col-8">
                <h4 class="titulo">Crear {{ $opcion }}</h4>
            </div>
            <div class="col-4 text-end">
                <a href="{{ route('LineaInvestigacion.index') }}" class="btn btn-outline-dark">Regresar al listado de {{ $opcion }}</a>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('LineaInvestigacion.store') }}">
                {{ csrf_field() }}

                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" id="nombre" placeholder="Nombre de la  {{ $opcion }}" value="{{ old('nombre') }}">
                    @error('nombre')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <input type="text" class="form-control @error('descripcion') is-invalid @enderror" name="descripcion" id="descripcion" placeholder="Descripción de la {{ $opcion }}" value="{{ old('descripcion') }}">
                    @error('descripcion')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="chkActivo" name="activo">
                    <label class="form-check-label" for="chkActivo">Activo</label>
                </div>

                <button type="submit" class="btn btn-primary">Crear {{ $opcion }}</button>
            </form>
        </div>
    </div>

@endsection
