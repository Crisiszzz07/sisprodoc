<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ProyectoAsignadoJuradoNotification;
use App\User;
use Illuminate\Support\Facades\DB;

class ProyectoAsignadoJuradolistener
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
        User::Join('investigacion_jurado', 'users.id', '=', 'investigacion_jurado.id_user')
            ->where('investigacion_jurado.id_investigacion','=',$event->proyecto->id)
            ->distinct()
            ->select('users.*')
            ->each(function(User $user) use($event){
                Notification::send($user, new ProyectoAsignadoJuradoNotification($event->proyecto));
            });
    }
}
