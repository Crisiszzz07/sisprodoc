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
            @if ($propuestas_investigacion->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col"></th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Título</th>
                    <th scope="col">Estado documento</th>
                    <th scope="col">Estado evaluación</th>
                    <th scope="col">Evaluar</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($propuestas_investigacion as $propuesta_investigacion)
                    <tr>
                        <td width="10px">
                            <a target="_blank" href="{{ route('EvaluarInvestigacion.showpropuesta', $propuesta_investigacion) }}" class="btn btn-outline-light text-info">
                                <i class="bi bi-file-earmark-arrow-down-fill"></i>
                            </a>
                        </td>                        
                        <td scope="row">{{ $propuesta_investigacion->descripcion_tipo() }}</td>
                        <th scope="row">{{ $propuesta_investigacion->titulo }}</th>
                        <td scope="row">{{ $propuesta_investigacion->descripcion_estado() }}</td>
                        <td scope="row">{{ $propuesta_investigacion->descripcion_estado_tutor }}</td>
                        <td scope="row">
                            <a href="{{ route('EvaluarInvestigacion.edit', $propuesta_investigacion) }}" class="btn btn-outline-light text-orange">
                                <i class="bi bi-arrow-right rigth"></i>
                            </a>
                        </td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay investigación pendiente por validar.</p>
            @endif
            {{ $propuestas_investigacion->links() }}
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

