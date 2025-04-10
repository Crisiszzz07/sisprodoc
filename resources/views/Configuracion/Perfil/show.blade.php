@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                <div class="col-4 text-end">
                    <a href="{{ route('Perfil.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-4">
                    <label for="name">Código:</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Código del {{ $opcion }}" value="{{ old('name', $perfil->name) }}" disabled readonly>
                </div>

                <div class="form-group col-md-8">
                    <label for="descripcion">Descripción:</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion', $perfil->descripcion) }}" disabled readonly>
                </div>
            </div>

            <div class="px-md-4 py-4">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-8">
                                <h5 class="titulo">Permisos</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="max-height: 500px; overflow: scroll;">
                        @if (count($permisos_perfil)>0)
                            <ul class="list-group">
                                @foreach($permisos_perfil as $permiso)
                                    <li class="list-group-item">{{ $permiso }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>No hay permisos asociados al {{ $opcion }}.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
