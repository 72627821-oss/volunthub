<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrganizacionController;
use App\Http\Controllers\OportunidadController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\ImpactoController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\RecomendacionController;
use App\Http\Controllers\MapaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Middleware\VoluntHubRole;

use App\Models\Oportunidad;
use App\Models\Postulacion;

/*
|--------------------------------------------------------------------------
| VOLUNTHUB - RUTAS WEB
|--------------------------------------------------------------------------
|
| Organización de rutas:
|
| 1. Páginas públicas
| 2. Registro
| 3. Módulos públicos
| 4. Autenticación y perfiles
| 5. Dashboard según rol
| 6. Administrador
| 7. Organización
| 8. Voluntario
| 9. Certificados autenticados
|
| Se conservan los nombres de rutas existentes.
|
*/

/*
|--------------------------------------------------------------------------
| 1. PÁGINAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $oportunidades = Oportunidad::query()
        ->with([
            'categoria',
            'organizacion',
        ])
        ->latest()
        ->take(6)
        ->get();

    return view('index', compact('oportunidades'));

})->name('home');


Route::view('/nosotros', 'nosotros')
    ->name('nosotros');


Route::get(
    '/oportunidades',
    [OportunidadController::class, 'index']
)->name('oportunidades.index');


Route::get(
    '/oportunidades/{id}',
    [OportunidadController::class, 'show']
)->name('oportunidades.show');


/*
|--------------------------------------------------------------------------
| 2. REGISTRO PERSONALIZADO
|--------------------------------------------------------------------------
|
| Se limita la frecuencia de solicitudes de registro
| para reducir intentos automatizados.
|
*/

Route::post(
    '/custom-register',
    [RegisterController::class, 'register']
)
    ->middleware([
        'guest',
        'throttle:6,1',
    ])
    ->name('custom.register');


/*
|--------------------------------------------------------------------------
| 3. MÓDULOS PÚBLICOS
|--------------------------------------------------------------------------
*/

Route::get(
    '/impacto',
    [ImpactoController::class, 'index']
)->name('impacto.index');


Route::get(
    '/calendario',
    [CalendarioController::class, 'index']
)->name('calendario.index');


Route::get(
    '/mapa',
    [MapaController::class, 'index']
)->name('mapa.index');


/*
|--------------------------------------------------------------------------
| 4. VERIFICACIÓN PÚBLICA DE CERTIFICADOS
|--------------------------------------------------------------------------
|
| Permite verificar la autenticidad de un certificado
| mediante su código sin iniciar sesión.
|
*/

Route::get(
    '/certificados/verificar/{codigo}',
    [AsistenciaController::class, 'verificar']
)->name('certificados.verificar');


