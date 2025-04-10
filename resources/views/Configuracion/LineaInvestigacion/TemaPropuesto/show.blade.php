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
                        <a href="{{ route('TemaPropuesto.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Nombre del {{ $opcion }}" value="{{ old('nombre', $tema_propuesto->nombre) }}" disabled readonly>
                    </div>
                    
                    <div class="form-group col-md-6">
                        <label for="descripcion">Descripción:</label>
                        <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion', $tema_propuesto->descripcion) }}" disabled readonly>
                    </div>

                    <div class="form-group col-md-6 mt-2">
                        <label for="campoInvestigacionSeleccionado_nombre">Campo de investigación:</label>
                        <input type="text" class="form-control" name="campoInvestigacionSeleccionado_nombre" id="campoInvestigacionSeleccionado_nombre" placeholder="Campo de investigación del {{ $opcion }}" value="{{ old('campoInvestigacionSeleccionado_nombre', $campoInvestigacionSeleccionado ? $campoInvestigacionSeleccionado : 'Ninguno') }}" disabled readonly>
                    </div>

                    <div class="text-end col-md-6 mt-3">
                        <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                          <input type="radio" class="btn-check" name="activo" id="btnradio1" value="1" autocomplete="off" {{ $tema_propuesto->activo ? 'checked':'' }} disabled readonly>
                          <label class="btn btn-outline-primary" for="btnradio1" disabled readonly>Activo</label>

                          <input type="radio" class="btn-check" name="activo" id="btnradio2" value="0" autocomplete="off" {{ $tema_propuesto->activo ? '':'checked'}} disabled readonly>
                          <label class="btn btn-outline-danger" for="btnradio2" disabled readonly>Inactivo</label>
                        </div>
                    </div>

                    <div class="col-md-12 mt-3">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-8">
                                        <h5 class="titulo">Responsables</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" style="max-height: 500px; overflow: scroll;">
                                @if (count($tema_propuesto->responsables)>0)
                                    <ul class="list-group">
                                        @foreach($tema_propuesto->responsables as $usuario_tema)
                                            <li class="list-group-item">Nombre: {{ $usuario_tema->name }} - Estado: @if ( $usuario_tema->activo ==1)<span>Activo</span>@else <span style="color: red;" class="fw-bold">Inactivo</span>@endif</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>No hay responsables asociados al {{ $opcion }}.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

