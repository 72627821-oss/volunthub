<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Models\Categoria;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AUTORIZACIÓN DEL ADMINISTRADOR
    |--------------------------------------------------------------------------
    */

    private function autorizarAdministrador(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'admin',
            403,
            'No tienes permisos para consultar reportes.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PARTICIPACIONES VERIFICADAS
    |--------------------------------------------------------------------------
    |
    | Una participación es verificada cuando:
    |
    | - La postulación está aceptada.
    | - La asistencia fue confirmada.
    | - Se registraron horas mayores que cero.
    |
    */

    private function participacionesVerificadas(): Builder
    {
        return Postulacion::query()
            ->where('estado', 'aceptado')
            ->where('asistio', true)
            ->where('horas_validadas', '>', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | OPORTUNIDADES CON INDICADORES
    |--------------------------------------------------------------------------
    |
    | Utilizamos withCount y withSum para obtener
    | las estadísticas directamente de MySQL.
    |
    | No es necesario cargar todas las postulaciones
    | para contar las participaciones.
    |
    */

    private function oportunidadesConImpacto(): Builder
    {
        return Oportunidad::query()
            ->with('categoria')

            ->withCount([
                'postulaciones as postulaciones_total',

                'postulaciones as aceptadas' =>
                    function ($query) {
                        $query->where(
                            'estado',
                            'aceptado'
                        );
                    },

                'postulaciones as pendientes' =>
                    function ($query) {
                        $query->where(
                            'estado',
                            'pendiente'
                        );
                    },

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
                    },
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
    }

    /*
    |--------------------------------------------------------------------------
    | ESTADÍSTICAS GENERALES
    |--------------------------------------------------------------------------
    |
    | Este método se reutiliza en el panel
    | administrativo y en la exportación del resumen.
    |
    */

    private function obtenerEstadisticas(): array
    {
        /*
         * Una consulta para contar los roles
         * y las organizaciones aprobadas.
         */
        $usuarios = User::query()
            ->selectRaw("
                COALESCE(
                    SUM(CASE
                        WHEN role = 'voluntario'
                        THEN 1 ELSE 0
                    END),
                    0
                ) AS voluntarios,

                COALESCE(
                    SUM(CASE
                        WHEN role = 'organizacion'
                        THEN 1 ELSE 0
                    END),
                    0
                ) AS organizaciones,

                COALESCE(
                    SUM(CASE
                        WHEN role = 'organizacion'
                         AND organizacion_aprobada = 1
                        THEN 1 ELSE 0
                    END),
                    0
                ) AS organizaciones_aprobadas
            ")
            ->first();

        /*
         * Una consulta para los estados
         * generales de las postulaciones.
         */
        $postulaciones = Postulacion::query()
            ->selectRaw("
                COUNT(*) AS total,

                COALESCE(
                    SUM(CASE
                        WHEN estado = 'pendiente'
                        THEN 1 ELSE 0
                    END),
                    0
                ) AS pendientes,

                COALESCE(
                    SUM(CASE
                        WHEN estado = 'aceptado'
                        THEN 1 ELSE 0
                    END),
                    0
                ) AS aceptadas,

                COALESCE(
                    SUM(CASE
                        WHEN estado = 'rechazado'
                        THEN 1 ELSE 0
                    END),
                    0
                ) AS rechazadas
            ")
            ->first();

        /*
         * Estadísticas de impacto verificado.
         */
        $impacto = $this->participacionesVerificadas()
            ->selectRaw("
                COUNT(*) AS participaciones,

                COUNT(DISTINCT user_id)
                    AS voluntarios_participantes,

                COALESCE(
                    SUM(horas_validadas),
                    0
                ) AS horas,

                COALESCE(
                    SUM(CASE
                        WHEN certificado_codigo IS NOT NULL
                         AND certificado_emitido_at IS NOT NULL
                        THEN 1 ELSE 0
                    END),
                    0
                ) AS certificados
            ")
            ->first();

        /*
         * Conservar las claves utilizadas
         * por admin.reportes.
         */
        return [
            'voluntarios' => (int) (
                $usuarios->voluntarios ?? 0
            ),

            'organizaciones' => (int) (
                $usuarios->organizaciones ?? 0
            ),

            'organizaciones_aprobadas' => (int) (
                $usuarios->organizaciones_aprobadas ?? 0
            ),

            'oportunidades' => Oportunidad::query()
                ->count(),

            'categorias' => Categoria::query()
                ->count(),

            'postulaciones' => (int) (
                $postulaciones->total ?? 0
            ),

            'pendientes' => (int) (
                $postulaciones->pendientes ?? 0
            ),

            'aceptadas' => (int) (
                $postulaciones->aceptadas ?? 0
            ),

            'rechazadas' => (int) (
                $postulaciones->rechazadas ?? 0
            ),

            'participaciones' => (int) (
                $impacto->participaciones ?? 0
            ),

            'voluntarios_participantes' => (int) (
                $impacto->voluntarios_participantes ?? 0
            ),

            'horas' => (float) (
                $impacto->horas ?? 0
            ),

            'certificados' => (int) (
                $impacto->certificados ?? 0
            ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | EVOLUCIÓN DE LOS ÚLTIMOS SEIS MESES
    |--------------------------------------------------------------------------
    |
    | Se realizan dos consultas agrupadas:
    |
    | 1. Postulaciones por mes.
    | 2. Oportunidades por mes.
    |
    | Los meses sin registros muestran cero.
    |
    | DATE_FORMAT utiliza la sintaxis de MySQL/MariaDB.
    |
    */

    private function obtenerEvolucionMensual(): array
    {
        $inicio = CarbonImmutable::now()
            ->startOfMonth()
            ->subMonths(5);

        $fin = CarbonImmutable::now()
            ->endOfMonth();

        /*
         * Agrupar postulaciones por año y mes.
         */
        $postulacionesPorMes = Postulacion::query()
            ->whereBetween(
                'created_at',
                [$inicio, $fin]
            )
            ->selectRaw("
                DATE_FORMAT(
                    created_at,
                    '%Y-%m'
                ) AS periodo,

                COUNT(*) AS total
            ")
            ->groupBy('periodo')
            ->pluck('total', 'periodo');

        /*
         * Agrupar oportunidades por año y mes.
         */
        $oportunidadesPorMes = Oportunidad::query()
            ->whereBetween(
                'created_at',
                [$inicio, $fin]
            )
            ->selectRaw("
                DATE_FORMAT(
                    created_at,
                    '%Y-%m'
                ) AS periodo,

                COUNT(*) AS total
            ")
            ->groupBy('periodo')
            ->pluck('total', 'periodo');

        $meses = [];

        for ($i = 0; $i < 6; $i++) {

            $mes = $inicio->addMonths($i);

            $periodo = $mes->format('Y-m');

            $meses[] = [
                'nombre' => ucfirst(
                    $mes
                        ->locale('es')
                        ->translatedFormat('F Y')
                ),

                'postulaciones' => (int) (
                    $postulacionesPorMes->get(
                        $periodo,
                        0
                    )
                ),

                'oportunidades' => (int) (
                    $oportunidadesPorMes->get(
                        $periodo,
                        0
                    )
                ),
            ];
        }

        return $meses;
    }

    /*
    |--------------------------------------------------------------------------
    | PANEL ADMINISTRATIVO DE REPORTES
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $this->autorizarAdministrador();

        /*
         * Obtener las estadísticas generales.
         */
        $estadisticas = $this->obtenerEstadisticas();

        /*
         * Obtener las oportunidades con impacto.
         */
        $oportunidades = $this->oportunidadesConImpacto()
            ->orderByDesc('created_at')
            ->paginate(10);

        /*
         * Obtener evolución mensual.
         */
        $meses = $this->obtenerEvolucionMensual();

        /*
         * Mantener las tres variables utilizadas
         * por la vista administrativa actual.
         */
        return view(
            'admin.reportes',
            compact(
                'estadisticas',
                'oportunidades',
                'meses'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROTECCIÓN CONTRA INYECCIÓN DE FÓRMULAS CSV
    |--------------------------------------------------------------------------
    |
    | Algunos programas de hojas de cálculo
    | interpretan textos que empiezan con
    | =, +, - o @ como fórmulas.
    |
    | Los textos procedentes de usuarios se
    | protegen antes de exportarse.
    |
    */

    private function textoSeguro($valor): string
    {
        $texto = trim(
            (string) ($valor ?? '')
        );

        if ($texto === '') {
            return '';
        }

        /*
         * Detectar caracteres que puedan iniciar
         * una fórmula al abrir un archivo CSV.
         */
        if (
            preg_match(
                '/^[\s\x{FEFF}]*[=+\-@]/u',
                $texto
            )
        ) {
            return "'" . $texto;
        }

        return $texto;
    }

    /*
    |--------------------------------------------------------------------------
    | ABRIR SALIDA CSV
    |--------------------------------------------------------------------------
    |
    | Se añade BOM UTF-8 para facilitar la
    | visualización de tildes y caracteres
    | especiales en Excel.
    |
    */

    private function abrirCsv()
    {
        $salida = fopen('php://output', 'w');

        if ($salida === false) {
            throw new \RuntimeException(
                'No fue posible generar el archivo CSV.'
            );
        }

        fwrite(
            $salida,
            "\xEF\xBB\xBF"
        );

        return $salida;
    }

    /*
    |--------------------------------------------------------------------------
    | ESCRIBIR FILA CSV
    |--------------------------------------------------------------------------
    |
    | El parámetro escape vacío utiliza el formato
    | de comillas dobles estándar de CSV.
    |
    */

    private function escribirFilaCsv(
        $salida,
        array $fila
    ): void {
        fputcsv(
            $salida,
            $fila,
            ',',
            '"',
            ''
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DESCARGAR REPORTE DE OPORTUNIDADES
    |--------------------------------------------------------------------------
    |
    | Se mantiene la exportación CSV y las
    | columnas existentes.
    |
    | Se procesan hasta 200 registros por bloque
    | para reducir el uso de memoria.
    |
    */

    public function descargarOportunidades(): StreamedResponse
    {
        $this->autorizarAdministrador();

        $nombreArchivo =
            'volunthub_reporte_oportunidades_'
            . now()->format('Y-m-d')
            . '.csv';

        return response()->streamDownload(
            function () {

                $salida = $this->abrirCsv();

                try {
                    /*
                     * Encabezados originales.
                     */
                    $this->escribirFilaCsv(
                        $salida,
                        [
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
                        ]
                    );

                    $modelo = new Oportunidad();

                    $clave = $modelo->getKeyName();

                    /*
                     * Procesar por ID para evitar
                     * cargar todas las oportunidades.
                     */
                    $this->oportunidadesConImpacto()
                        ->chunkById(
                            200,
                            function ($oportunidades) use (
                                $salida
                            ) {

                                foreach (
                                    $oportunidades as $oportunidad
                                ) {

                                    $this->escribirFilaCsv(
                                        $salida,
                                        [
                                            (int) $oportunidad->getKey(),

                                            $this->textoSeguro(
                                                $oportunidad->titulo
                                            ),

                                            $this->textoSeguro(
                                                $oportunidad->categoria?->nombre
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

                                            (int) $oportunidad->cupos,

                                            (int) $oportunidad->postulaciones_total,

                                            (int) $oportunidad->aceptadas,

                                            (int) $oportunidad->pendientes,

                                            (int) $oportunidad->participantes_verificados,

                                            (float) (
                                                $oportunidad->horas_verificadas
                                                ?? 0
                                            ),
                                        ]
                                    );
                                }

                            },
                            $clave,
                            $clave
                        );

                } finally {
                    fclose($salida);
                }

            },
            $nombreArchivo,
            [
                'Content-Type' =>
                    'text/csv; charset=UTF-8',

                'Cache-Control' =>
                    'private, no-store, no-cache, must-revalidate',

                'Pragma' => 'no-cache',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DESCARGAR RESUMEN GENERAL
    |--------------------------------------------------------------------------
    |
    | Se reutilizan los mismos indicadores
    | del dashboard administrativo de reportes.
    |
    */

    public function descargarResumen(): StreamedResponse
    {
        $this->autorizarAdministrador();

        $estadisticas = $this->obtenerEstadisticas();

        /*
         * Encabezados y valores del reporte.
         */
        $datos = [
            [
                'Voluntarios registrados',
                $estadisticas['voluntarios']
            ],

            [
                'Organizaciones registradas',
                $estadisticas['organizaciones']
            ],

            [
                'Organizaciones aprobadas',
                $estadisticas['organizaciones_aprobadas']
            ],

            [
                'Oportunidades publicadas',
                $estadisticas['oportunidades']
            ],

            [
                'Categorias registradas',
                $estadisticas['categorias']
            ],

            [
                'Postulaciones registradas',
                $estadisticas['postulaciones']
            ],

            [
                'Postulaciones pendientes',
                $estadisticas['pendientes']
            ],

            [
                'Postulaciones aceptadas',
                $estadisticas['aceptadas']
            ],

            [
                'Postulaciones rechazadas',
                $estadisticas['rechazadas']
            ],

            [
                'Participaciones verificadas',
                $estadisticas['participaciones']
            ],

            [
                'Voluntarios participantes',
                $estadisticas['voluntarios_participantes']
            ],

            [
                'Horas verificadas',
                $estadisticas['horas']
            ],

            [
                'Certificados emitidos',
                $estadisticas['certificados']
            ],
        ];

        $nombreArchivo =
            'volunthub_resumen_'
            . now()->format('Y-m-d')
            . '.csv';

        return response()->streamDownload(
            function () use ($datos) {

                $salida = $this->abrirCsv();

                try {
                    $this->escribirFilaCsv(
                        $salida,
                        [
                            'Indicador',
                            'Valor'
                        ]
                    );

                    foreach ($datos as $fila) {

                        $this->escribirFilaCsv(
                            $salida,
                            [
                                $this->textoSeguro(
                                    $fila[0]
                                ),
                                $fila[1]
                            ]
                        );

                    }

                } finally {
                    fclose($salida);
                }

            },
            $nombreArchivo,
            [
                'Content-Type' =>
                    'text/csv; charset=UTF-8',

                'Cache-Control' =>
                    'private, no-store, no-cache, must-revalidate',

                'Pragma' => 'no-cache',
            ]
        );
    }
}
