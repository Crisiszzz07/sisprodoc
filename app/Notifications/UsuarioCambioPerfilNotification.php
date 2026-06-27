<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\User;
use Carbon\Carbon;

class UsuarioCambioPerfilNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(User $usuario_cambio_perfil)
    {
        $this->usuario_cambio_perfil = $usuario_cambio_perfil;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        if(env('MAIL_ACTIVE')==1)
        {
            return ['database','mail'];
        }else{
            return ['database'];
        }
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('Se le ha asignado un nuevo perfil de usuario.')
                    ->from(env('MAIL_USERNAME'),'SisProDoc')
                    ->subject('Notificación de cambio de perfil de usuario');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'titulo' => 'Cambio de perfil de usuario',
            'descripcion' => 'Se le ha asignado un nuevo perfil de usuario: '.$this->usuario_cambio_perfil->roles[0]->descripcion,
            'time' => Carbon::now()->diffForHumans(),
        ];
    }
}
