<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AnteproyectoEnviadoRevisionNotification;
use App\User;
use Illuminate\Support\Facades\DB;

class AnteproyectoEnviadoRevisionlistener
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
        User::Join('responsibility_user', 'users.id', '=', 'responsibility_user.id_user')
            ->whereIn('responsibility_user.id_responsibility', [5])
            ->distinct()
            ->select('users.*')
            ->each(function(User $user) use($event){
                Notification::send($user, new AnteproyectoEnviadoRevisionNotification($event->anteproyecto));
            });
    }
}
