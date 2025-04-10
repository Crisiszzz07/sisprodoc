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
                        @if(auth()->user()->can('Formato.download') && auth()->user()->contieneResponsabilidad('Formato.download'))
                            <li>
                                <a href="{{ ($formatos[0]->disponible() ? route('Formato.download', '1'):'#') }}" target="{{ ($formatos[0]->disponible() ? '_blank':'') }}" class="btn btn-outline-primary" onclick="{{ ($formatos[0]->disponible() ? '':'mensajeFormatoNoDisponible()') }}">
                                    <i class="bi bi-arrow-down-circle-fill"></i>Formato
                                </a>
                            </li>
                        @endif
                        @can('PropuestaInvestigacion.create')
                            <li>
                                <a href="{{ route('PropuestaInvestigacion.create') }}" class="btn btn-outline-primary"><i class="bi bi-file-plus-fill"></i>Nueva</a>
                            </li>
                        @endcan
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if ($propuestas_investigacion->isNotEmpty())
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                <tr>
                    @can('PropuestaInvestigacion.show')
                        <th scope="col"></th>
                    @endcan
                    @can('PropuestaInvestigacion.edit')
                        <th scope="col"></th>
                    @endcan
                    <th scope="col">Título</th>
                    <th scope="col">Estado</th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                </tr>
                </thead>
                <tbody>
                    @foreach($propuestas_investigacion as $propuesta_investigacion)
                    <tr>
                        @can('PropuestaInvestigacion.show')
                            <td width="10px">
                                <a target="_blank" href="{{ route('PropuestaInvestigacion.showpdf', $propuesta_investigacion) }}" class="btn btn-outline-light text-info">
                                    <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                </a>
                            </td>
                        @endcan

                        @can('PropuestaInvestigacion.edit')
                            <td width="10px">
                        @if($propuesta_investigacion->estado_id!=3 && $propuesta_investigacion->estado_id!=5  && $propuesta_investigacion->estado_id!=6 && $propuesta_investigacion->estado_id!=4)
                                <a href="{{ route('PropuestaInvestigacion.edit', $propuesta_investigacion) }}" class="btn btn-outline-light text-orange">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                        @endif
                            </td>
                        @endcan
                        
                        <th scope="row">{{ $propuesta_investigacion->titulo }}</th>
                        <th scope="row">{{ $propuesta_investigacion->descripcion_estado() }}</th>
                        <td scope="row" data-bs-toggle="modal" data-bs-target="#observacionModal" data-bs-titulo="Observaciones generales" data-bs-contenido="{{$propuesta_investigacion->observaciones_investigacion()}}"><i class="bi bi-window"></i></i>Observaciones</td>
                        <th scope="row">
                            @if($propuesta_investigacion->estado_id==2 || $propuesta_investigacion->estado_id==8)
                                <a href="#" class="btn btn-outline-light text-orange accion-inscribir" title="Inscribir/Enviar">
                                    <i class="bi bi-capslock-fill"></i>
                                </a>      
                                <a id="ejecutarInscribir" href="{{ route('PropuestaInvestigacion.validar', $propuesta_investigacion) }}" style="display:none;"></a>                            
                            @elseif($propuesta_investigacion->estado_id==1 || $propuesta_investigacion->estado_id==7)
                                <a href="#" class="btn btn-outline-light text-orange" onclick="mensajeActualizarComponentes();" title="Actualizar componentes para inscribir">
                                    <i class="bi bi-capslock-fill"></i>
                                </a>                                      
                            @endif
                        </th>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No hay {{ $opcion }} creada.</p>
            @endif
            {{ $propuestas_investigacion->links() }}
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
    <script type="text/javascript">
        function mensajeFormatoNoDisponible(){
            Swal.fire({
              icon: 'error',
              title: 'Formato no encontrado',
              text: 'Comuníquese con el administrador.'
            })     
        }   

        function mensajePropuestaNoEncontrada(){
            Swal.fire({
              icon: 'info',
              title: 'Propuesta no encontrada',
              text: 'No se ha encontrado una propuesta cargada, si cree que es un error, Comuníquese con el administrador.'
            })     
        }     

        function mensajeActualizarComponentes(){
            Swal.fire({
              icon: 'info',
              title: 'Componentes pendientes',
              text: 'Debe actualizar los componentes para poder inscribir la propuesta de investigación.'
            })     
        }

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

        $('.accion-inscribir').click(function(e){
            e.preventDefault();
            Swal.fire({
            title: '¿Está seguro que quiere enviar la propuesta de investigación?',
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

