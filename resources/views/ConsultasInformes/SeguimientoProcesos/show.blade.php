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
                    <div class="col-4 text-end">
                        <a href="{{ route('InformeSeguimientoProcesos.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="row">
                        <div class="form-group col-12 col-md-9 mb-3">
                            <label for="titulo">Título:</label>
                            <input type="text" class="form-control" id="titulo" placeholder="Titulo" value="{{ old('titulo', $investigacion->titulo) }}" disabled="true">
                        </div>

                        <div class="form-group col-12 col-md-3 mt-3">

                        @if($investigacion->tipo_investigacion_id===2 || $investigacion->tipo_investigacion_id===3)
                        @if ($investigacion->disponible())
                            <a target="_blank" href="{{ route('InformeSeguimientoProcesos.download', $investigacion) }}" class="btn btn-outline-light text-info">
                                <i class="bi bi-file-earmark-arrow-down-fill"></i>
                            </a>                
                        @else
                            <input type="text" class="form-control" placeholder="Documento no encontrado" value="No hay documento adjunto." disabled="true">  
                        @endif            
                        @else                    
                            <a target="_blank" href="{{ route('InformeSeguimientoProcesos.download', $investigacion) }}" class="btn btn-outline-light text-info">
                                <i class="bi bi-file-earmark-arrow-down-fill"></i>
                            </a>
                        @endif
                        </div>

                        <div class="form-group col-12 col-md-6 mb-3">
                            <label for="estado">Estado:</label>
                            <input type="text" class="form-control" id="estado" placeholder="Estado" value="{{ old('estado', $investigacion->descripcion_estado()) }}" disabled="true">
                        </div>

                        <div class="form-group col-12 col-md-6 mb-3">
                            <label for="autorizacion">Autorización:</label>
                            @if ($investigacion->autorizacion_generada())

                                @if ($investigacion->autorizacion_disponible())               
                                    <a target="_blank" href="{{ route('InformeSeguimientoProcesos.downloadautorizacion', $investigacion) }}" class="btn btn-outline-light text-info">
                                        <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                    </a>     
                                @else
                                    <input type="text" class="form-control" placeholder="Documento de autorización no encontrado" value="No hay documento adjunto." disabled="true">  
                                @endif
                            @else
                                <input type="text" class="form-control" placeholder="Sin autorización generada" value="No se emitió autorización." disabled="true">  
                            @endif
                        </div>
                    </div>  

                    <div class="col-md-12 mb-3">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-8">
                                        <h5 class="titulo">Autores</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" style="max-height: 500px; overflow: scroll;">
                                <ul class="list-group">
                                    @foreach($investigacion->usuarios()->get() as $autor)
                                        <li class="list-group-item">{{ $autor->name }} - {{ $autor->email }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-8">
                                        <h5 class="titulo">Tutores</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" style="max-height: 500px; overflow: scroll;">
                                @if (count($investigacion_tutores)>0)
                                    <ul class="list-group">
                                        @foreach($investigacion_tutores as $investigacion_tutor)
                                            <li class="list-group-item">{{ $investigacion_tutor->name }} - {{ $investigacion_tutor->email }} - Estado: {{ $investigacion_tutor->descripcion_estado }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>No hay tutores asociados</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($investigacion->tipo_investigacion_id===3)
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-8">
                                        <h5 class="titulo">Jurados</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" style="max-height: 500px; overflow: scroll;">
                                @if (count($investigacion_jurados)>0)
                                    <ul class="list-group">
                                        @foreach($investigacion_jurados as $investigacion_jurado)
                                            <li class="list-group-item">{{ $investigacion_jurado->name }} - {{ $investigacion_jurado->email }} - Estado: {{ $investigacion_jurado->descripcion_estado }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>No hay tutores asociados</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

