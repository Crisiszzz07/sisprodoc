@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                @can('Componente.create')
                    <div class="col-4 text-end">
                        <a href="{{ route('Componente.create') }}" class="btn btn-outline-primary">Nuevo {{ $opcion }}</a>
                    </div>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($componentes->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col">Descripción</th>
                    <th scope="col">Orden</th>
                    <th scope="col"></th>
                </tr>
                </thead>
                <tbody>
                    @foreach($componentes as $componente)
                    <tr>
                        @can('Componente.show')
                            <td width="10px">
                                <a href="{{ route('Componente.show', $componente) }}" class="btn btn-outline-light text-info">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        @endcan

                        @can('Componente.edit')
                            <td width="10px">
                                <a href="{{ route('Componente.edit', $componente->id) }}" class="btn btn-outline-light text-orange">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        @endcan
                        
                        <th scope="row">{{ $componente->descripcion }}</th>
                        <th scope="row">{{ $componente->orden }}</th>
                        
                        @can('Componente.destroy')
                            <td width="10px">                            
                                <form action="{{ route('Componente.destroy', $componente) }}" method="POST" class="formulario-eliminar">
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
                <p>No hay {{ $opcion }} creado.</p>
            @endif
            {{ $componentes->links() }}
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.formulario-eliminar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere eliminar el componente?',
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
