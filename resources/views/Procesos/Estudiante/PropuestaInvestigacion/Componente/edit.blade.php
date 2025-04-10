@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('header')
    <script src="{{ asset('/vendors/ckeditor/ckeditor.js') }}"></script>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h4 class="titulo">Actualizar {{ $componente->descripcion }}</h4>
                    </div>
                    <div class="col-4 text-end">
                        <a href="{{ route('PropuestaInvestigacion.edit', $propuesta_investigacion) }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar a {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" action="{{ route('PropuestaInvestigacion.actualizar_componente', [$propuesta_investigacion, $componente_investigacion]) }}">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}

                    <div class="row">   
                        <div class="form-group col-md-12">
                            <textarea class="ckeditor" name="textocomponente" id="textocomponente" rows="10" cols="80" class="form-control @error('textocomponente') is-invalid @enderror" >@if($componente_investigacion->textoComponente()->last()) {{$componente_investigacion->textoComponente()->last()->texto}}
                                @endif
                            </textarea>
                            @error('textocomponente')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-12 col-md-6">
                            <button type="submit" class="btn btn-primary mt-3">Actualizar</button>   
                        </div>   

                        <div class="col-12 col-md-2 text-end mt-3" data-bs-toggle="modal" data-bs-target="#observacionModal" data-bs-titulo="Ayuda componente" data-bs-contenido="{{$componente->ayuda}}">
                            <a href="#" class="btn btn-outline-primary"><i class="bi bi-info-circle-fill"></i></i></i>Ayuda</a>
                        </div> 

                        <div class="col-12 col-md-2 text-end mt-3" onclick="mostrarOcultarHistorial()">
                            <a href="#" class="btn btn-outline-primary"><i class="bi bi-clock-history"></i>Historial</a>
                        </div>   

                        <div class="col-12 col-md-2 text-end mt-3" data-bs-toggle="modal" data-bs-target="#observacionModal" data-bs-titulo="Observaciones componente" data-bs-contenido="{{$componente_investigacion->observaciones_componente()}}">
                            <a href="#" class="btn btn-outline-primary"><i class="bi bi-window"></i></i>Observaciones</a>
                        </div>   
                    </div>              
                </form>
            </div>
        </div>
    </div>
</div>

    <div class="modal fade" id="observacionModal" tabindex="-1" aria-labelledby="observacionModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="observacionModalLabel"></h5>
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

    <div class="accordion mt-4" id="div_historial" style="display: none;">
    @foreach($historial as $registro)
      <div class="accordion-item">
        <h2 class="accordion-header {{$registro->fuente=='Componente'?'':'bg-info'}}" id="panelsStayOpen-heading{{$registro->no}}">
          <button class="accordion-button collapsed justify-content-md-end" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse{{$registro->no}}" aria-expanded="false" aria-controls="panelsStayOpen-collapse{{$registro->no}}">
            {{$registro->fuente}} - {{$registro->created_at}}
          </button>
        </h2>
        <div id="panelsStayOpen-collapse{{$registro->no}}" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-heading{{$registro->no}}">
          <div class="accordion-body">
            {!! $registro->texto !!}
          </div>
        </div>
      </div>
    @endforeach
    </div>

@endsection

@section('script')
    <script> 
        var observacionModal = document.getElementById('observacionModal');
        observacionModal.addEventListener('show.bs.modal', function (event) {
            debugger;
            var button = event.relatedTarget;
            var titulo = button.getAttribute('data-bs-titulo');
            var modalTitle = observacionModal.querySelector('.modal-title');
            modalTitle.textContent = titulo;

            var observaciones = button.getAttribute('data-bs-contenido');

            try{
                var observacionesJSON = JSON.parse(observaciones);
                var modalBodyInput = observacionModal.querySelector('.modal-body input');

                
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
            }catch(e){
                var btn = document.createElement("p");

                btn.innerHTML=observaciones;
                document.getElementById("observacionModalBody").appendChild(btn);
            }

        }); 

        function mostrarOcultarHistorial() {
        var x = document.getElementById("div_historial");
        if (x.style.display === "none") {
            x.style.display = "block";
        } else {
            x.style.display = "none";
        }
}
    </script>
@endsection

