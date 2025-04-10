@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6 col-md-6 col-lg-6">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                <div class="col-12 col-md-6 col-lg-6 text-end">
                    <a href="{{ route('CertificarProyectoGrado.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de proyectos de grado pendientes de certificación</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('CertificarProyectoGrado.update', $proyecto) }}" enctype="multipart/form-data" class="formulario-certificar">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="row">
                    <div class="form-group col-10 col-md-10 col-lg-11 mb-3">
                        <label for="titulo">Título:</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo" id="titulo" placeholder="Descripción del {{ $opcion }}" value="{{ old('titulo', $proyecto->titulo) }}"  disabled readonly>
                    </div>

                    <div class="col-2 col-md-2 col-lg-1 mt-3">
                        <a target="_blank" href="{{ route('CertificarProyectoGrado.showproyecto', $proyecto) }}" class="btn btn-outline-light text-info">
                            <i class="bi bi-file-earmark-arrow-down-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="archivosadicionalescargar">Certificado</label>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control form-control-sm" name="archivocertificado">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="archivosadicionalescargar">Archivos adicionales</label>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control form-control-sm" name="archivosadicionalescargar[]" multiple>
                        </div>
                    </div>
                </div>

                <button type="submit" name="certificar" class="btn btn-primary mt-3 realizaraccion">Certificar</button>  
                  
            </form>
        </div>
    </div>
@endsection


@section('script')
    <script type="text/javascript">
    </script>
@endsection
