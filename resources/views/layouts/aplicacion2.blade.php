<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') {{ config('app.name', 'SisProDoc') }}</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
    <link href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
  <!-- Theme style -->
    <link href="{{ asset('dist/css/adminlte.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">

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
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
        <li class="nav-item rounded {{ strpos(Route::currentRouteName(), 'home') === 0 ? 'active' : '' }}">
            <a href="{{ route('home') }}" class="nav-link">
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
                            <a class="nav-link dropdown-toggle " href="#" id="navbarDropdownMenuLink"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                            <a class="nav-link dropdown-toggle " href="#" id="drpConsultaEInformes"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                            <a class="nav-link dropdown-toggle " href="#" id="navbarDropdownMenuLink3"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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

                                @if(auth()->user()->can('AsociarEstudiantePropuesta.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'AsociarEstudiantePropuesta') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('AsociarEstudiantePropuesta.index') }}">Asociar estudiante a propuesta</a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif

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

                                @if(auth()->user()->can('EvaluarAnteproyecto.index'))
                                    <li class="rounded {{ strpos(Route::currentRouteName(), 'EvaluarAnteproyecto') === 0 ? 'active' : '' }}">
                                        <a class="dropdown-item" href="{{ route('EvaluarAnteproyecto.index') }}">Evaluar anteproyecto</a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('EvaluarAnteproyecto.index') && (auth()->user()->can('Certificar.index') || auth()->user()->can('HistoricoInvestigacion.index')))
                                    <li><hr class="dropdown-divider"></li>
                                @endif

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
                        <a href="#" class="nav-link ">
                            <i class="bi bi-stack"></i>
                            Integraciones
                        </a>
                    </li>-->
                    

    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">{{ count(auth()->user()->unreadNotifications) }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-header">Notificaciones sin leer</span>
          <div class="dropdown-divider"></div>

        @forelse (auth()->user()->unreadNotifications as $notification)
            <a href="{{ route('Notificacion') }}" class="dropdown-item">
                <p class="ms-4 me-2">{{ $notification->data['titulo'] }}
                    <span class="ml-3 pull-right text-muted text-sm">{{$notification->created_at->diffForHumans() }}</span>
                </p>
            </a>
        @empty
            <a href="{{ route('Notificacion') }}" class="dropdown-item">
                <p class="ms-4 me-2 ml-3 pull-right text-muted text-sm">Sin nuevas notificaciones</p>  
            </a>
        @endforelse
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('inicio') }}" class="brand-link">
      <img src="{{ asset('img/logopordefecto.png') }}" alt="Logo SisProDoc" class="brand-image img-circle elevation-3" style="width: 40px; opacity: .8;" >
      <span class="brand-text font-weight-light">SisProDoc</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <a href="#" class="d-block"><i class="bi bi-person-badge"></i></a>
        </div>
        <div class="info">
          <a href="#" class="d-block">{{trim(auth()->user()->name)}}</a>
        </div>
      </div>


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

          <li class="nav-item">
            <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="bi bi-power"></i>
              <p>
                Cerrar sesión
              </p>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">            
    <div class="container mt-4">        
        @yield('content')
    </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <p class="text-center text-muted border-bottom pb-3 mb-3">{{\App\ParametrosSistema::where('codigo','nombreu')->pluck('valor')[0]}}</p>
    <p class="text-center text-muted">&copy; 2022 Creado por Jorge Carbal - Mónica Ospino - Universidad de Cartagena</p>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/custom.js') }}"></script>
<!-- AdminLTE App -->
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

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
