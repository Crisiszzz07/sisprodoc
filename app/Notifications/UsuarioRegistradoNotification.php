<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\User;
use Carbon\Carbon;

class UsuarioRegistradoNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(User $usuario_registrado)
    {
        $this->usuario_registrado = $usuario_registrado;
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
                    ->line('Se ha registrado un usuario en el sistema.')
                    ->from(env('MAIL_USERNAME'),'SisProDoc')
                    ->subject('Notificación de usuario registrado en el sistema');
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
            'titulo' => 'Usuario registrado: '.$this->usuario_registrado->name,
            'descripcion' => 'Se ha registrado un usuario con correo: '.$this->usuario_registrado->email,
            'time' => Carbon::now()->diffForHumans(),
        ];
    }
}
