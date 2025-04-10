@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6">
                    <h4 class="titulo">Modificar {{ $opcion }}</h4>
                </div>
                <div class="col-6 col-md-6 text-end">
                    <a href="{{ route('PropuestaInvestigacion.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('PropuestaInvestigacion.update', $propuesta_investigacion) }}" enctype="multipart/form-data">
            	{{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="row">
                    <div class="form-group col-12 col-md-12 mb-3">
                        <label for="titulo">Título:</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo" id="titulo" placeholder="Descripción del {{ $opcion }}" value="{{ old('titulo', $propuesta_investigacion->titulo) }}" required>
                        @error('titulo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>                

                <div class="row">
                    @if(\App\ParametrosSistema::where('codigo','maxestudianteinvestigacion')->pluck('valor')[0]>1)
                    <div class="col-6 col-md-3">
                    @else                    
                    <div class="col-6 col-md-6">
                    @endif
                        <button type="submit" class="btn btn-primary mt-3">Actualizar título</button>  
                    </div>    

                    @if(\App\ParametrosSistema::where('codigo','maxestudianteinvestigacion')->pluck('valor')[0]>1)
                    <div class="col-6 col-md-3 mt-2">
                        <a href="{{ route('PropuestaInvestigacion.estudiante', $propuesta_investigacion) }}" class="btn btn-outline-success"><i class="bi bi-person-plus-fill"></i>Agregar estudiante</a>
                    </div>    
                    @endif

                    <div class="col-12 col-md-6 mt-2 text-end" data-bs-toggle="modal" data-bs-target="#observacionModal" data-bs-titulo="Observaciones generales" data-bs-contenido="{{$propuesta_investigacion->observaciones_investigacion()}}">
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-window"></i></i>Observaciones generales</a>
                    </div>   
                </div> 
            </form>

            <div class="px-md-4 py-4">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-8">
                                <h5 class="titulo">Componentes</h5>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-12 mb-3">
                        <label for="localizar"></label>
                        <input type="text" class="form-control" name="localizar" id="localizar" placeholder="Localizar">
                    </div>

                    <div class="card-body" style="max-height: 500px; overflow: scroll;">
                        @if ($componentes->isNotEmpty())
                        <table class="table table-striped table-hover align-middle" id="tbComponentes">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">Descripción</th>
                                <th scope="col">Acción</th>
                                <th scope="col">Estado</th>
                                <th scope="col"></th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($componentes as $componente)
                                <tr>
                                    <td scope="row">{{ $componente->descripcion }}</td>
                                    <td>
                                        <div class="col-6 col-md-6 text-end">
                                            <a href="{{ route('PropuestaInvestigacion.componente', [$propuesta_investigacion, $componente]) }}" class="btn btn-outline-orange">Actualizar<i class="bi bi-arrow-right rigth"></i></a>                                            
                                        </div>
                                    </td>
                                    <td>@if($componente_investigacion->where('id_componente',$componente->id)->last())
                                            {{$componente_investigacion->where('id_componente',$componente->id)->last()->descripcion_estado()}}
                                        @else
                                            Sin crear
                                        @endif
                                    </td>
                                    <td scope="row" data-bs-toggle="modal" data-bs-target="#observacionModal" data-bs-titulo="Observaciones componente" data-bs-contenido="@if($componente_investigacion->where('id_componente',$componente->id)->last()){{$componente_investigacion->where('id_componente',$componente->id)->last()->observaciones_componente()}}@endif"><i class="bi bi-window"></i></i>Observaciones</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                            <p>No hay componentes creados. Comuniquese con el administrador del sistema para poder continuar.</p>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="observacionModal" tabindex="-1" aria-labelledby="observacionModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="observacionModalLabel">Observaciones</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body" id="observacionModalBody">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
@endsection


@section('script')
    <script> 
        //Localizar registro en la tabla
        $(document).on('keyup', '#localizar', function () {
            var val = $(this).val().toString().toLowerCase();
            $("#tbComponentes tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
            });
        });      

        var observacionModal = document.getElementById('observacionModal');
        observacionModal.addEventListener('show.bs.modal', function (event) {
            
            var button = event.relatedTarget;
            var titulo = button.getAttribute('data-bs-titulo');
            var observaciones = button.getAttribute('data-bs-contenido');
            var observacionesJSON = JSON.parse(observaciones);
            var modalTitle = observacionModal.querySelector('.modal-title');
            var modalBodyInput = observacionModal.querySelector('.modal-body input');

            modalTitle.textContent = titulo;
            
            var element = document.getElementById("observacionModalBody");
            while (element.firstChild) {
              element.removeChild(element.firstChild);
            }

            for(var i=0; i < observacionesJSON.length; i++){
                var fila=observacionesJSON[i]['texto'];

                var btn = document.createElement("p");

                btn.innerHTML=fila;
                document.getElementById("observacionModalBody").appendChild(btn);
            };
        }); 
    </script>
@endsection
