@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @if(auth()->user()->roles()->count()==0)            
            <div class="alert alert-info" role="alert">
              No se le ha asociado un perfil aún. Espere a que se le asigne un perfil o comuniquese con el administrador del sistema.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
