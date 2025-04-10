@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6">
                    <h4 class="titulo">Modificar {{ $opcion }}</h4>
                </div>
                <div class="col-6 col-md-6 text-end">
                    <a href="{{ route('PropuestaInvestigacion.edit', $propuesta_investigacion) }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('PropuestaInvestigacion.consultarestudiante', $propuesta_investigacion) }}" enctype="multipart/form-data">
            	{{ method_field('GET') }}
                {{ csrf_field() }}

                <div class="row">
                    <div class="form-group col-12 col-md-12 mb-3">
                        <label for="titulo">Título:</label>
                        <input type="text" class="form-control"  id="titulo" placeholder="Descripción del {{ $opcion }}" value="{{ old('titulo', $propuesta_investigacion->titulo) }}" disabled readonly>
                    </div>
                </div>                

                <div class="row">

                    @if(\App\ParametrosSistema::where('codigo','maxestudianteinvestigacion')->pluck('valor')[0]>1)
                    <div class="form-group col-md-6">
                        <label for="codigoconsultar">Código estudiante:</label>
                        <input type="text" class="form-control @error('codigoconsultar') is-invalid @enderror" name="codigoconsultar" id="codigoconsultar" placeholder="Código del estudiante a consultar" value="{{ old('codigoconsultar') }}">
                        @error('codigoconsultar')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="col-6 col-md-6">
                        <button type="submit" class="btn btn-primary mt-4">Consultar</button>  
                    </div>    
                    @endif

                </div> 
            </form>


            @if($usuarioestudiante)
            <form method="POST" action="{{ route('PropuestaInvestigacion.asociarestudiante', $propuesta_investigacion) }}" enctype="multipart/form-data">
                {{ method_field('GET') }}
                {{ csrf_field() }}

                <div class="row">

                    @if(\App\ParametrosSistema::where('codigo','maxestudianteinvestigacion')->pluck('valor')[0]>1)
                    <div class="form-group col-12 col-md-5 mt-3">
                        <label for="codigoasociar">Código estudiante:</label>
                        <input type="text" class="form-control @error('codigoasociar') is-invalid @enderror" name="codigoasociar" id="codigoasociar" placeholder="Código del estudiante a asociar" value="{{ old('codigoasociar',$usuarioestudiante->codigo) }}" readonly>
                        @error('codigoasociar')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group col-12 col-md-5 mt-3">
                        <label for="name">Nombre del estudiante:</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" placeholder="Nombre del estudiante a asociar" value="{{ old('name',$usuarioestudiante->name) }}" disabled readonly>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="col-12 col-md-2 mt-4">
                        <button type="submit" class="btn btn-primary">Asociar</button>  
                    </div>    
                    @endif

                </div> 
            </form>  
            @endif

            <div class="px-md-4 py-4">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-8">
                                <h5 class="titulo">Estudiantes asociados</h5>
                            </div>
                        </div>
                    </div>

                    <div class="card-body" style="max-height: 500px; overflow: scroll;">
                        <table class="table table-striped table-hover align-middle" id="tbComponentes">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Nombre</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($propuesta_investigacion->usuarios as $estudianteactual)
                                <tr>
                                    <td scope="row">{{ $estudianteactual->codigo }}</td>
                                    <td scope="row">{{ $estudianteactual->name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="px-md-4 py-4">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-8">
                                <h5 class="titulo">Estudiantes pendientes de asignación</h5>
                            </div>
                        </div>
                    </div>

                    <div class="card-body" style="max-height: 500px; overflow: scroll;">
                        @if ($propuesta_investigacion->usuarios_pendientes_investigacion()->isNotEmpty())
                        <table class="table table-striped table-hover align-middle" id="tbComponentes">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Nombre</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($propuesta_investigacion->usuarios_pendientes_investigacion() as $estudiantependiente)
                                <tr>
                                    <td scope="row">{{ $estudiantependiente->codigo }}</td>
                                    <td scope="row">{{ $estudiantependiente->name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                            <p>No hay estudiantes pendientes de asignación.</p>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection


@section('script')
    <script> 
    </script>
@endsection
