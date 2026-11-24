<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Models\Categoria;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    private function autorizarAdministrador(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role === 'admin',
            403,
            'No tienes permisos para consultar reportes.'
        );
    }

    private function participacionesVerificadas()
    {
        return Postulacion::query()
            ->where('estado', 'aceptado')
            ->where('asistio', true)
            ->where('horas_validadas', '>', 0);
    }

    private function oportunidadesConImpacto()
    {
        return Oportunidad::query()
            ->with('categoria')
            ->withCount([
                'postulaciones as postulaciones_total',

                'postulaciones as aceptadas' => function ($query) {
                    $query->where('estado', 'aceptado');
                },

                'postulaciones as pendientes' => function ($query) {
                    $query->where('estado', 'pendiente');
                },

                'postulaciones as participantes_verificados' => function ($query) {
                    $query->where('estado', 'aceptado')
                        ->where('asistio', true)
                        ->where('horas_validadas', '>', 0);
                },
            ])
            ->withSum([
                'postulaciones as horas_verificadas' => function ($query) {
                    $query->where('estado', 'aceptado')
                        ->where('asistio', true)
                        ->where('horas_validadas', '>', 0);
                },
            ], 'horas_validadas');
    }

    public function index(): View
    {
        $this->autorizarAdministrador();

        $participaciones = $this->participacionesVerificadas();

        $estadisticas = [
            'voluntarios' => User::where(
                'role', 'voluntario'
            )->count(),

            'organizaciones' => User::where(
                'role', 'organizacion'
            )->count(),

            'organizaciones_aprobadas' => User::where(
                'role', 'organizacion'
            )->where('organizacion_aprobada', true)->count(),

            'oportunidades' => Oportunidad::count(),

            'categorias' => Categoria::count(),

            'postulaciones' => Postulacion::count(),

            'pendientes' => Postulacion::where(
                'estado', 'pendiente'
            )->count(),

            'aceptadas' => Postulacion::where(
                'estado', 'aceptado'
            )->count(),

            'rechazadas' => Postulacion::where(
                'estado', 'rechazado'
            )->count(),

            'participaciones' => (clone $participaciones)
                ->count(),

            'voluntarios_participantes' => (clone $participaciones)
                ->distinct()
                ->count('user_id'),

            'horas' => (clone $participaciones)
                ->sum('horas_validadas'),

            'certificados' => (clone $participaciones)
                ->whereNotNull('certificado_codigo')
                ->whereNotNull('certificado_emitido_at')
                ->count(),
        ];

        $oportunidades = $this->oportunidadesConImpacto()
            ->orderByDesc('created_at')
            ->paginate(10);

        $meses = [];

        for ($i = 5; $i >= 0; $i--) {
            $mes = CarbonImmutable::now()
                ->startOfMonth()
                ->subMonths($i);

            $inicio = $mes->startOfMonth();
            $fin = $mes->endOfMonth();

            $meses[] = [
                'nombre' => ucfirst(
                    $mes->locale('es')->translatedFormat('F Y')
                ),

                'postulaciones' => Postulacion::whereBetween(
                    'created_at',
                    [$inicio, $fin]
                )->count(),

                'oportunidades' => Oportunidad::whereBetween(
                    'created_at',
                    [$inicio, $fin]
                )->count(),
            ];
        }

        return view('admin.reportes', compact(
            'estadisticas',
            'oportunidades',
            'meses'
        ));
    }

    public function descargarOportunidades(): StreamedResponse
    {
        $this->autorizarAdministrador();

        $nombreArchivo = 'volunthub_reporte_oportunidades_'
            . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {

            $salida = fopen('php://output', 'w');

            fwrite($salida, "\xEF\xBB\xBF");

            fputcsv($salida, [
                'ID',
                'Oportunidad',
                'Categoria',
                'Ubicacion',
                'Fecha',
                'Estado',
                'Cupos',
                'Postulaciones',
                'Aceptadas',
                'Pendientes',
                'Participaciones verificadas',
                'Horas verificadas',
            ]);

            $this->oportunidadesConImpacto()
                ->orderBy('id_oportunidad')
                ->chunkById(200, function ($oportunidades) use ($salida) {

                    foreach ($oportunidades as $oportunidad) {

                        fputcsv($salida, [
                            $oportunidad->getKey(),

                            $this->textoSeguro(
                                $oportunidad->titulo
                            ),

                            $this->textoSeguro(
                                $oportunidad->categoria?->nombre ?? ''
                            ),

                            $this->textoSeguro(
                                $oportunidad->ubicacion
                            ),

                            $this->textoSeguro(
                                $oportunidad->fecha
                            ),

                            $this->textoSeguro(
                                $oportunidad->estado
                            ),

                            $oportunidad->cupos,

                            $oportunidad->postulaciones_total,

                            $oportunidad->aceptadas,

                            $oportunidad->pendientes,

                            $oportunidad->participantes_verificados,

                            $oportunidad->horas_verificadas ?? 0,
                        ]);
                    }

                }, 'id_oportunidad');

            fclose($salida);

        }, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function descargarResumen(): StreamedResponse
    {
        $this->autorizarAdministrador();

        $datos = [
            ['Voluntarios registrados',
                User::where('role', 'voluntario')->count()],

            ['Organizaciones registradas',
                User::where('role', 'organizacion')->count()],

            ['Organizaciones aprobadas',
                User::where('role', 'organizacion')
                    ->where('organizacion_aprobada', true)
                    ->count()],

            ['Oportunidades publicadas',
                Oportunidad::count()],

            ['Postulaciones registradas',
                Postulacion::count()],

            ['Postulaciones pendientes',
                Postulacion::where('estado', 'pendiente')->count()],

            ['Postulaciones aceptadas',
                Postulacion::where('estado', 'aceptado')->count()],

            ['Participaciones verificadas',
                $this->participacionesVerificadas()->count()],

            ['Horas verificadas',
                $this->participacionesVerificadas()
                    ->sum('horas_validadas')],

            ['Certificados emitidos',
                $this->participacionesVerificadas()
                    ->whereNotNull('certificado_codigo')
                    ->whereNotNull('certificado_emitido_at')
                    ->count()],
        ];

        $nombreArchivo = 'volunthub_resumen_'
            . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($datos) {

            $salida = fopen('php://output', 'w');

            fwrite($salida, "\xEF\xBB\xBF");

            fputcsv($salida, ['Indicador', 'Valor']);

            foreach ($datos as $fila) {
                fputcsv($salida, $fila);
            }

            fclose($salida);

        }, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function textoSeguro($valor): string
    {
        $texto = trim((string) ($valor ?? ''));

        if (
            $texto !== '' &&
            preg_match('/^[=+\-@\t\r\n]/u', ltrim($texto))
        ) {
            return "'" . $texto;
        }

        return $texto;
    }
}
