<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PropuestaEvaluadaNotification;

class PropuestaEvaluadalistener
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
        foreach($event->propuesta_investigacion->usuarios()->get() as $user){
            Notification::send($user, new PropuestaEvaluadaNotification($event->propuesta_investigacion));
        }
    }
}
