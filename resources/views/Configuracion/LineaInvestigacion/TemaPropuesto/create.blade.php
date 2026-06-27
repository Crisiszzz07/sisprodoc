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
                        <a href="{{ route('TemaPropuesto.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" action="{{ route('TemaPropuesto.store') }}">
                    {{ csrf_field() }}

                        <div class="row">
                            <p><span style="color: red">*</span> campos obligatorios</p>
                            <div class="form-group col-md-6">
                                <label for="nombre"><span style="color: red">*</span>Nombre:</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" id="nombre" placeholder="Nombre del {{ $opcion }}" value="{{ old('nombre') }}" required>
                                @error('nombre')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="descripcion">Descripción:</label>
                                <input type="text" class="form-control @error('descripcion') is-invalid @enderror" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion') }}" >
                                @error('descripcion')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label ></label>
                                <div class="input-group mb-3">
                                  <label class="input-group-text" for="campoinvestigacionseleccionada"><span style="color: red">*</span>Campo de investigación</label>
                                  <select class="form-select @error('campoinvestigacionseleccionada') is-invalid @enderror" id="campoinvestigacionseleccionada" name="campoinvestigacionseleccionada">
                                    <option value="" selected>Ninguno</option>

                                    @foreach($campos_investigacion as $campo_investigacion)
                                        <option value="{{ $campo_investigacion->id }}">{{ $campo_investigacion->nombre }}</option>
                                    @endforeach

                                  </select>
                                    @error('campoinvestigacionseleccionada')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-end col-md-6 mt-3">
                                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                  <input type="radio" class="btn-check" name="activo" id="btnradio1" value="1" autocomplete="off" checked>
                                  <label class="btn btn-outline-primary" for="btnradio1">Activo</label>

                                  <input type="radio" class="btn-check" name="activo" id="btnradio2" value="0" autocomplete="off">
                                  <label class="btn btn-outline-danger" for="btnradio2">Inactivo</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-8">
                                                <h5 class="titulo">Responsables</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="localizar"></label>
                                        <input type="text" class="form-control" name="localizar" id="localizar" placeholder="Localizar">
                                    </div>
                                    <div class="card-body" style="max-height: 500px; overflow: scroll;">
                                        <table class="table table-striped" id="tbResponsables">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th scope="col">Nombre</th>
                                                <th>Estado</th>
                                                <th scope="col">Asignado</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($usuarios as $usuario)
                                                <tr>
                                                    <td scope="row">{{ $usuario->name }}</td>
                                                    <td>@if ( $usuario->activo ==1)<p>Activo</p>@else <p style="color: red;" class="fw-bold">Inactivo</p>@endif </td>
                                                    <td>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" id="chkAsignado"  name="usuariosseleccionados[]" value="{{$usuario->id}}">
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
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

@section('script')
<script>
    //Localizar registro en la tabla
    $(document).on('keyup', '#localizar', function () {
        var val = $(this).val().toString().toLowerCase();
        $("#tbResponsables tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
        });
    });    
</script>
@endsection
