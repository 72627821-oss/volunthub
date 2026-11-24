<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificacionController extends Controller
{
    private function autorizar(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'voluntario',
            403
        );
    }

    public function index(): View
    {
        $this->autorizar();

        $usuario = auth()->user();

        $notificaciones = $usuario->notifications()
            ->orderByDesc('created_at')
            ->paginate(15);

        $sinLeer = $usuario->unreadNotifications()->count();

        return view('voluntario.notificaciones', compact(
            'notificaciones',
            'sinLeer'
        ));
    }

    public function marcarLeida(
        string $id
    ): RedirectResponse {
        $this->autorizar();

        $notificacion = auth()->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        if (!$notificacion->read_at) {
            $notificacion->markAsRead();
        }

        return back()->with(
            'success',
            'Notificación marcada como leída.'
        );
    }

    public function marcarTodas(): RedirectResponse
    {
        $this->autorizar();

        auth()->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now()
            ]);

        return back()->with(
            'success',
            'Todas tus notificaciones fueron marcadas como leídas.'
        );
    }
}
