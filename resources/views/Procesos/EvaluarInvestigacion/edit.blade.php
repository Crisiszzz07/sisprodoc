@extends('layouts.aplicacion'.\App\ParametrosSistema::where('codigo','planti')->pluck('valor')[0])

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6 col-md-6 col-lg-6">
                    <h4 class="titulo">{{ $opcion }}</h4>
                </div>
                <div class="col-12 col-md-6 col-lg-6 text-end">
                    <a href="{{ route('EvaluarInvestigacion.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left left"></i>Regresar al listado de investigaciones pendientes de evaluación</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('EvaluarInvestigacion.update', $propuesta_investigacion) }}" enctype="multipart/form-data" class="formulario-evaluar">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="row">
                    <div class="form-group col-10 col-md-10 col-lg-11 mb-3">
                        <label for="titulo">Título:</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo" id="titulo" placeholder="Descripción del {{ $opcion }}" value="{{ old('titulo', $propuesta_investigacion->titulo) }}"  disabled readonly>
                    </div>

                    <div class="col-2 col-md-2 col-lg-1 mt-3">
                        <a target="_blank" href="{{ route('EvaluarInvestigacion.showpropuesta', $propuesta_investigacion) }}" class="btn btn-outline-light text-info">
                            <i class="bi bi-file-earmark-arrow-down-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="row">
                <div class="col-md-4">
                    <label ></label>
                    <div class="input-group mb-3">
                        <label class="input-group-text" for="evaluacion">Evaluación</label>
                        <select class="form-select @error('evaluacion') is-invalid @enderror" id="evaluacion" name="evaluacion">
                            <option value="" selected>Ninguno</option>
                            <option value="5">Aprobado</option>
                            <option value="6">Rechazado</option>
                            <option value="7">Por corregir</option>
                        </select>
                        @error('evaluacion')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                @if($propuesta_investigacion->tipo_investigacion_id===2 || $propuesta_investigacion->tipo_investigacion_id===3)
                <div class="col-md-4">
                    <label for="archivorevision">Revisión</label>
                    <div class="input-group mb-3">
                        <input type="file" class="form-control form-control-sm" name="archivorevision">
                    </div>
                </div>
                @endif

                </div>

                <button type="submit" name="evaluar" class="btn btn-primary mt-3 realizaraccion">Evaluar</button>  
                  
                @foreach($componentes_investigacion as $componente)
                    <HR>
                        <div class="row">
                            <div class="col-md-8">
                                <h5>{{ $componente->descripcion_componente() }}</h5>
                                @if($componente->textoComponente()->last()) {!!$componente->textoComponente()->last()->texto!!}
                                @endif
                            </div>

                            <div class="form-floating col-md-4">
                                <input type="hidden" name="idComponenteObservacion[]" value="{{ $componente->id }}">
                                <textarea class="form-control" placeholder="Observación de componente" name="observacion[]" id="observacion" style="height: 100px">@if($componente->observaciones_componente()->last()) {{$componente->observaciones_componente()->last()->texto}}
                                @endif</textarea>
                                <label for="observacion">Observación</label>
                            </div>
                        </div>
                @endforeach


                <div class="modal fade" id="autorizacionModal" tabindex="-1" aria-labelledby="autorizacionModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="autorizacionModalLabel">Autorización</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                      </div>
                      <div class="modal-body" id="autorizacionModalBody">
                        <div class="col-md-12">
                            <label for="archivocertificado">Certificado</label>
                            <div class="input-group mb-3">
                                <input type="file" class="form-control @error('archivocertificado') is-invalid @enderror form-control-sm" name="archivocertificado" accept=".crt,.pem">
                                @error('archivocertificado')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="archivollaveprivada">Llave privada</label>
                            <div class="input-group mb-3">
                                <input type="file" class="form-control @error('archivollaveprivada') is-invalid @enderror form-control-sm" name="archivollaveprivada" accept=".crt,.pem">
                                @error('archivollaveprivada')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group col-12 col-md-12">
                            <label for="clave">Clave:</label>
                            <input type="password" class="form-control @error('clave') is-invalid @enderror" name="clave" id="clave" placeholder="Clave de certificado digital" value="" >
                            @error('clave')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="aprobarsinautorizar" class="btn btn-success realizaraccion">Aprobar sin autorización</button>
                        <button type="submit" name="autorizar" class="btn btn-primary realizaraccion">Autorizar</button>  
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                      </div>
                      <input name="chkaprobarsinautorizar" type="checkbox" id="chkaprobarsinautorizar" style="display: none;">           
                    </div>
                  </div>
                </div>

            </form>
        </div>
    </div>
@endsection


@section('script')
    <script type="text/javascript">
        var buttonpressed;
        $('.realizaraccion').click(function() {
              buttonpressed = $(this).attr('name')
        });

        $('.formulario-evaluar').submit(function(e){
            e.preventDefault();
            document.getElementById("chkaprobarsinautorizar").checked = false;

            if(document.getElementById("evaluacion").value=='5' && buttonpressed==='evaluar'){
                $('#autorizacionModal').modal('show');
            }else{
                if(buttonpressed==='autorizar' || document.getElementById("evaluacion").value!='5'){
                    this.submit();
                }
                if(buttonpressed==='aprobarsinautorizar' ){
                    Swal.fire({
                    title: '¿Está seguro que quiere aprobar la investigación sin autorizar?',
                    text: "",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, aprobar sin autorización',
                    cancelButtonText: 'No, cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById("chkaprobarsinautorizar").checked = true;
                            this.submit();
                        }
                    })
                }
            }
        });
    </script>
@endsection
