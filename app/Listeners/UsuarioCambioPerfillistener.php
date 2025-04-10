<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\UsuarioCambioPerfilNotification;
use App\User;
use Illuminate\Support\Facades\DB;

class UsuarioCambioPerfillistener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        Notification::send($event->usuario_cambio_perfil, new UsuarioCambioPerfilNotification($event->usuario_cambio_perfil));
    }
}
