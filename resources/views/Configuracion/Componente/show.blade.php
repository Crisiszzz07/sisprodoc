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
                        <a href="{{ route('Componente.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">                    
                    <div class="form-group col-md-6">
                        <label for="descripcion">Descripción:</label>
                        <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion', $componente->descripcion) }}" disabled readonly>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="orden">Orden:</label>
                        <input type="text" class="form-control" name="orden" id="orden" placeholder="Orden del {{ $opcion }}" value="{{ old('orden', $componente->orden) }}" disabled readonly>
                    </div>

                    <div class="form-group col-md-12 mt-3">
                        <div class="form-floating">
                          <textarea class="form-control @error('ayuda') is-invalid @enderror" name="ayuda" placeholder="Describa cómo debe completarse este componente" id="ayuda" style="height: 100px" disabled readonly>{{ old('ayuda', $componente->ayuda) }}</textarea>
                          <label for="ayuda">Ayuda</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
