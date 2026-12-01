<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MOSTRAR FORMULARIO DE INICIO DE SESIÓN
    |--------------------------------------------------------------------------
    |
    | Se conserva la vista original de Breeze.
    |
    */

    public function create(): View
    {
        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | AUTENTICACIÓN
    |--------------------------------------------------------------------------
    |
    | Laravel valida las credenciales mediante
    | LoginRequest.
    |
    | El middleware de roles y las rutas del
    | sistema protegen los paneles privados.
    |
    */

    public function store(LoginRequest $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | 1. AUTENTICAR CREDENCIALES
        |--------------------------------------------------------------------------
        */

        $request->authenticate();

        /*
        |--------------------------------------------------------------------------
        | 2. RENOVAR SESIÓN
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | 3. OBTENER USUARIO
        |--------------------------------------------------------------------------
        */

        /** @var User $usuario */
        $usuario = $request->user();

        /*
        |--------------------------------------------------------------------------
        | 4. ADMINISTRADOR
        |--------------------------------------------------------------------------
        */

        if ($usuario->esAdmin()) {
            return redirect()
                ->route('admin.index');
        }

        /*
        |--------------------------------------------------------------------------
        | 5. ORGANIZACIÓN
        |--------------------------------------------------------------------------
        |
        | Si la cuenta aún no está aprobada,
        | la ruta dashboard muestra la vista:
        |
        | organizacion.pendiente
        |
        | Si ya está aprobada, el dashboard
        | redirige a organizacion.panel.
        |
        */

        if ($usuario->esOrganizacion()) {
            return redirect()
                ->route('dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | 6. VOLUNTARIO
        |--------------------------------------------------------------------------
        */

        if ($usuario->esVoluntario()) {
            return redirect()
                ->route('dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | 7. ROL DESCONOCIDO
        |--------------------------------------------------------------------------
        |
        | Si existe una cuenta antigua sin rol
        | válido, no debe acceder a un panel
        | administrativo por accidente.
        |
        | Se cierra su sesión y se devuelve
        | al formulario con un mensaje.
        |
        */

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' =>
                    'Tu cuenta no tiene un rol válido. '
                    . 'Contacta con el administrador de VoluntHub.',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CERRAR SESIÓN
    |--------------------------------------------------------------------------
    |
    | Se conserva el cierre seguro de Breeze.
    |
    */

    public function destroy(Request $request): RedirectResponse
    {
        /*
         * Finalizar autenticación.
         */
        Auth::guard('web')->logout();

        /*
         * Invalidar sesión anterior.
         */
        $request->session()->invalidate();

        /*
         * Crear nuevo token CSRF.
         */
        $request->session()->regenerateToken();

        /*
         * Volver a la página principal.
         */
        return redirect()
            ->route('home');
    }
}
