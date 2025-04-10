<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\PropuestaEvent;
use App\Listeners\Propuestalistener;
use App\Events\UsuarioCambioPerfilEvent;
use App\Listeners\UsuarioCambioPerfillistener;
use App\Events\UsuarioRegistradoEvent;
use App\Listeners\UsuarioRegistradolistener;
use App\Events\PropuestaEvaluadaEvent;
use App\Listeners\PropuestaEvaluadalistener;
use App\Events\AnteproyectoEvaluadoEvent;
use App\Listeners\AnteproyectoEvaluadolistener;
use App\Events\ProyectoEvaluadoEvent;
use App\Listeners\ProyectoEvaluadolistener;
use App\Events\PropuestaAsignadaATutorEvent;
use App\Listeners\PropuestaAsignadaATutorlistener;
use App\Events\PropuestaCorregidaEvent;
use App\Listeners\PropuestaCorregidalistener;
use App\Events\AnteproyectoEnviadoRevisionEvent;
use App\Listeners\AnteproyectoEnviadoRevisionlistener;
use App\Events\AnteproyectoCorregidoEvent;
use App\Listeners\AnteproyectoCorregidolistener;
use App\Events\ProyectoCreadoEvent;
use App\Listeners\ProyectoCreadolistener;
use App\Events\ProyectoAsignadoTutorEvent;
use App\Listeners\ProyectoAsignadoTutorlistener;
use App\Events\ProyectoCorregidoEvent;
use App\Listeners\ProyectoCorregidolistener;
use App\Events\ProyectoAprobadoEvent;
use App\Listeners\ProyectoAprobadolistener;
use App\Events\ProyectoAsignadoJuradoEvent;
use App\Listeners\ProyectoAsignadoJuradolistener;
use App\Events\ProyectoCertificadoEvent;
use App\Listeners\ProyectoCertificadolistener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        PropuestaEvent::class => [
            Propuestalistener::class,
        ],
        PropuestaEvaluadaEvent::class => [
            PropuestaEvaluadalistener::class,
        ],
        AnteproyectoEvaluadoEvent::class => [
            AnteproyectoEvaluadolistener::class,
        ],
        ProyectoEvaluadoEvent::class => [
            ProyectoEvaluadolistener::class,
        ],
        UsuarioCambioPerfilEvent::class => [
            UsuarioCambioPerfillistener::class,
        ],
        UsuarioRegistradoEvent::class => [
            UsuarioRegistradolistener::class,
        ],
        PropuestaAsignadaATutorEvent::class => [
            PropuestaAsignadaATutorlistener::class,
        ],
        PropuestaCorregidaEvent::class => [
            PropuestaCorregidalistener::class,
        ],
        AntproyectoEnviadoRevisionEvent::class => [
            AnteproyectoEnviadoRevisionlistener::class,
        ],
        AnteproyectoCorregidoEvent::class => [
            AnteproyectoCorregidolistener::class,
        ],
        ProyectoCreadoEvent::class => [
            ProyectoCreadolistener::class,
        ],
        ProyectoAsignadoTutorEvent::class => [
            ProyectoAsignadoTutorlistener::class,
        ],
        ProyectoCorregidoEvent::class => [
            ProyectoCorregidolistener::class,
        ],
        ProyectoAprobadoEvent::class => [
            ProyectoAprobadolistener::class,
        ],
        ProyectoAsignadoJuradoEvent::class => [
            ProyectoAsignadoJuradolistener::class,
        ],
        ProyectoCertificadoEvent::class => [
            ProyectoCertificadolistener::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
