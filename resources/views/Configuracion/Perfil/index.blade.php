@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                @can('Perfil.create')
                    <div class="col-4 text-end">
                        <a href="{{ route('Perfil.create') }}" class="btn btn-outline-primary">Nuevo {{ $opcion }}</a>
                    </div>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($perfiles->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>

                    @can('Perfil.show')
                    <th scope="col"></th>
                    @endcan
                    @can('Perfil.edit')
                    <th scope="col"></th>
                    @endcan
                    <th scope="col">Código</th>
                    <th scope="col">Descripción</th>

                    @can('Perfil.destroy')
                    <th scope="col"></th>
                    @endcan
                </tr>
                </thead>
                <tbody>
                    @foreach($perfiles as $perfil)
                    <tr>
                        @can('Perfil.show')
                            <td width="10px">
                                <a href="{{ route('Perfil.show', $perfil) }}" class="btn btn-outline-light text-info">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        @endcan

                        @can('Perfil.edit')
                            <td width="10px">
                                <a href="{{ route('Perfil.edit', $perfil->id) }}" class="btn btn-outline-light text-orange">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        @endcan
                        
                        <th scope="row">{{ $perfil->name }}</th>
                        <th scope="row">{{ $perfil->descripcion }}</th>
                        
                        @can('Perfil.destroy')
                            <td width="10px">                            
                                <form action="{{ route('Perfil.destroy', $perfil) }}" method="POST">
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
            {{ $perfiles->links() }}
        </div>
    </div>
@endsection
