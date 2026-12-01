
<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostulacionEstadoActualizado extends Notification
{
    use Queueable;

    /*
    |--------------------------------------------------------------------------
    | DATOS DE LA NOTIFICACIÓN
    |--------------------------------------------------------------------------
    */

    public function __construct(
        private string $estado,
        private string $titulo
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | CANAL DE NOTIFICACIÓN
    |--------------------------------------------------------------------------
    |
    | Se almacenan las notificaciones en la base de datos.
    | No se requiere configurar correos electrónicos.
    |
    */

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /*
    |--------------------------------------------------------------------------
    | CONTENIDO DE LA NOTIFICACIÓN
    |--------------------------------------------------------------------------
    */

    public function toDatabase(object $notifiable): array
    {
        /*
         * Mantener los estados utilizados por el sistema.
         */
        $estado = strtolower(trim($this->estado));

        /*
         * Evitar títulos excesivamente largos.
         */
        $titulo = trim($this->titulo);

        /*
         * Preparar el mensaje según la decisión.
         */
        $contenido = match ($estado) {

            'aceptado' => [
                'tipo' => 'postulacion_aceptada',
                'asunto' => '¡Tu postulación fue aceptada!',
                'mensaje' => '¡Buenas noticias! Tu postulación a "'
                    . $titulo
                    . '" ha sido aceptada por la organización. '
                    . 'Revisa los detalles de la actividad para conocer '
                    . 'la fecha y el lugar de participación.',
                'icono' => 'check-circle',
                'color' => 'success',
            ],

            'rechazado' => [
                'tipo' => 'postulacion_rechazada',
                'asunto' => 'Actualización de tu postulación',
                'mensaje' => 'Tu postulación a "'
                    . $titulo
                    . '" no fue aceptada en esta ocasión. '
                    . 'Puedes seguir explorando otras oportunidades '
                    . 'de voluntariado disponibles en VoluntHub.',
                'icono' => 'info-circle',
                'color' => 'warning',
            ],

            default => [
                'tipo' => 'postulacion_actualizada',
                'asunto' => 'Tu postulación fue actualizada',
                'mensaje' => 'Se ha actualizado el estado de tu '
                    . 'postulación a "'
                    . $titulo
                    . '". Ingresa a tu panel para revisar '
                    . 'la información.',
                'icono' => 'bell',
                'color' => 'primary',
            ],
        };

        /*
         * Conservar los campos anteriores para evitar
         * incompatibilidades con otras vistas.
         *
         * Se añaden campos opcionales para futuras
         * mejoras visuales.
         */
        return [
            'estado' => $estado,
            'titulo' => $titulo,
            'oportunidad' => $titulo,

            'mensaje' => $contenido['mensaje'],

            'tipo' => $contenido['tipo'],
            'asunto' => $contenido['asunto'],
            'icono' => $contenido['icono'],
            'color' => $contenido['color'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | REPRESENTACIÓN COMO ARRAY
    |--------------------------------------------------------------------------
    */

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
