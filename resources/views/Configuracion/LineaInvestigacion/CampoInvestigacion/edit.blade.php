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
                        <a href="{{ route('CampoInvestigacion.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" action="{{ route('CampoInvestigacion.update', $campo_investigacion) }}">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}

                    <div class="row">   
                        <div class="form-group col-md-6">
                            <label for="nombre">Nombre:</label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" placeholder="Nombre del {{ $opcion }}" value="{{ old('nombre', $campo_investigacion->nombre) }}" name="nombre" required="">
                            @error('nombre')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="descripcion">Descripción:</label>
                            <input type="text" class="form-control @error('descripcion') is-invalid @enderror" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion', $campo_investigacion->descripcion) }}" >
                            @error('descripcion')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label ></label>
                            <div class="input-group mb-3">
                            <label class="input-group-text" for="sublineainvestigacionseleccionada">Sublinea de investigación</label>
                            <select class="form-select @error('sublineainvestigacionseleccionada') is-invalid @enderror" id="sublineainvestigacionseleccionada" name="sublineainvestigacionseleccionada">
                                <option value="" {{ $campo_investigacion->sublinea_investigacion_id==='' ? 'selected' : '' }}>Ninguno</option>

                                @foreach($sublineas_investigacion as $sublinea_investigacion)
                                    <option {{ $campo_investigacion==='' ? '' : ($campo_investigacion->sublinea_investigacion_id===$sublinea_investigacion->id ? 'selected' : '') }} value="{{ $sublinea_investigacion->id }}">{{ $sublinea_investigacion->nombre }}</option>
                                @endforeach

                            </select>
                            @error('sublineainvestigacionseleccionada')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            </div>
                        </div>

                        <div class="text-end col-md-12">
                            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                              <input type="radio" class="btn-check" name="activo" id="btnradio1" value="1" autocomplete="off" {{ $campo_investigacion->activo ? 'checked':'' }}>
                              <label class="btn btn-outline-primary" for="btnradio1">Activo</label>

                              <input type="radio" class="btn-check" name="activo" id="btnradio2" value="0" autocomplete="off" {{ $campo_investigacion->activo ? '':'checked'}}>
                              <label class="btn btn-outline-danger" for="btnradio2">Inactivo</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar {{ $opcion }}</button>                
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
