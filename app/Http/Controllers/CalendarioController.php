<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Oportunidad;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CalendarioController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CALENDARIO PÚBLICO DE VOLUNTHUB
    |--------------------------------------------------------------------------
    |
    | Permite consultar actividades disponibles,
    | navegar entre meses y filtrar por categoría.
    |
    | Se conserva el funcionamiento original
    | de lunes a domingo.
    |
    */

    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | 1. VALIDAR LOS FILTROS
        |--------------------------------------------------------------------------
        |
        | mes: formato YYYY-MM
        | categoria: identificador de una categoría existente
        |
        */

        $datos = $request->validate([
            'mes' => [
                'nullable',
                'date_format:Y-m',
            ],

            'categoria' => [
                'nullable',
                'integer',
                Rule::exists(
                    (new Categoria)->getTable(),
                    (new Categoria)->getKeyName()
                ),
            ],
        ], [
            'mes.date_format' =>
                'El mes debe tener el formato año-mes.',

            'categoria.integer' =>
                'La categoría seleccionada no es válida.',

            'categoria.exists' =>
                'La categoría seleccionada no existe.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. MES SELECCIONADO
        |--------------------------------------------------------------------------
        */

        $mes = $datos['mes'] ?? now()->format('Y-m');

        $anio = (int) substr($mes, 0, 4);

        $numeroMes = (int) substr($mes, 5, 2);

        /*
         * Evitar fechas fuera del rango admitido
         * para la navegación del calendario.
         */
        if (
            $anio < 2000
            || $anio > 2100
            || $numeroMes < 1
            || $numeroMes > 12
        ) {
            throw ValidationException::withMessages([
                'mes' => 'Selecciona un mes válido entre los años 2000 y 2100.'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. PRIMER DÍA DEL MES
        |--------------------------------------------------------------------------
        */

        $primerDia = CarbonImmutable::create(
            $anio,
            $numeroMes,
            1,
            0,
            0,
            0,
            config('app.timezone')
        );

        /*
        |--------------------------------------------------------------------------
        | 4. RANGO VISIBLE DEL CALENDARIO
        |--------------------------------------------------------------------------
        |
        | El calendario comienza el lunes anterior
        | o correspondiente al primer día del mes.
        |
        | Finaliza el domingo posterior o
        | correspondiente al último día del mes.
        |
        */

        $inicioCalendario = $primerDia
            ->startOfWeek(Carbon::MONDAY);

        $finCalendario = $primerDia
            ->endOfMonth()
            ->endOfWeek(Carbon::SUNDAY);

        /*
        |--------------------------------------------------------------------------
        | 5. FILTRO POR CATEGORÍA
        |--------------------------------------------------------------------------
        */

        $categoriaSeleccionada = isset(
            $datos['categoria']
        )
            ? (int) $datos['categoria']
            : null;

        /*
        |--------------------------------------------------------------------------
        | 6. CONSULTA DE ACTIVIDADES
        |--------------------------------------------------------------------------
        |
        | Solo se muestran oportunidades disponibles.
        |
        | Se cargan la categoría y organización
        | para evitar consultas repetidas.
        |
        | Se utiliza whereBetween directamente
        | sobre la columna fecha.
        |
        */

        $consulta = Oportunidad::query()
            ->with([
                'categoria',
                'organizacion',
            ])
            ->where(
                'estado',
                'disponible'
            )
            ->whereBetween(
                'fecha',
                [
                    $inicioCalendario->toDateString(),
                    $finCalendario->toDateString(),
                ]
            );

        /*
         * Aplicar filtro solo cuando se seleccionó
         * una categoría.
         */
        if ($categoriaSeleccionada !== null) {

            $consulta->where(
                'id_categoria',
                $categoriaSeleccionada
            );

        }

        /*
         * Ordenar cronológicamente.
         */
        $oportunidades = $consulta
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->orderBy('titulo')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 7. AGRUPAR ACTIVIDADES POR DÍA
        |--------------------------------------------------------------------------
        |
        | Conservamos $actividadesPorDia para
        | mantener compatibilidad con la vista.
        |
        */

        $actividadesPorDia = $oportunidades
            ->groupBy(function ($oportunidad) {

                return Carbon::parse(
                    $oportunidad->fecha
                )->format('Y-m-d');

            });

        /*
        |--------------------------------------------------------------------------
        | 8. GENERAR TODOS LOS DÍAS DEL CALENDARIO
        |--------------------------------------------------------------------------
        |
        | Se utiliza CarbonImmutable para evitar
        | modificar accidentalmente las fechas.
        |
        */

        $dias = [];

        for (
            $dia = $inicioCalendario;
            $dia->lte($finCalendario);
            $dia = $dia->addDay()
        ) {

            $dias[] = $dia;

        }

        /*
        |--------------------------------------------------------------------------
        | 9. NAVEGACIÓN ENTRE MESES
        |--------------------------------------------------------------------------
        */

        $mesAnterior = $primerDia
            ->subMonth()
            ->format('Y-m');

        $mesSiguiente = $primerDia
            ->addMonth()
            ->format('Y-m');

        $mesActual = now()->format('Y-m');

        $hoy = now()->toDateString();

        /*
        |--------------------------------------------------------------------------
        | 10. ACTIVIDADES DEL MES SELECCIONADO
        |--------------------------------------------------------------------------
        |
        | El calendario puede incluir días del
        | mes anterior o siguiente.
        |
        | Las estadísticas se limitan únicamente
        | al mes seleccionado.
        |
        */

        $inicioMes = $primerDia
            ->startOfMonth()
            ->toDateString();

        $finMes = $primerDia
            ->endOfMonth()
            ->toDateString();

        $actividadesDelMes = $oportunidades
            ->filter(function ($oportunidad) use (
                $inicioMes,
                $finMes
            ) {

                $fecha = Carbon::parse(
                    $oportunidad->fecha
                )->format('Y-m-d');

                return $fecha >= $inicioMes
                    && $fecha <= $finMes;

            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 11. ESTADÍSTICAS DEL CALENDARIO
        |--------------------------------------------------------------------------
        */

        $totalActividades = $actividadesDelMes
            ->count();

        /*
         * Días distintos que tienen al menos
         * una actividad disponible.
         */
        $diasConActividades = $actividadesDelMes
            ->map(function ($oportunidad) {

                return Carbon::parse(
                    $oportunidad->fecha
                )->format('Y-m-d');

            })
            ->unique()
            ->count();

        /*
         * Actividades del mes seleccionado
         * cuya fecha todavía no ha pasado.
         */
        $proximasActividades = $actividadesDelMes
            ->filter(function ($oportunidad) use ($hoy) {

                return Carbon::parse(
                    $oportunidad->fecha
                )->format('Y-m-d') >= $hoy;

            })
            ->count();

        /*
         * Suma de cupos publicados.
         *
         * No representa cupos libres, porque
         * estos últimos dependerían del número
         * de postulaciones aceptadas.
         */
        $cuposTotales = $actividadesDelMes
            ->sum(
                fn ($oportunidad) =>
                    (int) $oportunidad->cupos
            );

        /*
         * Estadísticas listas para la nueva vista.
         */
        $estadisticasCalendario = [
            'actividades' => $totalActividades,

            'dias_con_actividades' => $diasConActividades,

            'proximas' => $proximasActividades,

            'cupos_totales' => $cuposTotales,
        ];

        /*
        |--------------------------------------------------------------------------
        | 12. PRÓXIMAS ACTIVIDADES DESTACADAS
        |--------------------------------------------------------------------------
        |
        | Mostraremos hasta cinco actividades
        | próximas del mes seleccionado.
        |
        */

        $actividadesDestacadas = $actividadesDelMes
            ->filter(function ($oportunidad) use ($hoy) {

                return Carbon::parse(
                    $oportunidad->fecha
                )->format('Y-m-d') >= $hoy;

            })
            ->sortBy(function ($oportunidad) {

                return Carbon::parse(
                    $oportunidad->fecha
                )->format('Y-m-d')
                    . ' '
                    . (string) $oportunidad->hora_inicio;

            })
            ->take(5)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 13. CATEGORÍAS DEL FILTRO
        |--------------------------------------------------------------------------
        */

        $categorias = Categoria::query()
            ->orderBy('nombre')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 14. INFORMACIÓN DEL MES
        |--------------------------------------------------------------------------
        */

        $nombreMes = ucfirst(
            $primerDia
                ->locale('es')
                ->translatedFormat('F Y')
        );

        /*
        |--------------------------------------------------------------------------
        | 15. ENVIAR DATOS A LA VISTA
        |--------------------------------------------------------------------------
        |
        | Variables originales conservadas:
        |
        | $primerDia
        | $dias
        | $actividadesPorDia
        | $mesAnterior
        | $mesSiguiente
        |
        | Variables nuevas:
        |
        | $mes
        | $mesActual
        | $hoy
        | $nombreMes
        | $categorias
        | $categoriaSeleccionada
        | $estadisticasCalendario
        | $actividadesDestacadas
        | $actividadesDelMes
        |
        */

        return view(
            'calendario.index',
            compact(
                'primerDia',
                'dias',
                'actividadesPorDia',
                'mesAnterior',
                'mesSiguiente',
                'mes',
                'mesActual',
                'hoy',
                'nombreMes',
                'categorias',
                'categoriaSeleccionada',
                'estadisticasCalendario',
                'actividadesDestacadas',
                'actividadesDelMes'
            )
        );
    }
}
