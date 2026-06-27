@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <div class="row">
                    <h4 class="titulo col s12 m6">{{ $opcion }}</h4>
                    <a href="{{ route('TemaPropuesto.index') }}" class="waves-effect waves-light btn right"><i class="material-icons left">arrow_back</i>Regresar al listado de {{ $opcion }}</a>
                </div>   
                <div class="row">

                    <div class="input-field col s12 m6">
                        <input id="codigo" type="text" class="grey-text text-darken-4" value="{{ old('codigo', $tema_propuesto->codigo) }}" required name="codigo" disabled readonly>
                        <label class="grey-text text-darken-3" for="codigo">Código</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input id="descripcion" type="text" class="grey-text text-darken-4" value="{{ old('descripcion', $tema_propuesto->descripcion) }}" required name="descripcion" disabled readonly>
                        <label class="grey-text text-darken-3" for="descripcion">Descripción</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input id="campoInvestigacionSeleccionado_nombre" type="text" class="grey-text text-darken-4" value="{{ $campoInvestigacionSeleccionado==='' ? 'Ninguno' : $campoInvestigacionSeleccionado }}" required name="campoInvestigacionSeleccionado_nombre" disabled readonly>
                        <label class="grey-text text-darken-3" for="campoInvestigacionSeleccionado_nombre">Campo de Investigación</label>
                    </div>

                    <p>
                        <label class="right">
                            <input type="checkbox" name="activo" disabled readonly {{ $tema_propuesto->activo ? 'checked':'' }}/>
                            <span class="grey-text text-darken-3">{{ $tema_propuesto->activo ? 'Activo':'Inactivo' }}</span>
                        </label>
                    </p>

                    <div class="col s12">
                        <ul class="collection with-header">
                            <li class="collection-header"><h5>Responsables</h5></li>
                            @if (count($usuarios_tema)>0)
                            <div style="max-height: 500px; overflow: scroll;">
                                @foreach($usuarios_tema as $usuario_tema)

                                <li class="collection-item">{{ $usuario_tema }}</li>
                                @endforeach
                            </div>
                            @else
                            <p>No hay responsables asociados al {{ $opcion }}.</p>
                            @endif
                        </ul>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>
@endsection
