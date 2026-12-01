
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Configuración de proxies para Railway
        |--------------------------------------------------------------------------
        |
        | La condición utiliza env() directamente para evitar
        | consultar el contenedor antes de que Laravel termine
        | de inicializarse.
        |
        */

        if (env('APP_ENV', 'production') === 'production') {

            $middleware->trustProxies(
                at: '*',
                headers: Request::HEADER_X_FORWARDED_FOR
                    | Request::HEADER_X_FORWARDED_HOST
                    | Request::HEADER_X_FORWARDED_PROTO
                    | Request::HEADER_X_FORWARDED_PORT
            );

        }

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
