@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('title', $opcion.' - ')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if ($investigaciones->isNotEmpty())
            <div class="accordion accordion-flush" id="accordionFlushExample">
              <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingOne">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                    Filtros
                  </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                  <div class="accordion-body">
                    <form method="GET" action="{{ route('InformeSeguimientoProcesos.index') }}">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="nombre_trabajo_grado">Título:</label>
                                <input type="text" class="form-control" name="nombre_trabajo_grado" id="nombre_trabajo_grado" value="{{ old('nombre_trabajo_grado', $data['nombre_trabajo_grado']) }}" >
                            </div>

                            <div class="form-group col-md-3">
                                <label for="tipo_investigcacion">Tipo de investigación:</label>
                                <input type="text" class="form-control" name="tipo_investigcacion" id="tipo_investigcacion" value="{{ old('tipo_investigcacion', $data['tipo_investigcacion']) }}" >
                            </div>
                            <div class="form-group col-md-3">
                                <label for="estado">Estado:</label>
                                <input type="text" class="form-control" name="estado" id="estado" value="{{ old('estado', $data['estado']) }}" >
                            </div>
                            <div class="form-group col-md-6">
                                <label for="autor">Autor:</label>
                                <input type="text" class="form-control" name="autor" id="autor" value="{{ old('autor', $data['autor']) }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="asesor">Asesor:</label>
                                <input type="text" class="form-control" name="asesor" id="asesor" value="{{ old('asesor', $data['asesor']) }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="jurado">Jurado:</label>
                                <input type="text" class="form-control" name="jurado" id="jurado" value="{{ old('jurado', $data['jurado']) }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="area">Area:</label>
                                <input type="text" class="form-control" name="area" id="area" value="{{ old('area', $data['area']) }}" >
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-2"><i class="bi bi-sliders"></i>Filtrar</button>                
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col"></th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Título</th>
                    <th scope="col">Estado</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($investigaciones as $investigacion)
                    <tr>
                        <td width="10px">
                            <a href="{{ route('InformeSeguimientoProcesos.show', $investigacion) }}" class="btn btn-outline-light text-info">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </td>
                        <td scope="row">{{ $investigacion->descripcion_tipo() }}</td>
                        <th scope="row">{{ $investigacion->titulo }}</th>
                        <th scope="row">{{ $investigacion->descripcion_estado() }}</th>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay investigación a la que realizar seguimiento.</p>
            @endif
            {{ $investigaciones->links() }}
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        function mensajeFormatoNoDisponible(){
            Swal.fire({
              icon: 'error',
              title: 'Formato no encontrado',
              text: 'Comuníquese con el administrador.'
            })     
        }   

        function mensajePropuestaNoEncontrada(){
            Swal.fire({
              icon: 'info',
              title: 'Propuesta no encontrada',
              text: 'No se ha encontrado una propuesta cargada, si cree que es un error, Comuníquese con el administrador.'
            })     
        }     
    </script>
@endsection

