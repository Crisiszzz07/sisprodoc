@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">Notificaciones</h4>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if (auth()->user()->notifications->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Descripción</th>
                    <th scope="col"></th>
                </tr>
                </thead>
                <tbody>
                    @foreach(auth()->user()->notifications as $notification)
                    <tr>
                        
                        <th scope="row">{{ $notification->data['titulo'] }}</th>
                        <td scope="row">{{ $notification->data['descripcion'] }}</td>
                        <td scope="row">{{ $notification->created_at->diffForHumans() }}</td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay notificaciones.</p>
            @endif
        </div>
    </div>
@endsection

