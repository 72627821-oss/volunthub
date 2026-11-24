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
use App\Http\Controllers\DecisionPostulacionController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;

use App\Models\Oportunidad;
use App\Models\Postulacion;

// PAGINAS PUBLICAS

Route::get('/', function () {

    $oportunidades = Oportunidad::with([
        'categoria',
        'organizacion'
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

Route::post(
    '/custom-register',
    [RegisterController::class, 'register']
)->name('custom.register');

// MODULOS PUBLICOS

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

// VERIFICACION PUBLICA DE CERTIFICADOS

Route::get(
    '/certificados/verificar/{codigo}',
    [AsistenciaController::class, 'verificar']
)->name('certificados.verificar');

// RUTAS PROTEGIDAS

Route::middleware(['auth'])->group(function () {

    // PERFIL DE USUARIO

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

    // DASHBOARD SEGUN ROL

    Route::get('/dashboard', function () {

        $usuario = auth()->user();

        if ($usuario->role === 'admin') {
            return redirect()->route('admin.index');
        }

        if ($usuario->role === 'organizacion') {

            if (!$usuario->organizacion_aprobada) {
                return view('organizacion.pendiente');
            }

            return redirect()->route('organizacion.panel');
        }

        abort_unless(
            $usuario->role === 'voluntario',
            403
        );

        $postulaciones = Postulacion::with(
            'oportunidad.categoria'
        )
            ->where('user_id', $usuario->id)
            ->latest()
            ->paginate(10);

        $favoritos = $usuario->favoritos()
            ->with('categoria')
            ->get();

        $notifications = $usuario->notifications()
            ->latest()
            ->take(10)
            ->get();

        $estadisticasVoluntario = [
            'postulaciones' => Postulacion::where(
                'user_id',
                $usuario->id
            )->count(),

            'aceptadas' => Postulacion::where(
                'user_id',
                $usuario->id
            )
                ->where('estado', 'aceptado')
                ->count(),

            'pendientes' => Postulacion::where(
                'user_id',
                $usuario->id
            )
                ->where('estado', 'pendiente')
                ->count(),

            'favoritos' => $favoritos->count(),
        ];

        return view('voluntario.panel', compact(
            'postulaciones',
            'favoritos',
            'notifications',
            'estadisticasVoluntario'
        ));

    })->name('dashboard');

    // ADMINISTRADOR

    Route::get(
        '/admin',
        [AdminController::class, 'index']
    )->name('admin.index');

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

    Route::patch(
        '/admin/organizaciones/{user}/aprobar',
        [AdminController::class, 'approveOrganization']
    )->name('admin.organizaciones.aprobar');

    Route::delete(
        '/admin/organizaciones/{user}',
        [AdminController::class, 'destroyOrganization']
    )->name('admin.organizaciones.destroy');

    // CATEGORIAS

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

    // SUPERVISION DE OPORTUNIDADES

    Route::patch(
        '/admin/oportunidades/{oportunidad}/estado',
        [AdminController::class, 'cambiarEstadoOportunidad']
    )->name('admin.oportunidades.estado');

    // REPORTES ADMINISTRATIVOS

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

    // ORGANIZACIONES

    Route::get(
        '/organizacion/panel',
        [OrganizacionController::class, 'index']
    )->name('organizacion.panel');

    Route::put(
        '/organizacion/oportunidades/{id}',
        [OrganizacionController::class, 'actualizar']
    )->name('organizacion.oportunidades.actualizar');

    Route::patch(
        '/organizacion/oportunidades/{id}/estado',
        [OrganizacionController::class, 'cambiarEstado']
    )->name('organizacion.oportunidades.estado');

    // GESTION DE POSTULACIONES

    Route::patch(
        '/organizacion/postulaciones/{id}/decidir',
        [DecisionPostulacionController::class, 'actualizar']
    )->name('organizacion.postulaciones.decidir');

    Route::post(
        '/postulaciones/{id}/estado',
        [DecisionPostulacionController::class, 'actualizar']
    )->name('postulaciones.estado');

    // ASISTENCIA

    Route::get(
        '/organizacion/asistencia',
        [AsistenciaController::class, 'index']
    )->name('organizacion.asistencia');

    Route::patch(
        '/organizacion/asistencia/{postulacion}',
        [AsistenciaController::class, 'registrar']
    )->name('organizacion.asistencia.registrar');

    // CERTIFICADOS

    Route::post(
        '/organizacion/certificados/{postulacion}/emitir',
        [AsistenciaController::class, 'emitir']
    )->name('organizacion.certificados.emitir');

    Route::get(
        '/certificados/{postulacion}',
        [AsistenciaController::class, 'certificado']
    )->name('certificados.mostrar');

    // RECOMENDACIONES

    Route::get(
        '/voluntario/recomendaciones',
        [RecomendacionController::class, 'index']
    )->name('voluntario.recomendaciones');

    Route::put(
        '/voluntario/preferencias',
        [RecomendacionController::class, 'actualizarPerfil']
    )->name('voluntario.preferencias.actualizar');

    // NOTIFICACIONES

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

    // CREACION DE OPORTUNIDADES

    Route::get(
        '/oportunidades-crear',
        [OportunidadController::class, 'create']
    )->name('oportunidades.create');

    Route::post(
        '/oportunidades-guardar',
        [OportunidadController::class, 'store']
    )->name('oportunidades.store');

    // POSTULACIONES DEL VOLUNTARIO

    Route::post(
        '/oportunidades/{id}/postular',
        [OportunidadController::class, 'mePostulo']
    )->name('oportunidades.postular');

    // FAVORITOS

    Route::post(
        '/favoritos/toggle/{id}',
        [OportunidadController::class, 'toggleFavorito']
    )->name('favoritos.toggle');

});

require __DIR__.'/auth.php';
