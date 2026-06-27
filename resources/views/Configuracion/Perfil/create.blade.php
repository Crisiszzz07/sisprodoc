@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6 col-md-6">
                    <h4 class="titulo">Crear {{ $opcion }}</h4>
                </div>
                <div class="col-6 col-md-6 text-end">
                    <a href="{{ route('Perfil.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de {{ $opcion }}</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('Perfil.store') }}">
                {{ csrf_field() }}

                <div class="row">
                    <p><span style="color: red">*</span> campos obligatorios</p>
                    <div class="form-group col-12 col-md-4">
                        <label for="name"><span style="color: red">*</span>Código:</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" placeholder="Código del {{ $opcion }}" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group col-12 col-md-8">
                        <label for="descripcion"><span style="color: red">*</span>Descripción:</label>
                        <input type="text" class="form-control @error('descripcion') is-invalid @enderror" name="descripcion" id="descripcion" placeholder="Descripción del {{ $opcion }}" value="{{ old('descripcion') }}" required>
                        @error('descripcion')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="px-md-4 py-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="titulo">Permisos</h5>
                                </div>
                            </div>
                        </div>

                        <div class="accordion" id="accordionPanelsStayOpen">
                            @foreach($permisos->unique('grupo') as $grupo)
                              <div class="accordion-item">
                                <h2 class="accordion-header" id="panelsStayOpen-heading{{$grupo->id}}">
                                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse{{$grupo->id}}" aria-expanded="false" aria-controls="panelsStayOpen-collapseSubOne">
                                    {{$grupo->grupo}}
                                  </button>
                                </h2>
                                <div id="panelsStayOpen-collapse{{$grupo->id}}" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-heading{{$grupo->id}}">
                                  <div class="accordion-body">
                                    @foreach($permisos->where('grupo', '=', $grupo->grupo)->unique('agrupacion') as $agrupacion)
                                      <div class="accordion-item">
                                        <h2 class="accordion-header" id="panelsStayOpen-heading{{$grupo->id}}{{$agrupacion->id}}">
                                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse{{$grupo->id}}{{$agrupacion->id}}" aria-expanded="false" aria-controls="panelsStayOpen-collapse{{$grupo->id}}{{$agrupacion->id}}">
                                            {{$agrupacion->agrupacion}}
                                          </button>
                                        </h2>
                                        <div id="panelsStayOpen-collapse{{$grupo->id}}{{$agrupacion->id}}" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-heading{{$grupo->id}}{{$agrupacion->id}}">
                                          <div class="accordion-body">
                                            <div class="list-group">
                                                @foreach($permisos->where('grupo', '=', $grupo->grupo)->where('agrupacion', '=', $agrupacion->agrupacion) as $permiso)
                                                <label class="list-group-item">
                                                    <input class="form-check-input me-1" type="checkbox" id="chkAsignado" name="permission[]" value="{{$permiso->id}}" >
                                                    {{$permiso->descripcion}}
                                                </label>
                                                @endforeach
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    @endforeach
                                  </div>
                                </div>
                              </div>
                            @endforeach
                        </div>

                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Crear {{ $opcion }}</button>
            </form>
        </div>
    </div>

@endsection

@section('script')
    <script> 
        //Localizar registro en la tabla
        $(document).on('keyup', '#localizar', function () {
            var val = $(this).val().toString().toLowerCase();
            $("#tbPermisos tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
            });
        });  
    </script>
@endsection