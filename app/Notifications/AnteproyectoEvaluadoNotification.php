<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Investigacion;
use Carbon\Carbon;

class AnteproyectoEvaluadoNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Investigacion $anteproyecto)
    {
        $this->anteproyecto = $anteproyecto;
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
                    ->line('El anteproyecto ha sido evaluado.')
                    //->action('Notification Action', url('/'))
                    //->line('Thank you for using our application!')
                    ->from(env('MAIL_USERNAME'),'SisProDoc')
                    ->subject('Notificación de anteproyecto evaluado');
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
            'id_propuesta_investigacion' => $this->anteproyecto->id,
            'titulo' => 'Anteproyecto evaluado',
            'descripcion' => 'El anteproyecto '.$this->anteproyecto->titulo.' ha sido evaluado.',
            'time' => Carbon::now()->diffForHumans(),
        ];
    }
}
