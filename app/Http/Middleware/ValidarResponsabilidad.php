<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;

class ValidarResponsabilidad
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $ability)
    {        
        if (app('auth')->user()->contieneResponsabilidad($ability)) {
            return $next($request);
        }

        return redirect(RouteServiceProvider::HOME)->with('InfoMessage','No tiene la responsabilidad asignada sobre la opción.');

    }
}
