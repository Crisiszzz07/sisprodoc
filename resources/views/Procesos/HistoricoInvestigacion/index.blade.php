@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                @can('HistoricoInvestigacion.create')
                    <div class="col-6 col-md-2 text-end" data-bs-toggle="modal" data-bs-target="#importarModal">
                        <a href="#" class="btn btn-outline-success">Importar</a>
                    </div>
                    <div class="col-6 col-md-2 text-end">
                        <a href="{{ route('HistoricoInvestigacion.create') }}" class="btn btn-outline-primary">Nuevo</a>
                    </div>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($historico_investigaciones->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>

                    @can('HistoricoInvestigacion.show')
                        <th scope="col"></th>
                    @endcan
                    @can('HistoricoInvestigacion.edit')
                        <th scope="col"></th>
                    @endcan
                    <th scope="col">Título</th>
                    <th scope="col">Tipo</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($historico_investigaciones as $historico_investigacion)
                    <tr>
                        @can('HistoricoInvestigacion.show')
                            <td width="10px">
                                <a href="{{ route('HistoricoInvestigacion.show', $historico_investigacion) }}" class="btn btn-outline-light text-info">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        @endcan

                        @can('HistoricoInvestigacion.edit')
                            <td width="10px">
                                <a href="{{ route('HistoricoInvestigacion.edit', $historico_investigacion->id) }}" class="btn btn-outline-light text-orange">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        @endcan
                        
                        <td scope="row">{{ $historico_investigacion->nombre_trabajo_grado }}</td>
                        <th scope="row">{{ $historico_investigacion->tipoInvestigacion()->get()[0]->descripcion }}</th>

                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay {{ $opcion }} creado.</p>
            @endif
            {{ $historico_investigaciones->links() }}
        </div>
    </div>

    <div class="modal fade" id="importarModal" tabindex="-1" aria-labelledby="observacionModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="observacionModalLabel">Importar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body" id="observacionModalBody">
            <div class="col-12 text-end">            
                <a target="_blank" href="{{ route('HistoricoInvestigacion.downloadplantilla') }}" class="btn btn-outline-light text-info">
                    <i class="bi bi-file-earmark-arrow-down-fill"></i> Descargar plantilla
                </a>
            </div>

            <form method="POST" action="{{ route('HistoricoInvestigacion.import') }}" enctype="multipart/form-data">
                {{ method_field('GET') }}
                {{ csrf_field() }}
                <div class="col-md-12">
                    <label for="datosimportar">Datos</label>
                    <div class="input-group mb-3">
                        <input type="file" class="form-control form-control-sm" name="datosimportar">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Cargar</button>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
@endsection

