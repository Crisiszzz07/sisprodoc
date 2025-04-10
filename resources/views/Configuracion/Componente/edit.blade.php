@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h4 class="titulo">Modificar {{ $opcion }}</h4>
                    </div>
                    <div class="col-4 text-end">
                        <a href="{{ route('Componente.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" action="{{ route('Componente.update', $componente) }}">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}

                    <div class="row">   
                        <div class="form-group col-md-6">
                            <label for="descripcion">Descripción:</label>
                            <input type="text" class="form-control @error('descripcion') is-invalid @enderror" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion', $componente->descripcion) }}" required>
                            @error('descripcion')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="orden">Orden:</label>
                            <input type="number" class="form-control @error('orden') is-invalid @enderror" name="orden" id="orden" value="{{ old('orden', $componente->orden) }}"  min="1" required>
                            @error('orden')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <div class="form-group col-md-12 mt-3">
                            <div class="form-floating">
                              <textarea class="form-control @error('ayuda') is-invalid @enderror" name="ayuda" placeholder="Describa cómo debe completarse este componente" id="ayuda" style="height: 100px">{{ old('ayuda', $componente->ayuda) }}</textarea>
                              <label for="ayuda">Ayuda</label>
                            </div>
                            @error('ayuda')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Actualizar {{ $opcion }}</button>                
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
