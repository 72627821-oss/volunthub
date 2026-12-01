<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| VOLUNTHUB - RUTAS DE AUTENTICACIÓN
|--------------------------------------------------------------------------
|
| Se conservan las rutas y sus nombres originales.
|
| Este archivo administra:
|
| 1. Registro estándar de Laravel.
| 2. Inicio de sesión.
| 3. Recuperación de contraseñas.
| 4. Verificación de correo electrónico.
| 5. Confirmación de contraseña.
| 6. Actualización de contraseña.
| 7. Cierre de sesión.
|
| La ruta /custom-register se encuentra en web.php.
|
*/

/*
|--------------------------------------------------------------------------
| RUTAS PARA VISITANTES
|--------------------------------------------------------------------------
|
| Solo pueden acceder los usuarios que todavía
| no han iniciado sesión.
|
*/

Route::middleware('guest')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | REGISTRO ESTÁNDAR
    |--------------------------------------------------------------------------
    |
    | Conservamos RegisteredUserController
    | porque todavía debemos revisar su lógica.
    |
    | El límite reduce solicitudes automatizadas,
    | pero no sustituye la validación de roles.
    |
    */

    Route::get(
        'register',
        [
            RegisteredUserController::class,
            'create'
        ]
    )->name('register');

    Route::post(
        'register',
        [
            RegisteredUserController::class,
            'store'
        ]
    )
        ->middleware('throttle:6,1');

    /*
    |--------------------------------------------------------------------------
    | INICIO DE SESIÓN
    |--------------------------------------------------------------------------
    |
    | Se conserva AuthenticatedSessionController.
    |
    | Laravel Breeze normalmente administra
    | el límite de intentos desde LoginRequest.
    | Revisaremos ese archivo posteriormente.
    |
    */

    Route::get(
        'login',
        [
            AuthenticatedSessionController::class,
            'create'
        ]
    )->name('login');

    Route::post(
        'login',
        [
            AuthenticatedSessionController::class,
            'store'
        ]
    );

    /*
    |--------------------------------------------------------------------------
    | SOLICITAR RECUPERACIÓN DE CONTRASEÑA
    |--------------------------------------------------------------------------
    |
    | Se limita la frecuencia de peticiones.
    |
    */

    Route::get(
        'forgot-password',
        [
            PasswordResetLinkController::class,
            'create'
        ]
    )->name('password.request');

    Route::post(
        'forgot-password',
        [
            PasswordResetLinkController::class,
            'store'
        ]
    )
        ->middleware('throttle:6,1')
        ->name('password.email');

    /*
    |--------------------------------------------------------------------------
    | FORMULARIO DE RESTABLECIMIENTO
    |--------------------------------------------------------------------------
    */

    Route::get(
        'reset-password/{token}',
        [
            NewPasswordController::class,
            'create'
        ]
    )->name('password.reset');

    /*
    |--------------------------------------------------------------------------
    | GUARDAR NUEVA CONTRASEÑA
    |--------------------------------------------------------------------------
    */

    Route::post(
        'reset-password',
        [
            NewPasswordController::class,
            'store'
        ]
    )
        ->middleware('throttle:6,1')
        ->name('password.store');

});

/*
|--------------------------------------------------------------------------
| RUTAS PARA USUARIOS AUTENTICADOS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AVISO DE VERIFICACIÓN DE CORREO
    |--------------------------------------------------------------------------
    */

    Route::get(
        'verify-email',
        EmailVerificationPromptController::class
    )->name('verification.notice');

    /*
    |--------------------------------------------------------------------------
    | VERIFICAR CORREO ELECTRÓNICO
    |--------------------------------------------------------------------------
    |
    | El enlace debe tener una firma válida.
    |
    */

    Route::get(
        'verify-email/{id}/{hash}',
        VerifyEmailController::class
    )
        ->middleware([
            'signed',
            'throttle:6,1',
        ])
        ->name('verification.verify');

    /*
    |--------------------------------------------------------------------------
    | REENVIAR CORREO DE VERIFICACIÓN
    |--------------------------------------------------------------------------
    */

    Route::post(
        'email/verification-notification',
        [
            EmailVerificationNotificationController::class,
            'store'
        ]
    )
        ->middleware('throttle:6,1')
        ->name('verification.send');

    /*
    |--------------------------------------------------------------------------
    | CONFIRMAR CONTRASEÑA ACTUAL
    |--------------------------------------------------------------------------
    */

    Route::get(
        'confirm-password',
        [
            ConfirmablePasswordController::class,
            'show'
        ]
    )->name('password.confirm');

    Route::post(
        'confirm-password',
        [
            ConfirmablePasswordController::class,
            'store'
        ]
    );

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR CONTRASEÑA
    |--------------------------------------------------------------------------
    |
    | Se conserva la ruta utilizada por
    | los formularios de perfil.
    |
    */

    Route::put(
        'password',
        [
            PasswordController::class,
            'update'
        ]
    )->name('password.update');

    /*
    |--------------------------------------------------------------------------
    | CERRAR SESIÓN
    |--------------------------------------------------------------------------
    |
    | El cierre de sesión debe utilizar POST
    | y el token CSRF correspondiente.
    |
    */

    Route::post(
        'logout',
        [
            AuthenticatedSessionController::class,
            'destroy'
        ]
    )->name('logout');

});
