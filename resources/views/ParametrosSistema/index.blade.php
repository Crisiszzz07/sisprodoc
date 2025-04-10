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
            @if ($parametros_sistema->isNotEmpty())
            <table class="table table-striped align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col">Descripción</th>
                    <th scope="col">Valor</th>
                    @can('ParametrosSistema.edit')
                        <th scope="col"></th>
                        <th scope="col"></th>
                    @endcan
                </tr>
                </thead>
                <tbody>
                    @foreach($parametros_sistema as $parametro_sistema)
                    <tr>                        
                        <th scope="row">{{ $parametro_sistema->descripcionparametro }}</th>
                        <th scope="row">{{ $parametro_sistema->descripcionvalor }}</th>                        

                        @can('ParametrosSistema.edit')   
                            <form method="POST" action="{{ route('ParametrosSistema.update', $parametro_sistema) }}" enctype="multipart/form-data" class="formulario-actualizar">                                             
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                                @if ($parametro_sistema->tipo=='FILE')
                                    <td scope="row">                                 
                                        <input type="file" class="form-control @error('fileparametro') is-invalid @enderror form-control-sm" id="fileparametro" name="fileparametro" accept="{{ $parametro_sistema->validacion }}">
                                        @error('fileparametro')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                @elseif ($parametro_sistema->tipo=='CHOICE')
                                    <td scope="row">
                                        <select class="form-select  @error('choiceparametro') is-invalid @enderror" id="choiceparametro" name="choiceparametro">
                                            @foreach(explode(',',$parametro_sistema->validacion) as $opcionparametro)
                                                <option {{ ($parametro_sistema->valor==$opcionparametro ? 'selected' : '') }} value="{{ $opcionparametro }}">{{ $opcionparametro }}</option>
                                            @endforeach
                                        </select>
                                        @error('choiceparametro')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                @elseif ($parametro_sistema->tipo=='NUM')
                                    <td scope="row">
                                        <div class="form-group col-12 col-md-3">
                                            <input type="number" class="form-control @error('numparametro') is-invalid @enderror" name="numparametro" id="numparametro" value="{{ old('numparametro', $parametro_sistema->valor) }}">
                                            @error('numparametro')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                @elseif ($parametro_sistema->tipo=='NUMP')
                                    <td scope="row">
                                        <div class="form-group col-12 col-md-3">
                                            <input type="number" class="form-control @error('numparametro') is-invalid @enderror" name="numparametro" id="numparametro" value="{{ old('numparametro', $parametro_sistema->valor) }}" min="1">
                                            @error('numparametro')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                @elseif ($parametro_sistema->tipo=='NUMN')
                                    <td scope="row">
                                        <div class="form-group col-12 col-md-3">
                                            <input type="number" class="form-control @error('numparametro') is-invalid @enderror" name="numparametro" id="numparametro" value="{{ old('numparametro', $parametro_sistema->valor) }}" max="0">
                                            @error('numparametro')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                @elseif ($parametro_sistema->tipo=='ALPHA_DASH')
                                    <td scope="row">
                                        <div class="form-group col-12 col-md-12">
                                            <input type="text" class="form-control @error('alphaparametro') is-invalid @enderror" name="alphaparametro" id="alphaparametro" value="{{ old('alphaparametro', $parametro_sistema->valor) }}">
                                            @error('alphaparametro')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                @elseif ($parametro_sistema->tipo=='COLOR')
                                    <td scope="row">
                                        <div class="form-group col-12 col-md-12">
                                            <input type="color" class="form-control @error('colorparametro') is-invalid @enderror" name="colorparametro" id="colorparametro" value="{{ old('colorparametro', $parametro_sistema->valor) }}">
                                            @error('colorparametro')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                @endif
                                
                                <td width="10px">
                                    <button type="submit" class="btn btn-outline-light text-orange"><i class="bi bi-save-fill"></i></button></a>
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
            {{ $parametros_sistema->links() }}
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.formulario-actualizar').submit(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere actualizar el parámetro?',
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, actualizar',
            cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                this.submit();
            }
            })
        });
    </script>
@endsection