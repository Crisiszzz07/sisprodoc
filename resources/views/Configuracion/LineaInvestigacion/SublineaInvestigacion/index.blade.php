@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                @can('SublineaInvestigacion.create')
                    <div class="col-4 text-end">
                        <a href="{{ route('SublineaInvestigacion.create') }}" class="btn btn-outline-primary">Nueva {{ $opcion }}</a>
                    </div>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($sublineas_investigacion->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    @can('SublineaInvestigacion.show')
                        <th scope="col"></th>
                    @endcan
                    @can('SublineaInvestigacion.edit')
                        <th scope="col"></th>
                    @endcan
                    <th scope="col">Nombre</th>
                    <th scope="col">Descripción</th>
                    <th scope="col">Estado</th>
                    @can('SublineaInvestigacion.destroy')
                        <th scope="col"></th>
                    @endcan
                </tr>
                </thead>
                <tbody>
                    @foreach($sublineas_investigacion as $sublinea_investigacion)
                    <tr>
                        @can('SublineaInvestigacion.show')
                            <td width="10px">
                                <a href="{{ route('SublineaInvestigacion.show', $sublinea_investigacion) }}" class="btn btn-outline-light text-info">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        @endcan

                        @can('SublineaInvestigacion.edit')
                            <td width="10px">
                                <a href="{{ route('SublineaInvestigacion.edit', $sublinea_investigacion->id) }}" class="btn btn-outline-light text-orange">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        @endcan
                        
                        <td scope="row">{{ $sublinea_investigacion->nombre }}</td>
                        <th scope="row">{{ $sublinea_investigacion->descripcion }}</th>
                        <td scope="row">@if ( $sublinea_investigacion->activo ==1)<p>Activo</p>@else <p>Inactivo</p>@endif </td>
                        
                        @can('SublineaInvestigacion.destroy')
                            <td width="10px">                            
                                <form action="{{ route('SublineaInvestigacion.destroy', $sublinea_investigacion) }}" method="POST" class="formulario-eliminar">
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
            {{ $sublineas_investigacion->links() }}
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.formulario-eliminar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere eliminar la sublinea de investigación?',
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
