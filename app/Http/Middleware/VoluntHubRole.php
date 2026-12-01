<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VoluntHubRole
{
    /*
    |--------------------------------------------------------------------------
    | VOLUNTHUB - MIDDLEWARE DE ROLES
    |--------------------------------------------------------------------------
    |
    | Protege las rutas privadas según el rol
    | del usuario autenticado.
    |
    | Roles del sistema:
    |
    | - admin
    | - organizacion
    | - voluntario
    |
    | También comprueba la aprobación de
    | las organizaciones antes de permitirles
    | utilizar sus módulos privados.
    |
    */

    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        /*
        |--------------------------------------------------------------------------
        | 1. COMPROBAR AUTENTICACIÓN
        |--------------------------------------------------------------------------
        */

        $usuario = $request->user();

        if (!$usuario) {

            return redirect()
                ->guest(route('login'));
        }

        /*
        |--------------------------------------------------------------------------
        | 2. COMPROBAR ROLES PERMITIDOS
        |--------------------------------------------------------------------------
        |
        | No se permite el acceso cuando:
        |
        | - La ruta no especifica ningún rol.
        | - El usuario tiene un rol diferente.
        |
        | La comparación es estricta.
        |
        */

        if (
            empty($roles)
            || !$usuario->tieneRol(...$roles)
        ) {

            abort(
                403,
                'No tienes permisos para acceder a esta sección.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3. COMPROBAR APROBACIÓN DE ORGANIZACIONES
        |--------------------------------------------------------------------------
        |
        | Una organización pendiente puede acceder
        | a las rutas generales de autenticación
        | y a /dashboard para ver su estado.
        |
        | Sin embargo, no puede ingresar a las
        | rutas protegidas de organización.
        |
        */

        if (
            $usuario->esOrganizacion()
            && !$usuario->esOrganizacionAprobada()
        ) {

            abort(
                403,
                'Tu organización todavía no ha sido aprobada.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 4. CONTINUAR LA PETICIÓN
        |--------------------------------------------------------------------------
        */

        return $next($request);
    }
}
