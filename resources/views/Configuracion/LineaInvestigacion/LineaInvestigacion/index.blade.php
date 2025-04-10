@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                @can('LineaInvestigacion.create')
                    <div class="col-4 text-end">
                        <a href="{{ route('LineaInvestigacion.create') }}" class="btn btn-outline-primary">Nueva {{ $opcion }}</a>
                    </div>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($lineas_investigacion->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    @can('LineaInvestigacion.show')
                    <th scope="col"></th>
                    @endcan
                    @can('LineaInvestigacion.edit')
                    <th scope="col"></th>
                    @endcan
                    <th scope="col">Nombre</th>
                    <th scope="col">Descripción</th>
                    <th scope="col">Estado</th>

                    @can('LineaInvestigacion.destroy')
                        <th scope="col"></th>
                    @endcan
                </tr>
                </thead>
                <tbody>
                    @foreach($lineas_investigacion as $linea_investigacion)
                    <tr>
                        @can('LineaInvestigacion.show')
                            <td width="10px">
                                <a href="{{ route('LineaInvestigacion.show', $linea_investigacion) }}" class="btn btn-outline-light text-info">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        @endcan

                        @can('LineaInvestigacion.edit')
                            <td width="10px">
                                <a href="{{ route('LineaInvestigacion.edit', $linea_investigacion->id) }}" class="btn btn-outline-light text-orange">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        @endcan
                        
                        <td scope="row">{{ $linea_investigacion->nombre }}</td>
                        <th scope="row">{{ $linea_investigacion->descripcion }}</th>
                        <td scope="row">@if ( $linea_investigacion->activo ==1)<p>Activo</p>@else <p>Inactivo</p>@endif </td>
                        
                        @can('LineaInvestigacion.destroy')
                            <td width="10px">                            
                                <form action="{{ route('LineaInvestigacion.destroy', $linea_investigacion) }}" method="POST" class="formulario-eliminar">
                                    {{ csrf_field() }}
                                    {{ method_field('DELETE') }}
                                    <button type="submit" class="btn btn-outline-light"><span class="bi bi-trash-fill text-danger"></span></button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay {{ $opcion }} creada.</p>
            @endif
            {{ $lineas_investigacion->links() }}
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.formulario-eliminar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere eliminar la linea de investigación?',
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                this.submit();
            }
            })
        });
    </script>
@endsection
