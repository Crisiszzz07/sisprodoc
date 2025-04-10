@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                @can('TemaPropuesto.create')
                    <div class="col-4 text-end">
                        <a href="{{ route('TemaPropuesto.create') }}" class="btn btn-outline-primary">Nueva {{ $opcion }}</a>
                    </div>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($temas_propuestos->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    @can('TemaPropuesto.show')
                        <th scope="col"></th>
                    @endcan
                    @can('TemaPropuesto.edit')
                        <th scope="col"></th>
                    @endcan
                    <th scope="col">Nombre</th>
                    <th scope="col">Descripción</th>
                    <th scope="col">Estado</th>
                    @can('TemaPropuesto.destroy')
                        <th scope="col"></th>
                    @endcan
                </tr>
                </thead>
                <tbody>
                    @foreach($temas_propuestos as $tema_propuesto)
                    <tr>
                        @can('TemaPropuesto.show')
                            <td width="10px">
                                <a href="{{ route('TemaPropuesto.show', $tema_propuesto) }}" class="btn btn-outline-light text-info">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        @endcan

                        @can('TemaPropuesto.edit')
                            <td width="10px">
                                <a href="{{ route('TemaPropuesto.edit', $tema_propuesto->id) }}" class="btn btn-outline-light text-orange">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        @endcan
                        
                        <td scope="row">{{ $tema_propuesto->nombre }}</td>
                        <th scope="row">{{ $tema_propuesto->descripcion }}</th>
                        <td scope="row">@if ( $tema_propuesto->activo ==1)<p>Activo</p>@else <p>Inactivo</p>@endif </td>
                        
                        @can('TemaPropuesto.destroy')
                            <td width="10px">                            
                                <form action="{{ route('TemaPropuesto.destroy', $tema_propuesto) }}" method="POST" class="formulario-eliminar">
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
            {{ $temas_propuestos->links() }}
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.formulario-eliminar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere eliminar el tema?',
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