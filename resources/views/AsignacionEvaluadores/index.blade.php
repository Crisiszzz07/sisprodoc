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
                    @can('PropuestaInvestigacion.show')
                        <th scope="col"></th>
                    @endcan
                    <th scope="col">Título</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Procesar</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($propuestas_investigacion as $propuesta_investigacion)
                    <tr>
                        @can('PropuestaInvestigacion.show')
                            @if (\App\ParametrosSistema::where('codigo','propca')->pluck('valor')[0]=='C')
                                <td width="10px">
                                    <a target="_blank" href="{{ route('Pdf.show', $propuesta_investigacion) }}" class="btn btn-outline-light text-info">
                                        <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                    </a>
                                </td>
                            @else
                                <td width="10px">
                                    <a target="_blank" href="{{ route('PropuestaInvestigacion.download', $propuesta_investigacion) }}" class="btn btn-outline-light text-info">
                                        <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                    </a>
                                </td>
                            @endif
                        @endcan

                        
                        <th scope="row">{{ $propuesta_investigacion->titulo }}</th>
                        <th scope="row">{{ $propuesta_investigacion->estado }}</th>
                        <th scope="row">
                            <a href="{{ route('AsignacionEvaluadores.edit', $propuesta_investigacion) }}" class="btn btn-outline-light text-orange">
                                <i class="bi bi-arrow-right rigth"></i>
                            </a>
                        </th>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay {{ $opcion }} creada.</p>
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

