<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Oportunidad;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class MapaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MAPA DE OPORTUNIDADES - VOLUNTHUB
    |--------------------------------------------------------------------------
    |
    | Este controlador permite:
    |
    | 1. Explorar oportunidades disponibles.
    | 2. Buscar por nombre o descripción.
    | 3. Filtrar por ubicación.
    | 4. Filtrar por categoría.
    | 5. Ordenar por fecha.
    | 6. Consultar estadísticas de resultados.
    |
    | No se modifican las oportunidades existentes.
    |
    */

    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | 1. VALIDAR LOS FILTROS
        |--------------------------------------------------------------------------
        */

        $datos = $request->validate([
            'buscar' => [
                'nullable',
                'string',
                'max:100',
            ],

            'ubicacion' => [
                'nullable',
                'string',
                'max:100',
            ],

            'categoria' => [
                'nullable',
                'integer',
                Rule::exists(
                    (new Categoria)->getTable(),
                    (new Categoria)->getKeyName()
                ),
            ],

            'orden' => [
                'nullable',
                Rule::in([
                    'fecha_asc',
                    'fecha_desc',
                    'recientes',
                ]),
            ],
        ], [
            'buscar.max' =>
                'La búsqueda no puede superar los 100 caracteres.',

            'ubicacion.max' =>
                'La ubicación no puede superar los 100 caracteres.',

            'categoria.integer' =>
                'La categoría seleccionada no es válida.',

            'categoria.exists' =>
                'La categoría seleccionada no existe.',

            'orden.in' =>
                'Selecciona un ordenamiento válido.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. NORMALIZAR PARÁMETROS
        |--------------------------------------------------------------------------
        */

        $buscar = trim(
            (string) ($datos['buscar'] ?? '')
        );

        $ubicacion = trim(
            (string) ($datos['ubicacion'] ?? '')
        );

        $categoriaSeleccionada = isset(
            $datos['categoria']
        )
            ? (int) $datos['categoria']
            : null;

        $orden = $datos['orden'] ?? 'fecha_asc';

        /*
        |--------------------------------------------------------------------------
        | 3. CONSULTA BASE
        |--------------------------------------------------------------------------
        |
        | Solo se muestran convocatorias disponibles
        | cuya fecha todavía no ha pasado.
        |
        | Las relaciones se cargarán anticipadamente.
        |
        */

        $consulta = Oportunidad::query()
            ->where(
                'estado',
                'disponible'
            )
            ->where(
                'fecha',
                '>=',
                now()->toDateString()
            );

        /*
        |--------------------------------------------------------------------------
        | 4. BÚSQUEDA GENERAL
        |--------------------------------------------------------------------------
        |
        | Busca coincidencias en:
        |
        | - Título de la oportunidad.
        | - Descripción.
        | - Nombre de la categoría.
        |
        | Los valores se envían mediante el constructor
        | de consultas de Laravel, que utiliza parámetros
        | vinculados en lugar de concatenar SQL.
        |
        */

        if ($buscar !== '') {

            $consulta->where(function ($query) use (
                $buscar
            ) {

                $query
                    ->where(
                        'titulo',
                        'like',
                        "%{$buscar}%"
                    )
                    ->orWhere(
                        'descripcion',
                        'like',
                        "%{$buscar}%"
                    )
                    ->orWhereHas(
                        'categoria',
                        function ($categoria) use ($buscar) {

                            $categoria->where(
                                'nombre',
                                'like',
                                "%{$buscar}%"
                            );

                        }
                    );

            });

        }

        /*
        |--------------------------------------------------------------------------
        | 5. FILTRO POR UBICACIÓN
        |--------------------------------------------------------------------------
        |
        | Permite buscar por distrito, ciudad o una
        | referencia que aparezca en la ubicación.
        |
        | Por ejemplo:
        |
        | Cusco
        | San Sebastián
        | Wanchaq
        |
        */

        if ($ubicacion !== '') {

            $consulta->where(
                'ubicacion',
                'like',
                "%{$ubicacion}%"
            );

        }

        /*
        |--------------------------------------------------------------------------
        | 6. FILTRO POR CATEGORÍA
        |--------------------------------------------------------------------------
        |
        | Se utiliza el ID real de la categoría.
        |
        */

        if ($categoriaSeleccionada !== null) {

            $consulta->where(
                'id_categoria',
                $categoriaSeleccionada
            );

        }

        /*
        |--------------------------------------------------------------------------
        | 7. ESTADÍSTICAS DE RESULTADOS
        |--------------------------------------------------------------------------
        |
        | Las estadísticas respetan los filtros
        | aplicados por el usuario.
        |
        | No dependen de la página del paginador.
        |
        */

        $totalResultados = (clone $consulta)
            ->count();

        $totalCupos = (clone $consulta)
            ->sum('cupos');

        $ubicacionesDistintas = (clone $consulta)
            ->whereNotNull('ubicacion')
            ->where('ubicacion', '!=', '')
            ->distinct()
            ->count('ubicacion');

        $categoriasDistintas = (clone $consulta)
            ->whereNotNull('id_categoria')
            ->distinct()
            ->count('id_categoria');

        $estadisticasMapa = [
            'oportunidades' => $totalResultados,

            'cupos_totales' => (int) $totalCupos,

            'ubicaciones' => $ubicacionesDistintas,

            'categorias' => $categoriasDistintas,
        ];

        /*
        |--------------------------------------------------------------------------
        | 8. ORDENAMIENTO
        |--------------------------------------------------------------------------
        |
        | Se utiliza una lista cerrada de opciones.
        | Nunca se acepta un nombre de columna
        | arbitrario procedente del formulario.
        |
        */

        switch ($orden) {

            case 'fecha_desc':

                $consulta
                    ->orderByDesc('fecha')
                    ->orderByDesc('hora_inicio');

                break;

            case 'recientes':

                $consulta
                    ->orderByDesc('created_at');

                break;

            default:

                $consulta
                    ->orderBy('fecha')
                    ->orderBy('hora_inicio');

                break;
        }

        /*
         * Orden adicional para mantener resultados
         * estables cuando hay fechas iguales.
         */
        $consulta->orderBy(
            (new Oportunidad)->getQualifiedKeyName()
        );

        /*
        |--------------------------------------------------------------------------
        | 9. LISTADO PAGINADO
        |--------------------------------------------------------------------------
        |
        | Solo se cargan las relaciones de los
        | registros de la página solicitada.
        |
        */

        $oportunidades = $consulta
            ->with([
                'categoria',
                'organizacion',
            ])
            ->paginate(12)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | 10. CATEGORÍAS DISPONIBLES
        |--------------------------------------------------------------------------
        |
        | Se utilizarán para el filtro desplegable
        | de la nueva interfaz.
        |
        */

        $categorias = Categoria::query()
            ->orderBy('nombre')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 11. INFORMACIÓN DE FILTROS ACTIVOS
        |--------------------------------------------------------------------------
        */

        $filtrosActivos = 0;

        if ($buscar !== '') {
            $filtrosActivos++;
        }

        if ($ubicacion !== '') {
            $filtrosActivos++;
        }

        if ($categoriaSeleccionada !== null) {
            $filtrosActivos++;
        }

        /*
        |--------------------------------------------------------------------------
        | 12. ENVIAR DATOS A LA VISTA
        |--------------------------------------------------------------------------
        |
        | Variables originales:
        |
        | $oportunidades
        | $buscar
        | $ubicacion
        |
        | Variables nuevas:
        |
        | $categorias
        | $categoriaSeleccionada
        | $orden
        | $estadisticasMapa
        | $filtrosActivos
        |
        */

        return view(
            'mapa.index',
            compact(
                'oportunidades',
                'buscar',
                'ubicacion',
                'categorias',
                'categoriaSeleccionada',
                'orden',
                'estadisticasMapa',
                'filtrosActivos'
            )
        );
    }
}
