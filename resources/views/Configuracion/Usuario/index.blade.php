@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h4 class="titulo">{{ $opcion }}</h4>
                    </div>
                    @can('Usuario.create')
                    <div class="col-4 text-end">
                        <a href="{{ route('Usuario.create') }}" class="btn btn-outline-primary"><i class="bi bi-person-plus-fill left"></i>Nuevo {{ $opcion }}</a>
                    </div>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="row table-responsive">
                    @if ($usuarios->isNotEmpty())
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                @can('Usuario.show')
                                <th></th>
                                @endcan
                                @can('Usuario.edit')
                                <th></th>
                                @endcan
                                <th>Perfil</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Estado</th>
                                @can('Usuario.destroy')
                                <th></th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($usuarios as $usuario)
                            <tr>
                                @can('Usuario.show')
                                <td>
                                    <a href="{{ route('Usuario.show', $usuario) }}" class="btn btn-outline-light text-info">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                </td>
                                @endcan

                                @can('Usuario.edit')
                                <td>
                                    <a href="{{ route('Usuario.edit', $usuario) }}" class="btn btn-outline-light text-orange">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                </td>
                                @endcan

                                <td>{{ $usuario->roles[0]->descripcion }}</td>
                                <th>{{ $usuario->name }}</th>
                                <td>{{ $usuario->email }}</td>
                                <td>@if ( $usuario->activo ==1)<p>Activo</p>@else <p>Inactivo</p>@endif </td>
                                
                                @can('Usuario.destroy')
                                <td>                            
                                <form action="{{ route('Usuario.destroy', $usuario) }}" class="formulario-borrar" method="POST">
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
                    {{ $usuarios->links() }}
                </div> 
            </div>  
        </div>
    </div>
</div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.formulario-borrar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere eliminar el usuario?',
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Eliminar',
            cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                this.submit();
            }
            })
        });
    </script>
@endsection
