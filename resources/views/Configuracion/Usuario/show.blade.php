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
                        <a href="{{ route('Usuario.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name">Código:</label>
                        <input type="text" class="form-control" name="codigo" id="codigo" placeholder="Código del {{ $opcion }}" value="{{ old('codigo', $usuario->codigo) }}" disabled readonly>
                    </div>
                    
                    <div class="form-group col-md-6">
                        <label for="name">Nombre:</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Nombre del {{ $opcion }}" value="{{ old('nombre', $usuario->name) }}" disabled readonly>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="email">Correo electrónico:</label>
                        <input type="text" class="form-control" name="email" id="email" placeholder="Correo electrónico" value="{{ old('Correo electrónico', $usuario->email) }}" disabled readonly>
                    </div>

                    <div class="form-group col-md-6  mb-3">
                        <label for="descripcion">Perfil:</label>
                        <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Perfil del {{ $opcion }}" value="{{ old('descripcion', $perfil ? $perfil->descripcion : 'Ninguno') }}" disabled readonly>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="programa">Programa:</label>
                        <input type="text" class="form-control @error('programa') is-invalid @enderror" name="programa" id="programa" placeholder="Programa al que pertenece" value="{{ old('programa', $usuario->programa) }}"  disabled readonly>
                        @error('programa')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="text-end col-md-6">
                        <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                          <input type="radio" class="btn-check" name="activo" id="btnradio1" value="1" autocomplete="off" {{ $usuario->activo ? 'checked':'' }}  disabled readonly>
                          <label class="btn btn-outline-primary" for="btnradio1"  disabled readonly>Activo</label>

                          <input type="radio" class="btn-check" name="activo" id="btnradio2" value="0" autocomplete="off" {{ $usuario->activo ? '':'checked'}}  disabled readonly>
                          <label class="btn btn-outline-danger" for="btnradio2"  disabled readonly>Inactivo</label>
                        </div>
                    </div>
                </div>

                <div class="px-md-4 py-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="titulo">Responsabilidades</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body" style="max-height: 500px; overflow: scroll;">
                            @if (count($usuario->responsabilidades)>0)
                                <ul class="list-group">
                                    @foreach($usuario->responsabilidades as $responsabilidad)
                                        <li class="list-group-item" data-bs-toggle="modal" data-bs-target="#listaModal" data-bs-titulo="{{$responsabilidad->description}}" data-bs-contenido={{$responsabilidad->listaopciones()}}>{{ $responsabilidad->description }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p>No hay responsabilidades asociadas al {{ $opcion }}.</p>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="listaModal" tabindex="-1" aria-labelledby="listaModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="listaModalLabel">titulo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <ul class="list-group" id="ulLGOpciones">
            </ul>
          </div>
        </form>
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
        var listaModal = document.getElementById('listaModal');
        listaModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var titulo = button.getAttribute('data-bs-titulo');
            var responsabilidad = button.getAttribute('data-bs-contenido');
            var responsabilidadJSON = JSON.parse(responsabilidad);
            var modalTitle = listaModal.querySelector('.modal-title');
            var modalBodyInput = listaModal.querySelector('.modal-body input');

            modalTitle.textContent = 'Opciones de responsabilidad: ' + titulo;
            
            var element = document.getElementById("ulLGOpciones");
            while (element.firstChild) {
              element.removeChild(element.firstChild);
            }

            for(var i=0; i < responsabilidadJSON.length; i++){
                var fila=responsabilidadJSON[i]['model'];

                var btn = document.createElement("li");
                var att = document.createAttribute("class");       // Create a "class" attribute
                att.value = "list-group-item";                           // Set the value of the class attribute
                btn.setAttributeNode(att); 

                btn.innerHTML=fila;
                document.getElementById("ulLGOpciones").appendChild(btn);
            };
        });
    </script>
@endsection