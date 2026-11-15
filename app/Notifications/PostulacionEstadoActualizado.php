<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostulacionEstadoActualizado extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $estado,
        private readonly string $oportunidad
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $aceptado = $this->estado === 'aceptado';

        return (new MailMessage)
            ->subject('Actualización de tu postulación')
            ->greeting('Hola, '.$notifiable->name)
            ->line($aceptado
                ? "Tu postulación a \"{$this->oportunidad}\" fue aceptada."
                : "Tu postulación a \"{$this->oportunidad}\" no fue aceptada.")
            ->line($aceptado
                ? 'La organización espera contar contigo en esta actividad.'
                : 'Gracias por tu interés. Puedes revisar otras oportunidades en VoluntHub.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'estado' => $this->estado,
            'oportunidad' => $this->oportunidad,
            'mensaje' => $this->estado === 'aceptado'
                ? "Tu postulación a \"{$this->oportunidad}\" fue aceptada."
                : "Tu postulación a \"{$this->oportunidad}\" no fue aceptada.",
        ];
    }
}
