@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('title', $opcion.' - ')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">Propuestas asociadas</h4>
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
                    <th scope="col">Título</th>
                    <th scope="col">Estado</th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                </tr>
                </thead>
                <tbody>
                    @foreach($propuestas_investigacion as $propuesta_investigacion)
                    <tr>                        
                        <td width="10px">
                            <a target="_blank" href="{{ route('PropuestaInvestigacion.showpdf', $propuesta_investigacion) }}" class="btn btn-outline-light text-info">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </td>
                        <th scope="row">{{ $propuesta_investigacion->titulo }}</th>
                        <th scope="row">{{ $propuesta_investigacion->descripcion_estado() }}</th>

                        <td width="10px">                            
                            <form action="{{ route('InvestigacionAsociada.aceptar', $propuesta_investigacion) }}" method="POST" class="formulario-aceptar">
                                {{ csrf_field() }}
                                {{ method_field('GET') }}
                                <button type="submit" class="btn btn-outline-success"><span class="bi bi-check-circle-fill"></span>Aceptar</button>
                            </form>
                        </td>

                        <td width="10px">                            
                            <form action="{{ route('InvestigacionAsociada.rechazar', $propuesta_investigacion) }}" method="POST" class="formulario-rechazar">
                                {{ csrf_field() }}
                                {{ method_field('GET') }}
                                <button type="submit" class="btn btn-outline-danger"><span class="bi bi-x-square-fill"></span>Rechazar</button>
                            </form>
                        </td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay propuestas asociadas.</p>
            @endif
            {{ $propuestas_investigacion->links() }}
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        $('.formulario-rechazar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que desea rechazar la asociación a la propuesta de investigación?',
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, rechazar',
            cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                this.submit();
            }
            })
        });

        $('.formulario-aceptar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que desea ser asociado a la propuesta de investigación?',
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, aceptar',
            cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                this.submit();
            }
            })
        });
    </script>
@endsection

