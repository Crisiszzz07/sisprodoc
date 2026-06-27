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
                    <th scope="col">Título</th>
                    <th scope="col">Estudiantes</th>
                    <th scope="col">Asociar estudiante</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($propuestas_investigacion as $propuesta_investigacion)
                    <tr>
                        <th scope="row">{{ $propuesta_investigacion->titulo }}</th>
                        <th scope="row">
                            @foreach($propuesta_investigacion->usuarios()->get() as $usuario)
                              <li>{{ $usuario->name }}</li>
                            @endforeach
                        </th>
                        <th scope="row">
                            <a href="{{ route('AsociarEstudiantePropuesta.edit', $propuesta_investigacion) }}" class="btn btn-outline-light text-orange">
                                <i class="bi bi-arrow-right rigth"></i>
                            </a>
                        </th>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay propuestas de investigación a las que se le pueda asociar un estudiante.</p>
            @endif
            {{ $propuestas_investigacion->links() }}
        </div>
    </div>
@endsection


