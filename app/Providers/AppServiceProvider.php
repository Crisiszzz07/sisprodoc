<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {        
      // $this->app->bind('path.public',function(){
      //   return'/home/host/public_html';
      // });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Usamos el namespace completo con la barra inicial para evitar errores de importación
    \Illuminate\Support\Facades\URL::forceRootUrl(config('app.url'));

    if (str_contains(config('app.url'), 'https://')) {
        \Illuminate\Support\Facades\URL::forceScheme('https');
    }	
    }
}
