@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h4 class="titulo">Configuración de servidor de correo electrónico</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" action="{{ route('ServidorCorreoElectronico.update') }}">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}

                    <div class="row">   
                        <p><span style="color: red">*</span> campos obligatorios</p>
                        <div class="form-group col-md-4">
                            <label for="driver"><span style="color: red">*</span>Driver:</label>
                            <input type="text" class="form-control @error('driver') is-invalid @enderror" name="driver" id="driver" placeholder="Driver" value="{{ old('driver', $datos['driver']) }}" required>
                            @error('driver')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-4">
                            <label for="host"><span style="color: red">*</span>Host:</label>
                            <input type="text" class="form-control @error('host') is-invalid @enderror" name="host" id="host" placeholder="Host" value="{{ old('host', $datos['host']) }}" required>
                            @error('host')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-4">
                            <label for="puerto"><span style="color: red">*</span>Puerto:</label>
                            <input type="text" class="form-control @error('puerto') is-invalid @enderror" name="puerto" id="puerto" placeholder="Puerto" value="{{ old('puerto', $datos['puerto']) }}" required>
                            @error('puerto')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="email"><span style="color: red">*</span>Correo electrónico:</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $datos['email']) }}" required autocomplete="email" placeholder="Correo electrónico" >
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="password"><span style="color: red">*</span>Contraseña:</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Contraseña" required>

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-6 col-md-6">
                            <button type="submit" class="btn btn-primary mt-2">Actualizar</button>
                        </div>            

                        <div class="col-6 col-md-6 text-end">
                            <a href="{{ route('ServidorCorreoElectronico.test') }}" class="btn btn-outline-info mt-2"><i class="bi bi-envelope"></i>Prueba</a>
                        </div>   
                    </div>                 
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
