<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostulacionEstadoActualizado extends Notification
{
    use Queueable;

    public function __construct(
        private string $estado,
        private string $titulo
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $mensaje = match ($this->estado) {
            'aceptado' =>
                'Tu postulación a "' . $this->titulo .
                '" fue aceptada.',

            'rechazado' =>
                'Tu postulación a "' . $this->titulo .
                '" no fue aceptada.',

            default =>
                'Se actualizó tu postulación a "' .
                $this->titulo . '".',
        };

        return [
            'estado' => $this->estado,
            'titulo' => $this->titulo,
            'oportunidad' => $this->titulo,
            'mensaje' => $mensaje,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
