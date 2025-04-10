<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PropuestaAsignadaATutorNotification;
use App\User;
use Illuminate\Support\Facades\DB;

class PropuestaAsignadaATutorlistener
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
        User::Join('investigacion_tutor', 'users.id', '=', 'investigacion_tutor.id_user')
            ->where('investigacion_tutor.id_investigacion','=',$event->propuesta_investigacion->id)
            ->distinct()
            ->select('users.*')
            ->each(function(User $user) use($event){
                Notification::send($user, new PropuestaAsignadaATutorNotification($event->propuesta_investigacion));
            });
    }
}
