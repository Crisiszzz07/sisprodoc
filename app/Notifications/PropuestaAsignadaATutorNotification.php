<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Investigacion;
use Carbon\Carbon;

class PropuestaAsignadaATutorNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Investigacion $propuesta_investigacion)
    {
        $this->propuesta_investigacion = $propuesta_investigacion;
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
                    ->line('Ha sido asignado como tutor de una propuesta de investigación.')
                    //->action('Notification Action', url('/'))
                    //->line('Thank you for using our application!')
                    ->from(env('MAIL_USERNAME'),'SisProDoc')
                    ->subject('Notificación de asignación como tutor de propuesta de investigación.');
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
            'id_propuesta_investigacion' => $this->propuesta_investigacion->id,
            'titulo' => 'Asignación como tutor de Propuesta de investigación.',
            'descripcion' => 'Ha sido asignado como tutor de la propuesta de investigación: '.$this->propuesta_investigacion->titulo,
            'time' => Carbon::now()->diffForHumans(),
        ];
    }
}
