<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificacionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AUTORIZACIÓN DEL VOLUNTARIO
    |--------------------------------------------------------------------------
    |
    | Solamente los usuarios con rol voluntario
    | pueden gestionar estas notificaciones.
    |
    */

    private function autorizar(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'voluntario',
            403,
            'No tienes permisos para gestionar estas notificaciones.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LISTADO DE NOTIFICACIONES
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $this->autorizar();

        $usuario = auth()->user();

        /*
         * Consultamos únicamente las notificaciones
         * pertenecientes al usuario autenticado.
         *
         * El orden secundario por ID evita resultados
         * inestables cuando dos notificaciones tienen
         * la misma fecha de creación.
         */
        $notificaciones = $usuario->notifications()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15);

        /*
         * Contamos las notificaciones sin leer
         * de todas las páginas.
         */
        $sinLeer = $usuario->unreadNotifications()
            ->count();

        return view(
            'voluntario.notificaciones',
            compact(
                'notificaciones',
                'sinLeer'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MARCAR UNA NOTIFICACIÓN COMO LEÍDA
    |--------------------------------------------------------------------------
    |
    | El ID debe pertenecer al usuario autenticado.
    | Si no le pertenece, se devuelve 404.
    |
    */

    public function marcarLeida(
        string $id
    ): RedirectResponse {
        $this->autorizar();

        $usuario = auth()->user();

        /*
         * Importante:
         * No buscamos directamente por ID en toda
         * la tabla de notificaciones.
         *
         * Primero limitamos la consulta a las
         * notificaciones del usuario actual.
         */
        $notificacion = $usuario->notifications()
            ->whereKey($id)
            ->firstOrFail();

        /*
         * Si ya estaba leída, evitamos actualizar
         * nuevamente el registro.
         */
        if ($notificacion->read_at !== null) {

            return back()->with(
                'success',
                'Esta notificación ya estaba marcada como leída.'
            );

        }

        /*
         * Utilizamos el método oficial del modelo
         * de notificaciones de Laravel.
         */
        $notificacion->markAsRead();

        return back()->with(
            'success',
            'Notificación marcada como leída correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MARCAR TODAS LAS NOTIFICACIONES COMO LEÍDAS
    |--------------------------------------------------------------------------
    |
    | Se actualizan solamente las notificaciones
    | pendientes del usuario autenticado.
    |
    */

    public function marcarTodas(): RedirectResponse
    {
        $this->autorizar();

        $usuario = auth()->user();

        /*
         * No cargamos todas las notificaciones
         * en memoria.
         *
         * Utilizamos una actualización directa
         * sobre los registros pendientes.
         */
        $actualizadas = $usuario->unreadNotifications()
            ->update([
                'read_at' => now()
            ]);

        /*
         * Confirmación según los registros
         * que realmente fueron actualizados.
         */
        if ($actualizadas === 0) {

            return back()->with(
                'success',
                'No tienes notificaciones pendientes de lectura.'
            );

        }

        return back()->with(
            'success',
            $actualizadas === 1
                ? 'Se marcó 1 notificación como leída.'
                : "Se marcaron {$actualizadas} notificaciones como leídas."
        );
    }
}
