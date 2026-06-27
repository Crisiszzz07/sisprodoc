@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('title', $opcion.' - ')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                <div class="col-4">
                    <ul class="list-unstyled list-group list-group-horizontal justify-content-end">
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if ($proyectos->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col"></th>
                    <th scope="col">Título</th>
                    <th scope="col">Estado documento</th>
                    <th scope="col">Estado evaluación</th>
                    <th scope="col">Evaluar</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($proyectos as $proyecto)
                    <tr>
                        <td width="10px">
                            <a target="_blank" href="{{ route('EvaluarProyectoGrado.showproyecto', $proyecto) }}" class="btn btn-outline-light text-info">
                                <i class="bi bi-file-earmark-arrow-down-fill"></i>
                            </a>
                        </td>
                        
                        <th scope="row">{{ $proyecto->titulo }}</th>
                        <td scope="row">{{ $proyecto->descripcion_estado() }}</td>
                        <td scope="row">{{ $proyecto->descripcion_estado_jurado }}</td>
                        <td scope="row">
                            <a href="{{ route('EvaluarProyectoGrado.edit', $proyecto) }}" class="btn btn-outline-light text-orange">
                                <i class="bi bi-arrow-right rigth"></i>
                            </a>
                        </td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay proyectos de investigación pendientes por evaluar.</p>
            @endif
            {{ $proyectos->links() }}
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
    </script>
@endsection

