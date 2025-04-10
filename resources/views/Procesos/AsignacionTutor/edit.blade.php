@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6">
                    <h4 class="titulo">Asignar tutor disciplinar</h4>
                </div>
                <div class="col-6 col-md-6 text-end">
                    <a href="{{ route('AsignacionTutor.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('AsignacionTutor.update', $propuesta_investigacion) }}" enctype="multipart/form-data">
            	{{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="row">
                    <div class="form-group col-11 col-md-11 mb-3">
                        <label for="titulo">Título:</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo" id="titulo" placeholder="Descripción del {{ $opcion }}" value="{{ old('titulo', $propuesta_investigacion->titulo) }}"  disabled readonly>
                    </div>
                    @if($propuesta_investigacion->tipo_investigacion_id===1)
                    <div class="col-1">
                        <a href="{{ route('AsignacionTutor.showpropuesta', $propuesta_investigacion) }}" target="_blank" class="btn btn-outline-primary"><i class="bi bi-eye-fill"></i></a>
                    </div>
                    @endif
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <label ></label>
                        <div class="input-group mb-3">
                            <label class="input-group-text" for="evaluacion">Acción</label>
                            <select class="form-select @error('evaluacion') is-invalid @enderror" id="evaluacion" name="evaluacion">
                                <option value="" selected>Ninguno</option>
                                <option value="20">Omitir</option>
                                <option value="4">Asignar tutor</option>
                                <option value="6">Rechazar</option>
                                <option value="12">Enviar a corregir</option>
                            </select>
                            @error('evaluacion')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-8">
                        <label for="motivo">Motivo:</label>
                        <input type="text" class="form-control @error('motivo') is-invalid @enderror" name="motivo" id="motivo" placeholder="Motivo de rechazo o corrección" value="{{ old('motivo') }}" >
                        @error('motivo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
<!--
                    <div class="col-md-4">
                        <label for="archivorevision">Archivo motivo</label>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control form-control-sm" name="archivorevision">
                        </div>
                    </div>
-->
                </div>

                <div class="px-md-4 py-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="titulo">Tutores</h5>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-12 mb-3">
                            <label for="localizar"></label>
                            <input type="text" class="form-control" name="localizar" id="localizar" placeholder="Localizar">
                        </div>

                        <div class="card-body" style="max-height: 500px; overflow: scroll;">
                            <table class="table table-striped table-hover align-middle " id="tbResponsables">
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Total proyectos asignados</th>
                                    <th scope="col">Asignado</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($usuarios as $usuario)
                                    <tr>
                                        <td scope="row">{{ $usuario->name }}</td>
                                        <td scope="row">{{ $usuario->cantidadPropuestasAsignadas() }}</td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('usuariosseleccionados') is-invalid @enderror" type="checkbox" id="chkAsignado" name="usuariosseleccionados[]" value="{{$usuario->id}}" {{ is_array($usuariosrelacionados) && in_array("$usuario->id", $usuariosrelacionados) ? 'checked disabled readonly':'' }}>
                                @error('usuariosseleccionados')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Enviar</button>                
            </form>

        </div>
    </div>
@endsection


@section('script')
    <script> 
        //Localizar registro en la tabla
        $(document).on('keyup', '#localizar', function () {
            var val = $(this).val().toString().toLowerCase();
            $("#tbComponentes tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
            });
        });       
    </script>
@endsection