/*
|--------------------------------------------------------------------------
| 5. RUTAS QUE REQUIEREN INICIO DE SESIÓN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PERFIL DEL USUARIO
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');


    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');


    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SEGÚN ROL
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $usuario = auth()->user();

        /*
         * ADMINISTRADOR
         */
        if ($usuario->role === 'admin') {

            return redirect()
                ->route('admin.index');
        }

        /*
         * ORGANIZACIÓN
         */
        if ($usuario->role === 'organizacion') {

            if (!(bool) $usuario->organizacion_aprobada) {

                return view('organizacion.pendiente');
            }

            return redirect()
                ->route('organizacion.panel');
        }

        /*
         * ÚNICAMENTE VOLUNTARIOS
         */
        abort_unless(
            $usuario->role === 'voluntario',
            403,
            'No tienes un rol válido para ingresar al panel.'
        );

        /*
         * LISTADO DE POSTULACIONES
         */
        $postulaciones = Postulacion::query()
            ->with('oportunidad.categoria')
            ->where('user_id', $usuario->id)
            ->latest()
            ->paginate(10);

        /*
         * OPORTUNIDADES FAVORITAS
         */
        $favoritos = $usuario->favoritos()
            ->with('categoria')
            ->get();

        /*
         * NOTIFICACIONES RECIENTES
         */
        $notifications = $usuario->notifications()
            ->latest()
            ->take(10)
            ->get();

        /*
         * ESTADÍSTICAS DEL VOLUNTARIO
         *
         * Se calculan los estados en una consulta.
         */
        $resumenPostulaciones = Postulacion::query()
            ->where('user_id', $usuario->id)
            ->selectRaw('
                COUNT(*) AS total,
                COALESCE(
                    SUM(CASE WHEN estado = ? THEN 1 ELSE 0 END),
                    0
                ) AS aceptadas,
                COALESCE(
                    SUM(CASE WHEN estado = ? THEN 1 ELSE 0 END),
                    0
                ) AS pendientes
            ', [
                'aceptado',
                'pendiente',
            ])
            ->first();

        $estadisticasVoluntario = [
            'postulaciones' => (int) (
                $resumenPostulaciones->total ?? 0
            ),

            'aceptadas' => (int) (
                $resumenPostulaciones->aceptadas ?? 0
            ),

            'pendientes' => (int) (
                $resumenPostulaciones->pendientes ?? 0
            ),

            'favoritos' => $favoritos->count(),
        ];

        return view('voluntario.panel', compact(
            'postulaciones',
            'favoritos',
            'notifications',
            'estadisticasVoluntario'
        ));

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | 6. RUTAS DEL ADMINISTRADOR
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        VoluntHubRole::class . ':admin'
    ])->group(function () {

        /*
         * PANEL ADMINISTRATIVO
         */

        Route::get(
            '/admin',
            [AdminController::class, 'index']
        )->name('admin.index');


        /*
         * GESTIÓN DE USUARIOS
         */

        Route::get(
            '/admin/usuarios/{user}',
            [AdminController::class, 'showUser']
        )->name('admin.usuarios.show');


        Route::put(
            '/admin/usuarios/{user}',
            [AdminController::class, 'updateUser']
        )->name('admin.usuarios.update');


        Route::delete(
            '/admin/usuarios/{user}',
            [AdminController::class, 'destroyUser']
        )->name('admin.usuarios.destroy');


        /*
         * ORGANIZACIONES
         */

        Route::patch(
            '/admin/organizaciones/{user}/aprobar',
            [AdminController::class, 'approveOrganization']
        )->name('admin.organizaciones.aprobar');


        Route::delete(
            '/admin/organizaciones/{user}',
            [AdminController::class, 'destroyOrganization']
        )->name('admin.organizaciones.destroy');


        /*
         * CATEGORÍAS
         */

        Route::post(
            '/admin/categorias',
            [AdminController::class, 'storeCategoria']
        )->name('admin.categorias.store');


        Route::put(
            '/admin/categorias/{categoria}',
            [AdminController::class, 'updateCategoria']
        )->name('admin.categorias.update');


        Route::delete(
            '/admin/categorias/{categoria}',
            [AdminController::class, 'destroyCategoria']
        )->name('admin.categorias.destroy');


        /*
         * SUPERVISIÓN DE OPORTUNIDADES
         */

        Route::patch(
            '/admin/oportunidades/{oportunidad}/estado',
            [AdminController::class, 'cambiarEstadoOportunidad']
        )->name('admin.oportunidades.estado');


        /*
         * REPORTES
         */

        Route::get(
            '/admin/reportes',
            [ReporteController::class, 'index']
        )->name('admin.reportes');


        Route::get(
            '/admin/reportes/resumen',
            [ReporteController::class, 'descargarResumen']
        )->name('admin.reportes.resumen');


        Route::get(
            '/admin/reportes/oportunidades',
            [ReporteController::class, 'descargarOportunidades']
        )->name('admin.reportes.oportunidades');

    });


    /*
    |--------------------------------------------------------------------------
    | 7. RUTAS DE ORGANIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Únicamente usuarios con rol organización
    | y cuenta aprobada pueden realizar estas acciones.
    |
    */

    Route::middleware([
        VoluntHubRole::class . ':organizacion'
    ])->group(function () {

        /*
         * PANEL DE ORGANIZACIÓN
         */

        Route::get(
            '/organizacion/panel',
            [OrganizacionController::class, 'index']
        )->name('organizacion.panel');


        /*
         * ACTUALIZAR OPORTUNIDAD
         */

        Route::put(
            '/organizacion/oportunidades/{id}',
            [OrganizacionController::class, 'actualizar']
        )->name('organizacion.oportunidades.actualizar');


        /*
         * CERRAR O REABRIR
         */

        Route::patch(
            '/organizacion/oportunidades/{id}/estado',
            [OrganizacionController::class, 'cambiarEstado']
        )->name('organizacion.oportunidades.estado');


        /*
         * ACEPTAR Y RECHAZAR POSTULACIONES
         *
         * Ambas rutas utilizan el mismo método seguro.
         * De esta forma no se duplican decisiones
         * ni se omiten las notificaciones.
         */

        Route::patch(
            '/organizacion/postulaciones/{id}/decidir',
            [OrganizacionController::class, 'decidirPostulacion']
        )->name('organizacion.postulaciones.decidir');


        /*
         * Compatibilidad con formularios anteriores.
         */
        Route::post(
            '/postulaciones/{id}/estado',
            [OrganizacionController::class, 'decidirPostulacion']
        )->name('postulaciones.estado');


        /*
         * ASISTENCIA
         */

        Route::get(
            '/organizacion/asistencia',
            [AsistenciaController::class, 'index']
        )->name('organizacion.asistencia');


        Route::patch(
            '/organizacion/asistencia/{postulacion}',
            [AsistenciaController::class, 'registrar']
        )->name('organizacion.asistencia.registrar');


        /*
         * EMISIÓN DE CERTIFICADOS
         */

        Route::post(
            '/organizacion/certificados/{postulacion}/emitir',
            [AsistenciaController::class, 'emitir']
        )->name('organizacion.certificados.emitir');


        /*
         * CREACIÓN DE OPORTUNIDADES
         *
         * Se conservan las URLs originales.
         */

        Route::get(
            '/oportunidades-crear',
            [OportunidadController::class, 'create']
        )->name('oportunidades.create');


        Route::post(
            '/oportunidades-guardar',
            [OportunidadController::class, 'store']
        )->name('oportunidades.store');

    });


    /*
    |--------------------------------------------------------------------------
    | 8. RUTAS DEL VOLUNTARIO
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        VoluntHubRole::class . ':voluntario'
    ])->group(function () {

        /*
         * RECOMENDACIONES
         */

        Route::get(
            '/voluntario/recomendaciones',
            [RecomendacionController::class, 'index']
        )->name('voluntario.recomendaciones');


        Route::put(
            '/voluntario/preferencias',
            [RecomendacionController::class, 'actualizarPerfil']
        )->name('voluntario.preferencias.actualizar');


        /*
         * NOTIFICACIONES
         */

        Route::get(
            '/voluntario/notificaciones',
            [NotificacionController::class, 'index']
        )->name('voluntario.notificaciones');


        Route::patch(
            '/voluntario/notificaciones/todas',
            [NotificacionController::class, 'marcarTodas']
        )->name('voluntario.notificaciones.todas');


        Route::patch(
            '/voluntario/notificaciones/{id}/leida',
            [NotificacionController::class, 'marcarLeida']
        )->name('voluntario.notificaciones.leida');


        /*
         * POSTULACIONES
         */

        Route::post(
            '/oportunidades/{id}/postular',
            [OportunidadController::class, 'mePostulo']
        )->name('oportunidades.postular');


        /*
         * FAVORITOS
         */

        Route::post(
            '/favoritos/toggle/{id}',
            [OportunidadController::class, 'toggleFavorito']
        )->name('favoritos.toggle');

    });


    /*
    |--------------------------------------------------------------------------
    | 9. CONSULTA DE CERTIFICADOS
    |--------------------------------------------------------------------------
    |
    | Todos los usuarios autenticados conservan
    | la ruta original.
    |
    | El controlador debe comprobar que el usuario
    | puede acceder al certificado solicitado.
    |
    */

    Route::get(
        '/certificados/{postulacion}',
        [AsistenciaController::class, 'certificado']
    )->name('certificados.mostrar');

});


/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN DE LARAVEL
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
