@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('title', $opcion.' - ')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-8">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                <div class="col-4">
                    <ul class="list-unstyled list-group list-group-horizontal justify-content-end">
                        <li>
                            <a href="{{ ($formato->disponible() ? route('Formato.download', '1'):'#') }}" target="{{ ($formato->disponible() ? '_blank':'') }}" class="btn btn-outline-primary" onclick="{{ ($formato->disponible() ? '':'mensajeFormatoNoDisponible()') }}">
                                <i class="bi bi-arrow-down-circle-fill"></i>Formato
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if ($anteproyectos->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    <th scope="col"></th>
                    <th scope="col">Título</th>
                    <th scope="col">Estado</th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                </tr>
                </thead>
                <tbody>
                    @foreach($anteproyectos as $anteproyecto)
                    <tr>
                        <td width="10px">
                            <a target="_blank" href="{{ route('Anteproyecto.download', $anteproyecto) }}" class="btn btn-outline-light text-info">
                                <i class="bi bi-file-earmark-arrow-down-fill"></i>
                            </a>
                        </td>
                        <th scope="row">{{ $anteproyecto->titulo }}</th>
                        <th scope="row">{{ $anteproyecto->descripcion_estado() }}</th>
                        <th scope="row">
                        @if($anteproyecto->estado_id!=3 && $anteproyecto->estado_id!=5  && $anteproyecto->estado_id!=6 && $anteproyecto->estado_id!=4)
                            <a href="{{ route('Anteproyecto.edit', $anteproyecto) }}" class="btn btn-outline-light text-orange">
                                <i class="bi bi-arrow-right rigth"></i>
                            </a>
                        @endif
                        </th>
                        
                        <th scope="row">
                            @if($anteproyecto->estado_id==2 || $anteproyecto->estado_id==8)
                                <a href="#" class="btn btn-outline-light text-orange accion-inscribir" title="Inscribir/Enviar">
                                    <i class="bi bi-capslock-fill"></i>
                                </a>      
                                <a id="ejecutarInscribir" href="{{ route('Anteproyecto.validar', $anteproyecto) }}" style="display:none;"></a>                                 
                            @elseif($anteproyecto->estado_id==1 || $anteproyecto->estado_id==7)
                                <a href="#" class="btn btn-outline-light text-orange" onclick="mensajeCargarAnteproyecto();" title="Cargar anteproyecto para inscribir">
                                    <i class="bi bi-capslock-fill"></i>
                                </a>                        
                            @endif
                        </th>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay anteproyectos asociados.</p>
            @endif
            {{ $anteproyectos->links() }}
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function mensajeFormatoNoDisponible(){
            Swal.fire({
              icon: 'error',
              title: 'Formato no encontrado',
              text: 'Comuníquese con el administrador.'
            })     
        }     

        function mensajeCargarAnteproyecto(){
            Swal.fire({
              icon: 'info',
              title: 'Archivo principal de Anteproyecto pendiente por cargar',
              text: 'Debe cargar el archivo principal del anteproyecto para poder enviarlo a revisión.'
            })     
        }

        $('.accion-inscribir').click(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere enviar el anteproyecto?',
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, enviar',
            cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                $("#ejecutarInscribir")[0].click();
            }
            })
        });
    </script>
@endsection

