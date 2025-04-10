<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="author" content="Jorge Carbal">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="{{ asset('css/style.css') }}" />

    <!--Let browser know website is optimized for mobile-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <title>@yield('title') {{ config('app.name', 'SisProDoc') }}</title>

    <style>
        .titulo {
            text-transform: lowercase;
        }

        .titulo:first-letter {
            text-transform: uppercase !important;
        }

        .bi {
            margin: .1rem;
            font-size: 1.2rem;
            padding:0.1rem 0.2rem;
        }
    </style>

    @yield('header')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color:{{\App\ParametrosSistema::where('codigo','colorapp')->pluck('valor')[0]}};">
        <div class="container-fluid">
            <a class="navbar-brand mb-0 fs-3 text-light" href="{{ route('inicio') }}">SisProDoc</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    @if(auth()->user()->investigaciones_pendientes_usuario()->count()>0)
                    <li class="nav-item rounded {{ strpos(Route::currentRouteName(), 'InvestigacionAsociada') === 0 ? 'active' : '' }}">
                        <a href="{{ route('InvestigacionAsociada.index') }}" class="nav-link text-light">
                            <i class="bi bi-bookmark-check-fill text-warning"></i>
                            Propuesta asociada
                        </a>
                    </li>
                    @endif

                    <li class="nav-item rounded {{ strpos(Route::currentRouteName(), 'home') === 0 ? 'active' : '' }}">
                        <a href="{{ route('home') }}" class="nav-link text-light">
                            <i class="bi bi-house-fill"></i>
                            Inicio
                        </a>
                    </li>

                    @if((auth()->user()->can('Usuario.index') || auth()->user()->can('Perfil.index') || auth()->user()->can('ParametrosSistema.index') || auth()->user()->can('OrganismosControl.index') || auth()->user()->can('LineaInvestigacion.index') || auth()->user()->can('SublineaInvestigacion.index') || auth()->user()->can('CampoInvestigacion.index') || auth()->user()->can('TemaPropuesto.index') || auth()->user()->can('Formato.index')))
                        <li class="nav-item dropdown rounded {{ (strpos(Route::currentRouteName(), 'Usuario') === 0
                            || strpos(Route::currentRouteName(), 'Perfil') === 0
                            || strpos(Route::currentRouteName(), 'ParametrosSistema') === 0
                            || strpos(Route::currentRouteName(), 'Componente') === 0
                            || strpos(Route::currentRouteName(), 'OrganismosControl') === 0
                            || strpos(Route::currentRouteName(), 'LineaInvestigacion') === 0
                            ||  strpos(Route::currentRouteName(), 'SublineaInvestigacion') === 0
                            ||  strpos(Route::currentRouteName(), 'CampoInvestigacion') === 0
                            ||  strpos(Route::currentRouteName(), 'TemaPropuesto') === 0
                            ||  strpos(Route::currentRouteName(), 'Formato') === 0
                            ) ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdownMenuLink"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-gear-fill"></i>
                                Configuración
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">                                
                                @if(auth()->user()->can('Usuario.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'Usuario') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('Usuario.index') }}">Usuarios</a>
                                    </li>
                                @endif
                                @if(auth()->user()->can('Perfil.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'Perfil') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('Perfil.index') }}">Perfiles</a>
                                    </li>
                                @endcan
                                @if(auth()->user()->can('ParametrosSistema.index'))
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'ParametrosSistema') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('ParametrosSistema.index') }}">Parámetros del sistema</a>
                                    </li>
                                @endcan
                                @if(auth()->user()->can('ServidorCorreoElectronico.edit'))
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'ServidorCorreoElectronico') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('ServidorCorreoElectronico.edit') }}">Servidor de correo electrónico</a>
                                    </li>
                                @endcan
                                @if(auth()->user()->can('CalendarioAcademico.index') )
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'CalendarioAcademico') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('CalendarioAcademico.index') }}">Calendario académico</a>
                                    </li>
                                @endcan
                                @if(auth()->user()->can('Componente.index') )
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'Componente') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('Componente.index') }}">Componentes</a>
                                    </li>
                                @endif
                                @if(auth()->user()->can('OrganismosControl.index'))
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'OrganismosControl') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="#">Organismos de control</a>
                                    </li>
                                @endif
                                @if((auth()->user()->can('LineaInvestigacion.index') || auth()->user()->can('SublineaInvestigacion.index') || auth()->user()->can('CampoInvestigacion.index') || auth()->user()->can('TemaPropuesto.index')))
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded dropdown-submenu {{ (strpos(Route::currentRouteName(), 'LineaInvestigacion') === 0
                                        ||  strpos(Route::currentRouteName(), 'SublineaInvestigacion') === 0
                                        ||  strpos(Route::currentRouteName(), 'CampoInvestigacion') === 0
                                        ||  strpos(Route::currentRouteName(), 'TemaPropuesto') === 0
                                        ) ? 'active' : '' }}">
                                        <a class="dropdown-item dropdown-toggle" href="#">Lineas de investigación</a>
                                        <ul class="dropdown-menu">
                                            @if(auth()->user()->can('LineaInvestigacion.index'))
                                                <li class="rounded {{ strpos(Route::currentRouteName(), 'LineaInvestigacion') === 0 ? 'active' : '' }}">
                                                    <a class="dropdown-item" href="{{ route('LineaInvestigacion.index') }}">Lineas de investigación</a>
                                                </li>
                                            @endif
                                            @if(auth()->user()->can('SublineaInvestigacion.index'))
                                                <li class="rounded {{ strpos(Route::currentRouteName(), 'SublineaInvestigacion') === 0 ? 'active' : '' }}">
                                                    <a class="dropdown-item" href="{{ route('SublineaInvestigacion.index') }}">Sublineas de investigación</a>
                                                </li>
                                            @endif
                                            @if(auth()->user()->can('CampoInvestigacion.index'))
                                                <li class="rounded {{ strpos(Route::currentRouteName(), 'CampoInvestigacion') === 0 ? 'active' : '' }}">
                                                    <a class="dropdown-item" href="{{ route('CampoInvestigacion.index') }}">Campos de investigación</a>
                                                </li>
                                            @endif
                                            @if(auth()->user()->can('TemaPropuesto.index'))
                                                <li class="rounded {{ strpos(Route::currentRouteName(), 'TemaPropuesto') === 0 ? 'active' : '' }}">
                                                    <a class="dropdown-item" href="{{ route('TemaPropuesto.index') }}">Temas propuestos</a>
                                                </li>
                                            @endif
                                        </ul>
                                    </li>
                                @endif   
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'Area') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('Area.index') }}">Area</a>
                                    </li>                         
                                @if(auth()->user()->can('Formato.index'))
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'Formato') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('Formato.index') }}">Formatos</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if((auth()->user()->can('InformeProyectoGrado.index') || auth()->user()->can('InformeEstadisticasGenerales.index') || auth()->user()->can('InformeSeguimientoProcesos.index') || auth()->user()->can('InformeLogCambios.index')))
                        <li class="rounded nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-light" href="#" id="drpConsultaEInformes"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                                Consultas e Informes
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="drpConsultaEInformes">
                                <!-- @if(auth()->user()->can('InformeProyectoGrado.index'))
                                <li class="rounded {{ strpos(Route::currentRouteName(), 'InformeProyectoGrado') === 0 ? 'active' : '' }}">
                                    <a class="dropdown-item" href="{{ route('InformeProyectoGrado.index') }}">Proyectos de grado</a>
                                </li>
                                <li><hr class="dropdown-divider"></li> 
                                @endif-->
                                @if(auth()->user()->can('InformeEstadisticasGenerales.index'))
                                <li class="rounded {{ strpos(Route::currentRouteName(), 'InformeEstadisticasGenerales') === 0 ? 'active' : '' }}">
                                    <a class="dropdown-item" href="{{ route('InformeEstadisticasGenerales.index') }}">Estadísticas generales</a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @endif
                                @if(auth()->user()->can('InformeSeguimientoProcesos.index'))
                                <li class="rounded {{ strpos(Route::currentRouteName(), 'InformeSeguimientoProcesos') === 0 ? 'active' : '' }}">
                                    <a class="dropdown-item" href="{{ route('InformeSeguimientoProcesos.index') }}">Seguimiento de procesos</a>
                                </li>
                                <!-- <li><hr class="dropdown-divider"></li>-->
                                @endif
                                <!-- @if(auth()->user()->can('InformeLogCambios.index'))
                                <li class="rounded {{ strpos(Route::currentRouteName(), 'InformeLogCambios') === 0 ? 'active' : '' }}">
                                    <a class="dropdown-item" href="#">Log de cambios</a>
                                </li>
                                @endif-->
                            </ul>
                        </li>
                    @endif

                    @if((auth()->user()->can('PropuestaInvestigacion.index') || auth()->user()->can('Anteproyecto.index') || auth()->user()->can('ProyectoGrado.index') || auth()->user()->can('AsignacionTutor.index') || auth()->user()->can('EvaluarInvestigacion.index') || auth()->user()->can('EvaluarAnteproyecto.index') || auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index') || auth()->user()->can('AsociarEstudiantePropuesta.index') || auth()->user()->can('EvaluarProyectoGrado.index')))
                        <li class="rounded nav-item dropdown {{ (strpos(Route::currentRouteName(), 'PropuestaInvestigacion') === 0
                            || strpos(Route::currentRouteName(), 'Anteproyecto') === 0
                            || strpos(Route::currentRouteName(), 'ProyectoGrado') === 0
                            || strpos(Route::currentRouteName(), 'AsignacionTutor') === 0
                            || strpos(Route::currentRouteName(), 'EvaluarInvestigacion') === 0
                            || strpos(Route::currentRouteName(), 'EvaluarAnteproyecto') === 0
                            || strpos(Route::currentRouteName(), 'Certificar') === 0
                            ||  strpos(Route::currentRouteName(), 'HistoricoInvestigacion') === 0
                            ||  strpos(Route::currentRouteName(), 'AsociarEstudiantePropuesta') === 0
                            ||  strpos(Route::currentRouteName(), 'EvaluarProyectoGrado') === 0
                            ) ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdownMenuLink3"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-sliders"></i>
                                Procesos
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink3">
                                @if(auth()->user()->can('PropuestaInvestigacion.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'PropuestaInvestigacion') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('PropuestaInvestigacion.index') }}">Propuesta de investigación</a>
                                    </li>
                                @endif
                                @if(auth()->user()->can('Anteproyecto.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'Anteproyecto') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('Anteproyecto.index') }}">Anteproyecto</a>
                                    </li>
                                @endif
                                @if(auth()->user()->can('ProyectoGrado.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'ProyectoGrado') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('ProyectoGrado.index') }}">Proyecto de grado</a>
                                    </li>
                                @endif

                                @if((auth()->user()->can('PropuestaInvestigacion.index') || auth()->user()->can('Anteproyecto.index') || auth()->user()->can('ProyectoGrado.index')) && (auth()->user()->can('AsociarEstudiantePropuesta.index') || auth()->user()->can('AsignacionTutor.index') || auth()->user()->can('EvaluarInvestigacion.index') || auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index')))
                                <li><hr class="dropdown-divider"></li>
                                @endif
                                <!--
                                @if(auth()->user()->can('AsociarEstudiantePropuesta.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'AsociarEstudiantePropuesta') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('AsociarEstudiantePropuesta.index') }}">Asociar estudiante a propuesta</a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                -->
                                @if(auth()->user()->can('AsignacionTutor.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'AsignacionTutor') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('AsignacionTutor.index') }}">Asignación de tutores</a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('AsignacionTutor.index') && (auth()->user()->can('AsignacionJurado.index') || auth()->user()->can('EvaluarInvestigacion.index') || auth()->user()->can('EvaluarAnteproyecto.index') || auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index')))
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                @if(auth()->user()->can('AsignacionJurado.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'AsignacionJurado') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('AsignacionJurado.index') }}">Asignación de jurado</a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('AsignacionJurado.index') && (auth()->user()->can('EvaluarInvestigacion.index') || auth()->user()->can('EvaluarAnteproyecto.index') || auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index')))
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                @if(auth()->user()->can('EvaluarInvestigacion.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'EvaluarInvestigacion') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('EvaluarInvestigacion.index') }}">Evaluar</a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('EvaluarInvestigacion.index') && (auth()->user()->can('EvaluarAnteproyecto.index') || auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index')))
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                <!--
                                @if(auth()->user()->can('EvaluarAnteproyecto.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'EvaluarAnteproyecto') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('EvaluarAnteproyecto.index') }}">Evaluar anteproyecto</a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('EvaluarAnteproyecto.index') && (auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index')))
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                -->

                                @if(auth()->user()->can('EvaluarProyectoGrado.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'EvaluarProyectoGrado') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('EvaluarProyectoGrado.index') }}">Evaluar proyecto de grado</a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('EvaluarProyectoGrado.index') && (auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index')))
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                @if(auth()->user()->can('Certificar.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'Certificar') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('CertificarProyectoGrado.index') }}">Certificar</a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                @if(auth()->user()->can('HistoricoInvestigacion.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'HistoricoInvestigacion') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('HistoricoInvestigacion.index') }}">Historico investigación</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    <!--<li class="rounded nav-item {{ strpos(Route::currentRouteName(), 'Integraciones') === 0 ? 'active' : '' }}">
                        <a href="#" class="nav-link text-light">
                            <i class="bi bi-stack"></i>
                            Integraciones
                        </a>
                    </li>-->
                    
                    <li class="rounded nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-light" href="#" id="drpNotificaiones"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-bell-fill"></i>     
                                @if (count(auth()->user()->unreadNotifications))
                                    <span class="badge bg-warning text-dark">{{ count(auth()->user()->unreadNotifications) }}</span>
                                @endif                       
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="drpNotificaiones">
                            <li class="rounded">
                                <span class="dropdown-header">Notificaciones sin leer</span>

                                @forelse (auth()->user()->unreadNotifications as $notification)
                                    <a href="{{ route('Notificacion') }}" class="text-decoration-none">
                                        <p class="ms-4 me-2">{{ $notification->data['titulo'] }}
                                            <span class="ml-3 pull-right text-muted text-sm">{{$notification->created_at->diffForHumans() }}</span>
                                        </p>
                                    </a>
                                @empty
                                    <a href="{{ route('Notificacion') }}" class="text-decoration-none">
                                        <p class="ms-4 me-2 ml-3 pull-right text-muted text-sm">Sin nuevas notificaciones</p>  
                                    </a>
                                @endforelse
                            </li>
                        </ul>
                    </li>

                    <li class="rounded nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-light" href="#" id="drpOpcionesUsuario"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bi bi-person-badge"></i>
                            {{ explode(' ',trim(auth()->user()->name))[0] }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="drpOpcionesUsuario">
                            <li class="rounded text-center">
                                <p class="">Saludos {{ auth()->user()->name}}</p>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="rounded">
                                <a href="{{ route('logout') }}" class="dropdown-item"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-power"></i>
                                    Cerrar sesión
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>


                </ul>
            </div>
        </div>
    </nav>

    <div class="container contenido mt-4">        
        @yield('content')
    </div>

    <div class="container">
      <footer class="py-3 my-4">
        <p class="text-center text-muted border-bottom pb-3 mb-3">{{\App\ParametrosSistema::where('codigo','nombreu')->pluck('valor')[0]}}</p>
        <p class="text-center text-muted">&copy; 2022 Creado por Jorge Carbal - Mónica Ospino - Universidad de Cartagena</p>
      </footer>
    </div>

    <!--JavaScript at end of body for optimized loading-->
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/bootstrap.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/custom.js') }}"></script>
    
    <script type="text/javascript">
        @if(session('UpdateMessage'))
            Swal.fire(
              '¡Actualizado!',
              "{{session('UpdateMessage')}}" ,
              'success'
            )            
        @endif

        @if(session('InfoMessage'))
            Swal.fire(
              '¡Información!',
              "{{session('InfoMessage')}}" ,
              'info'
            )            
        @endif

        @if(session('SuccessMessage'))
            Swal.fire(
              '¡Exitoso!',
              "{{session('SuccessMessage')}}" ,
              'success'
            )            
        @endif
    </script>
    @yield('script')

</body>

</html>
