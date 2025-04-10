@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if ($formatos->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col">Descripción</th>
                    <th scope="col">Archivo</th>

                    @can('Formato.edit')
                        <th scope="col"></th>
                        <th scope="col"></th>
                    @endcan
                </tr>
                </thead>
                <tbody>
                    @foreach($formatos as $formato)
                    <tr>
                        <th scope="row">{{ $formato->descripcion }}</th>                                                
                        <td scope="row"> 
                            @if (is_null($formato->nombrearchivo) || empty($formato->nombrearchivo))
                                No hay formato adjunto.
                            @else
                                <a href="{{ route('Formato.download', $formato->id) }}" target="_blank">
                                    <i class="bi bi-arrow-down-circle-fill"></i>{{ $formato->nombrearchivo }}
                                </a>
                            @endif
                        </td>

                        @can('Formato.edit')   
                            <form method="POST" action="{{ route('Formato.update', $formato->id) }}" enctype="multipart/form-data">                                             
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                                <td scope="row">                                 
                                    <input type="file" class="form-control form-control-sm" name="archivoformato">
                                </td>
                                
                                <td width="10px">
                                    <button type="submit" class="btn btn-outline-light text-orange"><i class="bi bi-upload"></i></button></a>
                                </td>
                            </form>
                        @endcan
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay {{ $opcion }} creado.</p>
            @endif
            {{ $formatos->links() }}
        </div>
    </div>
@endsection

