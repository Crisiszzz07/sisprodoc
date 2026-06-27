<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SisProDoc') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand" href="{{ route('inicio') }}">
                  <img src="{{ asset('img/logopordefecto.png') }}" alt="Logo SisProDoc" width="120"  class="brand-image img-circle d-inline-block align-text-center">              
                    <span class="d-none d-sm-none d-md-none d-lg-inline font-weight-light">Sistema de Gestión Documental y de Procesos</span>
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav">
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item" style="background-color: transparent;">
                                <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item" style="background-color: transparent;">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }} <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="contenido py-4">
            @yield('content')
        </main>
    </div>
    
    <div class="container">
      <footer class="py-3 my-4">
        <p class="text-center text-muted border-bottom pb-3 mb-3">{{\App\ParametrosSistema::where('codigo','nombreu')->pluck('valor')[0]}}</p>
        <p class="text-center text-muted">&copy; 2022 Creado por Jorge Carbal - Mónica Ospino - Universidad de Cartagena</p>
      </footer>
    </div>

    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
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
</body>
</html>
