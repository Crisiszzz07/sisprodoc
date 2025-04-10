@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6">
                    <h4 class="titulo">Modificar {{ $opcion }}</h4>
                </div>
                <div class="col-6 col-md-6 text-end">
                    <a href="{{ route('AsignacionEvaluadores.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('AsignacionEvaluadores.update', $propuesta_investigacion) }}" enctype="multipart/form-data">
            	{{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="row">
                    <div class="form-group col-12 col-md-12 mb-3">
                        <label for="titulo">Título:</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo" id="titulo" placeholder="Descripción del {{ $opcion }}" value="{{ old('titulo', $propuesta_investigacion->titulo) }}" required>
                        @error('titulo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                
                <div class="px-md-4 py-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="titulo">Evaluadores</h5>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-12 mb-3">
                            <label for="localizar"></label>
                            <input type="text" class="form-control" name="localizar" id="localizar" placeholder="Localizar">
                        </div>

                        <div class="card-body" style="max-height: 500px; overflow: scroll;">
                            <table class="table table-striped table-hover align-middle" id="tbResponsables">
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
                                        <td scope="row">0</td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="chkAsignado" name="usuariosseleccionados[]" value="{{$usuario->codigo}}" {{ is_array($usuariosrelacionados) && in_array("$usuario->codigo", $usuariosrelacionados) ? 'checked':'' }}>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Asignar {{ $opcion }}</button>                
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
