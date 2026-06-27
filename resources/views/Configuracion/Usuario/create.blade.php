@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h4 class="titulo">Crear {{ $opcion }}</h4>
                    </div>
                    <div class="col-4 text-end">
                        <a href="{{ route('Usuario.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
            <form method="POST" action="{{ route('Usuario.store') }}">
                {{ csrf_field() }}

                <div class="row">
                    <p><span style="color: red">*</span> campos obligatorios</p>
                    <div class="form-group col-md-6">
                        <label for="codigo">Código:</label>
                        <input type="text" class="form-control @error('codigo') is-invalid @enderror" name="codigo" id="codigo" placeholder="Código del {{ $opcion }}" value="{{ old('codigo') }}">
                        @error('codigo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="name"><span style="color: red">*</span>Nombre:</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" placeholder="Nombre del {{ $opcion }}" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="email"><span style="color: red">*</span>Correo electrónico:</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Correo electrónico del {{ $opcion }}" >
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label ></label>
                        <div class="input-group mb-3">
                          <label class="input-group-text" for="perfil">Perfil</label>
                          <select class="form-select" id="perfil" name="perfil">
                            <option value="" selected>Ninguno</option>

                            @foreach($perfiles as $perfil)
                                <option value="{{ $perfil->name }}">{{ $perfil->descripcion }}</option>
                            @endforeach

                          </select>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="programa">Programa:</label>
                        <input type="text" class="form-control @error('programa') is-invalid @enderror" name="programa" id="programa" placeholder="Programa al que pertenece" value="{{ old('programa') }}">
                        @error('programa')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group col-md-6  mb-3">
                        <label for="password"><span style="color: red">*</span>Contraseña:</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Contraseña del {{ $opcion }}" >

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group col-md-6  mb-3">
                        <label for="password-confirm"><span style="color: red">*</span>{{ __('Confirm Password') }}:</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Contraseña del {{ $opcion }}" >
                    </div>

                    <div class="text-end col-md-6">
                        <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                          <input type="radio" class="btn-check" name="activo" id="btnradio1" value="1" autocomplete="off" checked>
                          <label class="btn btn-outline-primary" for="btnradio1">Activo</label>

                          <input type="radio" class="btn-check" name="activo" id="btnradio2" value="0" autocomplete="off">
                          <label class="btn btn-outline-danger" for="btnradio2">Inactivo</label>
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

                        <div class="form-group col-12 mb-3">
                            <label for="localizar"></label>
                            <input type="text" class="form-control" name="localizar" id="localizar" placeholder="Localizar">
                        </div>

                        <div class="card-body" style="max-height: 500px; overflow: scroll;">
                            <table class="table table-striped table-hover align-middle" id="tbResponsabilidades">
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col">Descripción</th>
                                    <th scope="col">Asignado</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($responsabilidades as $responsabilidad)
                                    <tr>
                                        <td scope="row" data-bs-toggle="modal" data-bs-target="#listaModal" data-bs-titulo="{{$responsabilidad->description}}" data-bs-contenido={{$responsabilidad->listaopciones()}}>{{ $responsabilidad->description }}</td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="chkAsignado" name="responsabilidadesseleccionadas[]" value="{{$responsabilidad->id}}" >
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Crear {{ $opcion }}</button>                
            </form>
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
        //Localizar registro en la tabla
        $(document).on('keyup', '#localizar', function () {
            var val = $(this).val().toString().toLowerCase();
            $("#tbResponsabilidades tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
            });
        });    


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