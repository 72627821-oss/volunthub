<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\View\View;

class ImpactoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PANEL PÚBLICO DE IMPACTO SOCIAL
    |--------------------------------------------------------------------------
    |
    | Este módulo muestra resultados reales de VoluntHub.
    |
    | Se consideran participaciones verificadas aquellas
    | que cumplen las siguientes condiciones:
    |
    | 1. Postulación aceptada.
    | 2. Asistencia confirmada.
    | 3. Horas validadas mayores que cero.
    |
    | No se contabilizan postulaciones pendientes,
    | rechazadas ni asistencias sin verificar.
    |
    */

    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | 1. CONSULTA BASE DE PARTICIPACIONES
        |--------------------------------------------------------------------------
        */

        $participaciones = Postulacion::query()
            ->where('estado', 'aceptado')
            ->where('asistio', true)
            ->where('horas_validadas', '>', 0);

        /*
        |--------------------------------------------------------------------------
        | 2. RESUMEN DE PARTICIPACIÓN
        |--------------------------------------------------------------------------
        |
        | En lugar de ejecutar una consulta por cada
        | indicador, agrupamos los cálculos en una
        | consulta de agregación.
        |
        */

        $resumen = (clone $participaciones)
            ->selectRaw("
                COUNT(*) AS total_participaciones,

                COUNT(DISTINCT user_id)
                    AS total_voluntarios,

                COUNT(DISTINCT oportunidad_id)
                    AS total_actividades,

                COALESCE(
                    SUM(horas_validadas),
                    0
                ) AS total_horas,

                COALESCE(
                    SUM(
                        CASE
                            WHEN certificado_codigo IS NOT NULL
                             AND certificado_emitido_at IS NOT NULL
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS total_certificados,

                COALESCE(
                    SUM(
                        CASE
                            WHEN certificado_codigo IS NOT NULL
                             AND certificado_emitido_at IS NOT NULL
                            THEN horas_validadas
                            ELSE 0
                        END
                    ),
                    0
                ) AS horas_certificadas
            ")
            ->first();

        /*
        |--------------------------------------------------------------------------
        | 3. ESTADÍSTICAS GENERALES
        |--------------------------------------------------------------------------
        |
        | Se conservan las claves originales para
        | que impacto.index.blade.php continúe
        | funcionando sin modificaciones.
        |
        */

        $estadisticas = [

            'voluntarios' => User::query()
                ->where('role', 'voluntario')
                ->count(),

            'organizaciones' => User::query()
                ->where('role', 'organizacion')
                ->where('organizacion_aprobada', true)
                ->count(),

            'oportunidades' => Oportunidad::query()
                ->count(),

            'actividades_realizadas' => (int) (
                $resumen->total_actividades ?? 0
            ),

            'voluntarios_participantes' => (int) (
                $resumen->total_voluntarios ?? 0
            ),

            'participaciones' => (int) (
                $resumen->total_participaciones ?? 0
            ),

            'horas' => (float) (
                $resumen->total_horas ?? 0
            ),

            'certificados' => (int) (
                $resumen->total_certificados ?? 0
            ),

            /*
             * Estadísticas adicionales.
             */
            'horas_certificadas' => (float) (
                $resumen->horas_certificadas ?? 0
            ),
        ];

        /*
        |--------------------------------------------------------------------------
        | 4. INDICADORES DE CERTIFICACIÓN
        |--------------------------------------------------------------------------
        |
        | Se calcula el porcentaje de participaciones
        | verificadas que ya tienen certificado emitido.
        |
        | No representa la tasa de aceptación de
        | postulaciones.
        |
        */

        $totalParticipaciones = $estadisticas[
            'participaciones'
        ];

        $totalCertificados = $estadisticas[
            'certificados'
        ];

        $estadisticas['porcentaje_certificacion'] =
            $totalParticipaciones > 0
                ? round(
                    ($totalCertificados / $totalParticipaciones)
                    * 100,
                    1
                )
                : 0;

        /*
        |--------------------------------------------------------------------------
        | 5. CONSULTA DE IMPACTO POR OPORTUNIDAD
        |--------------------------------------------------------------------------
        |
        | withCount y withSum realizan los cálculos
        | desde MySQL sin cargar todos los registros
        | de postulaciones en memoria.
        |
        */

        $consultaOportunidades = Oportunidad::query()
            ->with('categoria')

            ->withCount([
                'postulaciones as participantes_verificados' =>
                    function ($query) {

                        $query
                            ->where('estado', 'aceptado')
                            ->where('asistio', true)
                            ->where(
                                'horas_validadas',
                                '>',
                                0
                            );
                    }
            ])

            ->withSum([
                'postulaciones as horas_verificadas' =>
                    function ($query) {

                        $query
                            ->where('estado', 'aceptado')
                            ->where('asistio', true)
                            ->where(
                                'horas_validadas',
                                '>',
                                0
                            );
                    }
            ], 'horas_validadas');

        /*
        |--------------------------------------------------------------------------
        | 6. LISTADO PAGINADO
        |--------------------------------------------------------------------------
        |
        | Se conserva la paginación original de
        | 10 oportunidades por página.
        |
        */

        $oportunidades = (clone $consultaOportunidades)
            ->orderByDesc('created_at')
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | 7. OPORTUNIDADES CON MAYOR PARTICIPACIÓN
        |--------------------------------------------------------------------------
        |
        | Mostramos hasta cinco actividades con
        | mayor número de participaciones verificadas.
        |
        | No exponemos datos personales de voluntarios.
        |
        */

        $topOportunidades = (clone $consultaOportunidades)
            ->orderByDesc('participantes_verificados')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 8. EVOLUCIÓN MENSUAL
        |--------------------------------------------------------------------------
        |
        | Preparamos los últimos 12 meses, incluyendo
        | el mes actual.
        |
        | La fecha utilizada es la fecha de emisión
        | del certificado, porque corresponde a un
        | acontecimiento verificable.
        |
        | No confundimos esta fecha con la fecha
        | original en que ocurrió la actividad.
        |
        */

        $meses = collect(range(11, 0))
            ->map(
                fn ($numero) =>
                    now()
                        ->startOfMonth()
                        ->subMonths($numero)
            );

        $fechaInicio = $meses
            ->first()
            ->copy()
            ->startOfMonth();

        /*
        |--------------------------------------------------------------------------
        | 9. CERTIFICADOS EMITIDOS POR MES
        |--------------------------------------------------------------------------
        |
        | Solo se contabilizan certificados asociados
        | a participaciones verificadas.
        |
        */

        $registrosMensuales = (clone $participaciones)
            ->whereNotNull('certificado_codigo')
            ->whereNotNull('certificado_emitido_at')
            ->where(
                'certificado_emitido_at',
                '>=',
                $fechaInicio
            )
            ->selectRaw("
                DATE_FORMAT(
                    certificado_emitido_at,
                    '%Y-%m'
                ) AS periodo,

                COUNT(*) AS certificados,

                COALESCE(
                    SUM(horas_validadas),
                    0
                ) AS horas
            ")
            ->groupBy('periodo')
            ->get()
            ->keyBy('periodo');

        /*
        |--------------------------------------------------------------------------
        | 10. PREPARAR DATOS PARA LOS GRÁFICOS
        |--------------------------------------------------------------------------
        |
        | El formato es compatible con Chart.js.
        |
        | Cuando un mes no tiene registros, se
        | muestra cero en lugar de inventar datos.
        |
        */

        $graficosImpacto = [

            /*
             * Etiquetas de los meses.
             */
            'meses' => $meses
                ->map(
                    fn ($mes) =>
                        $mes->format('m/Y')
                )
                ->values()
                ->all(),

            /*
             * Certificados emitidos por mes.
             */
            'certificadosMensuales' => $meses
                ->map(function ($mes) use (
                    $registrosMensuales
                ) {

                    $registro = $registrosMensuales
                        ->get(
                            $mes->format('Y-m')
                        );

                    return (int) (
                        $registro?->certificados ?? 0
                    );

                })
                ->values()
                ->all(),

            /*
             * Horas correspondientes a certificados
             * emitidos en cada mes.
             */
            'horasMensuales' => $meses
                ->map(function ($mes) use (
                    $registrosMensuales
                ) {

                    $registro = $registrosMensuales
                        ->get(
                            $mes->format('Y-m')
                        );

                    return (float) (
                        $registro?->horas ?? 0
                    );

                })
                ->values()
                ->all(),

            /*
             * Participantes verificados en las
             * oportunidades más destacadas.
             */
            'oportunidades' => $topOportunidades
                ->map(
                    fn ($oportunidad) =>
                        $oportunidad->titulo
                )
                ->values()
                ->all(),

            'participantesPorOportunidad' =>
                $topOportunidades
                    ->map(
                        fn ($oportunidad) =>
                            (int) (
                                $oportunidad
                                    ->participantes_verificados
                                ?? 0
                            )
                    )
                    ->values()
                    ->all(),

            /*
             * Horas verificadas de las oportunidades
             * más destacadas.
             */
            'horasPorOportunidad' =>
                $topOportunidades
                    ->map(
                        fn ($oportunidad) =>
                            (float) (
                                $oportunidad
                                    ->horas_verificadas
                                ?? 0
                            )
                    )
                    ->values()
                    ->all(),
        ];

        /*
        |--------------------------------------------------------------------------
        | 11. CARGAR VISTA
        |--------------------------------------------------------------------------
        |
        | Se conservan las variables originales:
        |
        | $estadisticas
        | $oportunidades
        |
        | Y se añaden:
        |
        | $topOportunidades
        | $graficosImpacto
        |
        */

        return view(
            'impacto.index',
            compact(
                'estadisticas',
                'oportunidades',
                'topOportunidades',
                'graficosImpacto'
            )
        );
    }
}
