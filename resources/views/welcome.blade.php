<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Sistema de gestión documental y de procesos</title>

        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <script src="{{ asset('js/jquery.min.js') }}"></script>

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-md navbar-light bg-light sticky-top">
          <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">
              <img src="{{ asset('img/logopordefecto.png') }}" alt="Logo SisProDoc" width="120"  class="brand-image img-circle d-inline-block align-text-center">              
                <span class="d-none d-sm-none d-md-none d-lg-inline font-weight-light">Sistema de Gestión Documental y de Procesos</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
              <ul class="navbar-nav">
            @if (Route::has('login'))
                @auth
                <li class="">
                    <a class="nav-link" href="{{ url('/home') }}">Inicio</a>
                </li>
                @else
                <li class="">
                    <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
                </li>
                    @if (Route::has('register'))
                <li class="">
                    <a class="nav-link" href="{{ route('register') }}">Registrarse</a>
                </li>
                    @endif
                @endauth
            @endif
              </ul>

            </div>
          </div>
        </nav>

        <div class="container contenido">
          <div class="row">
            <div class="col-12 col-md-6" style="vertical-align: middle">
                <div style="vertical-align: middle" >
                <h2  class="display-3">Ágil y amigable</h2>
                <p class="lead">
                  Sistema de gestión documental y de procesos que apoya a los usuarios en tareas:
                </p>
                <ul class="list-unstyled">
                  <li>Administrativas:
                    <ul>
                      <li>Verifique estadísticas y estado de procesos desde cualquier lugar.</li>
                    </ul>
                  </li>
                  <li>De estudiantes:
                    <ul>
                      <li>Realice avances de componentes a entregar.</li>
                      <li>Verifique el resultados de evaluación cuando pueda.</li>
                    </ul>
                  </li>
                  <li>De tutores:
                    <ul>
                      <li>Revise proyectos asignados.</li>
                      <li>Evalúe documentos pendientes por revisar.</li>
                    </ul>
                  </li>
                </ul>
                </div>
            </div>
            <div class="col-12 col-md-6">                
              <img src="{{ asset('img/pc.png') }}" alt="Presentacion" class="img-fluid img-circle d-inline-block align-text-center">    
            </div>
          </div>
        </div>


        <div class="container">
          <footer class="py-3 my-4">
            <p class="text-center text-muted border-bottom pb-3 mb-3">{{\App\ParametrosSistema::where('codigo','nombreu')->pluck('valor')[0]}}</p>
            <p class="text-center text-muted">&copy; 2022 Creado por Jorge Carbal - Mónica Ospino - Universidad de Cartagena</p>
          </footer>
        </div>

        <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/bootstrap.js') }}"></script>
    </body>
</html>
