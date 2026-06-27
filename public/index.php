<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our application. We just need to utilize it! We'll simply require it
| into the script here so that we don't have to worry about manual
| loading any of our classes later on. It feels great to relax.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Turn On The Lights
|--------------------------------------------------------------------------
|
| We need to illuminate PHP development, so let us turn on the lights.
| This bootstraps the framework and gets it ready for use, then it
| will load up this application so that we can run it and send
| the responses back to the browser and delight our users.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

// Descomentar las siguientes 3 lineas cuando se está en un servidor y no se reconoce la ruta publica
//$app->bind('path.public', function() {
//    return __DIR__;
//});

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request
| through the kernel, and send the associated response back to
| the client's browser allowing them to enjoy the creative
| and wonderful application we have prepared for them.
|
*/

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);
// INTERCEPCION GLOBAL: Modifica todo el HTML antes de enviarlo
if (method_exists($response, 'getContent') && method_exists($response, 'setContent')) {
    $content = $response->getContent();

    // Expresión regular inteligente: busca el dominio de la u, pero 
    // SOLO si NO está seguido ya por 'sisprodoc/' (evita duplicar rutas)
    $content = preg_replace('#(https://gisistinfo\.unicartagena\.edu\.co/)(?!sisprodoc/)#', '$1sisprodoc/', $content);

    $response->setContent($content);
}
$response->send();

$kernel->terminate($request, $response);
