<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NuevaNotificacion extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Canales por los que se enviará la notificación
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Datos que se guardarán en la tabla notifications
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'titulo'  => 'Notificación de prueba',
            'mensaje' => 'El sistema de notificaciones de Laravel funciona correctamente.',
            'fecha'   => now(),
        ];
    }
}

