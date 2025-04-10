@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-4">
                    <h4 class="titulo">Modificar {{ $opcion }}</h4>
                </div>
                <div class="col-8">
                    <ul class="list-unstyled list-group list-group-horizontal justify-content-end">
                        <li>
                            <a href="{{ ($formato->disponible() ? route('Formato.download', '1'):'#') }}" target="{{ ($formato->disponible() ? '_blank':'') }}" class="btn btn-outline-primary" onclick="{{ ($formato->disponible() ? '':'mensajeFormatoNoDisponible()') }}">
                                <i class="bi bi-arrow-down-circle-fill"></i>Formato
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('Anteproyecto.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('Anteproyecto.update', $anteproyecto) }}" enctype="multipart/form-data">
            	{{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="row">
                    <div class="form-group col-12 col-md-9 mb-3">
                        <label for="titulo">Título:</label>
                        <input type="text" class="form-control" id="titulo" placeholder="Titulo de anteproyecto" value="{{ old('titulo', $anteproyecto->titulo) }}" disabled="true">
                    </div>

                    <div class="form-group col-12 col-md-3 mt-3">
                    @if ($anteproyecto->disponible())
                        <a target="_blank" href="{{ route('Anteproyecto.download', $anteproyecto) }}" class="btn btn-outline-light text-info">
                            <i class="bi bi-file-earmark-arrow-down-fill"></i>
                        </a>                
                    @else
                        <input type="text" class="form-control" placeholder="Documento no encontrado" value="No hay documento adjunto." disabled="true">  
                    @endif
                    </div>
                </div>   
                
                <div class="row">
                    <div class="col-md-4">
                        <label for="archivoprincipal">Archivo principal</label>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control form-control-sm" name="archivoprincipal">
                        </div>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="revision">Revisión:</label>
                    @if ($anteproyecto->contieneArchivoRevision())
                        <div class="input-group mb-3">
                        <a href="{{ route('ProyectoGrado.descargarrevision', $anteproyecto->id) }}" id="revision" target="_blank">
                            <i class="bi bi-arrow-down-circle-fill"></i>Descargar archivo revisión
                        </a>                    
                        </div>                    
                    @else
                        <input type="text" class="form-control" id="revision" placeholder="Documento revisión" value="Sin documento de revisión adjunto." disabled="true">   
                    @endif
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar {{ $opcion }}</button>
            </form>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        function mensajeFormatoNoDisponible(){
            Swal.fire({
              icon: 'error',
              title: 'Formato no encontrado',
              text: 'Comuníquese con el administrador.'
            })     
        }     
    </script>
@endsection