<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\User;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. AUTORIZACIÓN DEL ADMINISTRADOR
    |--------------------------------------------------------------------------
    */

    private function authorizeAdmin(): void
    {
        $usuario = auth()->user();

        abort_unless(
            $usuario !== null
            && $usuario->esAdmin(),
            403,
            'No tienes permisos administrativos.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. DASHBOARD ADMINISTRATIVO
    |--------------------------------------------------------------------------
    |
    | Conserva los buscadores, filtros,
    | paginadores, estadísticas y gráficos.
    |
    */

    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        /*
        |--------------------------------------------------------------------------
        | BUSCADORES
        |--------------------------------------------------------------------------
        */

        $buscarUsuarios = trim(
            (string) $request->input(
                'buscar_usuarios',
                ''
            )
        );

        $buscarOrganizaciones = trim(
            (string) $request->input(
                'buscar_organizaciones',
                ''
            )
        );

        $buscarOportunidades = trim(
            (string) $request->input(
                'buscar_oportunidades',
                ''
            )
        );

        $estadoOrganizacion = (string) $request->input(
            'estado_organizacion',
            ''
        );

        /*
        |--------------------------------------------------------------------------
        | VOLUNTARIOS
        |--------------------------------------------------------------------------
        */

        $usuarios = User::query()
            ->where(
                'role',
                User::ROL_VOLUNTARIO
            )
            ->when(
                $buscarUsuarios !== '',
                function ($query) use ($buscarUsuarios) {
                    $query->where(function ($q) use ($buscarUsuarios) {
                        $q->where(
                            'name',
                            'like',
                            "%{$buscarUsuarios}%"
                        )
                        ->orWhere(
                            'email',
                            'like',
                            "%{$buscarUsuarios}%"
                        )
                        ->orWhere(
                            'telefono',
                            'like',
                            "%{$buscarUsuarios}%"
                        );
                    });
                }
            )
            ->latest()
            ->paginate(
                10,
                ['*'],
                'pagina_usuarios'
            )
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | ORGANIZACIONES
        |--------------------------------------------------------------------------
        */

        $organizaciones = User::query()
            ->where(
                'role',
                User::ROL_ORGANIZACION
            )
            ->when(
                $buscarOrganizaciones !== '',
                function ($query) use ($buscarOrganizaciones) {
                    $query->where(function ($q) use ($buscarOrganizaciones) {
                        $q->where(
                            'name',
                            'like',
                            "%{$buscarOrganizaciones}%"
                        )
                        ->orWhere(
                            'nombre_organizacion',
                            'like',
                            "%{$buscarOrganizaciones}%"
                        )
                        ->orWhere(
                            'email',
                            'like',
                            "%{$buscarOrganizaciones}%"
                        )
                        ->orWhere(
                            'ruc',
                            'like',
                            "%{$buscarOrganizaciones}%"
                        );
                    });
                }
            )
            ->when(
                $estadoOrganizacion === 'aprobada',
                function ($query) {
                    $query->where(
                        'organizacion_aprobada',
                        true
                    );
                }
            )
            ->when(
                $estadoOrganizacion === 'pendiente',
                function ($query) {
                    $query->where(
                        'organizacion_aprobada',
                        false
                    );
                }
            )
            ->latest()
            ->paginate(
                10,
                ['*'],
                'pagina_organizaciones'
            )
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | OPORTUNIDADES
        |--------------------------------------------------------------------------
        */

        $oportunidades = Oportunidad::query()
            ->when(
                $buscarOportunidades !== '',
                function ($query) use ($buscarOportunidades) {
                    $query->where(function ($q) use ($buscarOportunidades) {
                        $q->where(
                            'titulo',
                            'like',
                            "%{$buscarOportunidades}%"
                        )
                        ->orWhere(
                            'ubicacion',
                            'like',
                            "%{$buscarOportunidades}%"
                        )
                        ->orWhere(
                            'estado',
                            'like',
                            "%{$buscarOportunidades}%"
                        );
                    });
                }
            )
            ->latest()
            ->paginate(
                10,
                ['*'],
                'pagina_oportunidades'
            )
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | CATEGORÍAS
        |--------------------------------------------------------------------------
        */

        $categorias = Categoria::query()
            ->orderBy('nombre')
            ->paginate(
                10,
                ['*'],
                'pagina_categorias'
            )
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | ESTADÍSTICAS GENERALES
        |--------------------------------------------------------------------------
        |
        | Se conservan todas las claves que
        | utiliza la vista admin.index.
        |
        */

        $estadisticas = [
            'voluntarios' => User::where(
                'role',
                User::ROL_VOLUNTARIO
            )->count(),

            'organizaciones' => User::where(
                'role',
                User::ROL_ORGANIZACION
            )->count(),

            'organizaciones_aprobadas' => User::where(
                'role',
                User::ROL_ORGANIZACION
            )
                ->where(
                    'organizacion_aprobada',
                    true
                )
                ->count(),

            'organizaciones_pendientes' => User::where(
                'role',
                User::ROL_ORGANIZACION
            )
                ->where(
                    'organizacion_aprobada',
                    false
                )
                ->count(),

            'oportunidades' => Oportunidad::count(),

            'postulaciones_pendientes' => Postulacion::where(
                'estado',
                'pendiente'
            )->count(),

            'categorias' => Categoria::count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | GRÁFICOS INTERACTIVOS
        |--------------------------------------------------------------------------
        |
        | Datos mensuales para Chart.js.
        |
        | Se conservan los últimos 12 meses.
        |
        */

        $meses = collect(range(11, 0))
            ->map(function ($diferencia) {
                return now()
                    ->startOfMonth()
                    ->subMonths($diferencia);
            });

        $fechaInicio = $meses->first()->copy();

        /*
        |--------------------------------------------------------------------------
        | POSTULACIONES POR MES
        |--------------------------------------------------------------------------
        */

        $postulacionesMensuales = Postulacion::query()
            ->selectRaw(
                "DATE_FORMAT(created_at, '%Y-%m') AS periodo, COUNT(*) AS total"
            )
            ->where(
                'created_at',
                '>=',
                $fechaInicio
            )
            ->groupBy('periodo')
            ->pluck(
                'total',
                'periodo'
            );

        /*
        |--------------------------------------------------------------------------
        | VOLUNTARIOS POR MES
        |--------------------------------------------------------------------------
        */

        $voluntariosMensuales = User::query()
            ->selectRaw(
                "DATE_FORMAT(created_at, '%Y-%m') AS periodo, COUNT(*) AS total"
            )
            ->where(
                'role',
                User::ROL_VOLUNTARIO
            )
            ->where(
                'created_at',
                '>=',
                $fechaInicio
            )
            ->groupBy('periodo')
            ->pluck(
                'total',
                'periodo'
            );

        /*
        |--------------------------------------------------------------------------
        | OPORTUNIDADES POR MES
        |--------------------------------------------------------------------------
        */

        $oportunidadesMensuales = Oportunidad::query()
            ->selectRaw(
                "DATE_FORMAT(created_at, '%Y-%m') AS periodo, COUNT(*) AS total"
            )
            ->where(
                'created_at',
                '>=',
                $fechaInicio
            )
            ->groupBy('periodo')
            ->pluck(
                'total',
                'periodo'
            );

        /*
        |--------------------------------------------------------------------------
        | ESTADOS DE POSTULACIONES
        |--------------------------------------------------------------------------
        */

        $estadosPostulaciones = Postulacion::query()
            ->selectRaw(
                'estado, COUNT(*) AS total'
            )
            ->groupBy('estado')
            ->pluck(
                'total',
                'estado'
            );

        /*
        |--------------------------------------------------------------------------
        | DATOS PARA CHART.JS
        |--------------------------------------------------------------------------
        */

        $graficos = [
            'etiquetas' => $meses
                ->map(function ($mes) {
                    return $mes->format('m/Y');
                })
                ->values()
                ->all(),

            'postulaciones' => $meses
                ->map(function ($mes) use ($postulacionesMensuales) {
                    return (int) (
                        $postulacionesMensuales[
                            $mes->format('Y-m')
                        ] ?? 0
                    );
                })
                ->values()
                ->all(),

            'voluntarios' => $meses
                ->map(function ($mes) use ($voluntariosMensuales) {
                    return (int) (
                        $voluntariosMensuales[
                            $mes->format('Y-m')
                        ] ?? 0
                    );
                })
                ->values()
                ->all(),

            'oportunidades' => $meses
                ->map(function ($mes) use ($oportunidadesMensuales) {
                    return (int) (
                        $oportunidadesMensuales[
                            $mes->format('Y-m')
                        ] ?? 0
                    );
                })
                ->values()
                ->all(),

            'estados' => [
                (int) (
                    $estadosPostulaciones['pendiente']
                    ?? 0
                ),

                (int) (
                    $estadosPostulaciones['aceptado']
                    ?? 0
                ),

                (int) (
                    $estadosPostulaciones['rechazado']
                    ?? 0
                ),
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | ENVIAR DATOS AL DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.index',
            compact(
                'usuarios',
                'organizaciones',
                'oportunidades',
                'categorias',
                'estadisticas',
                'graficos',
                'buscarUsuarios',
                'buscarOrganizaciones',
                'buscarOportunidades',
                'estadoOrganizacion'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. MOSTRAR DETALLE DE USUARIO
    |--------------------------------------------------------------------------
    */

    public function showUser(User $user): View
    {
        $this->authorizeAdmin();

        return view(
            'admin.usuario-detalle',
            compact('user')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. ACTUALIZAR USUARIO
    |--------------------------------------------------------------------------
    |
    | No permite cambiar roles ni establecer
    | aprobaciones mediante este formulario.
    |
    | Solo actualiza nombre, email y teléfono.
    |
    */

    public function updateUser(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->authorizeAdmin();

        $request->merge([
            'name' => trim(
                (string) $request->input('name', '')
            ),
            'email' => mb_strtolower(
                trim(
                    (string) $request->input('email', '')
                )
            ),
        ]);

        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(
                    'users',
                    'email'
                )->ignore(
                    $user->getKey(),
                    $user->getKeyName()
                ),
            ],

            'telefono' => [
                'nullable',
                'string',
                'max:30',
            ],
        ]);

        /*
         * Se asignan únicamente los
         * tres campos autorizados.
         */
        $user->name = $datos['name'];

        $user->email = $datos['email'];

        $user->telefono = $datos['telefono'] ?? null;

        $user->save();

        return back()->with(
            'success',
            'Los datos del usuario fueron actualizados.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 5. APROBAR ORGANIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Protección adicional:
    |
    | Una organización no puede aprobarse
    | sin su registro asociado en la tabla
    | organizaciones.
    |
    | Se contemplan las cuentas antiguas
    | creadas antes de esta mejora.
    |
    | La creación de un registro faltante
    | y la aprobación se hacen juntas.
    |
    */

    public function approveOrganization(
        User $user
    ): RedirectResponse {
        $this->authorizeAdmin();

        $resultado = DB::transaction(
            function () use ($user) {

                /*
                 * Bloquear usuario durante
                 * la operación administrativa.
                 */
                $cuenta = User::query()
                    ->lockForUpdate()
                    ->findOrFail(
                        $user->getKey()
                    );

                /*
                 * Solo organizaciones.
                 */
                abort_unless(
                    $cuenta->esOrganizacion(),
                    404
                );

                /*
                 * Buscar registro relacionado.
                 */
                $organizacion = $cuenta
                    ->organizacion()
                    ->first();

                /*
                 * Compatibilidad con cuentas
                 * antiguas que todavía no tienen
                 * registro en organizaciones.
                 */
                if (!$organizacion) {

                    $nombre = trim(
                        (string) (
                            $cuenta->nombre_organizacion
                            ?? ''
                        )
                    );

                    /*
                     * No inventar el nombre
                     * de una organización.
                     *
                     * El administrador debe
                     * disponer de datos válidos.
                     */
                    if ($nombre === '') {
                        return 'sin_nombre';
                    }

                    /*
                     * La columna nombre de
                     * organizaciones permite
                     * como máximo 150 caracteres.
                     */
                    if (mb_strlen($nombre) > 150) {
                        return 'nombre_largo';
                    }

                    /*
                     * Crear solamente cuando
                     * todavía no existe.
                     */
                    $cuenta->organizacion()->create([
                        'nombre' => $nombre,

                        'descripcion' =>
                            $cuenta->descripcion_organizacion
                            ?? null,

                        'direccion' => null,
                    ]);
                }

                /*
                 * Evitar una escritura innecesaria
                 * si ya está aprobada.
                 */
                if (
                    (bool) $cuenta->organizacion_aprobada
                ) {
                    return 'ya_aprobada';
                }

                /*
                 * Aprobar únicamente después
                 * de comprobar la relación.
                 */
                $cuenta->organizacion_aprobada = true;

                $cuenta->save();

                return 'aprobada';
            },
            3
        );

        if ($resultado === 'sin_nombre') {
            return back()->with(
                'error',
                'No se puede aprobar esta organización '
                . 'porque no tiene un nombre registrado. '
                . 'Completa sus datos antes de aprobarla.'
            );
        }

        if ($resultado === 'nombre_largo') {
            return back()->with(
                'error',
                'No se puede aprobar esta organización '
                . 'porque su nombre supera los 150 caracteres.'
            );
        }

        if ($resultado === 'ya_aprobada') {
            return back()->with(
                'success',
                'Esta organización ya estaba aprobada.'
            );
        }

        return back()->with(
            'success',
            'Organización aprobada correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. ELIMINAR ORGANIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Solo permite eliminar cuentas de
    | organización sin registro relacionado.
    |
    | Se mantiene la restricción original
    | para evitar pérdidas de información.
    |
    */

    public function destroyOrganization(
        User $user
    ): RedirectResponse {
        $this->authorizeAdmin();

        $resultado = DB::transaction(
            function () use ($user) {

                $cuenta = User::query()
                    ->lockForUpdate()
                    ->findOrFail(
                        $user->getKey()
                    );

                abort_unless(
                    $cuenta->esOrganizacion(),
                    404
                );

                /*
                 * Proteger información
                 * relacionada.
                 */
                if (
                    $cuenta->organizacion()->exists()
                ) {
                    return false;
                }

                $cuenta->delete();

                return true;
            },
            3
        );

        if (!$resultado) {
            return back()->with(
                'error',
                'Esta organización tiene información '
                . 'relacionada. No puede eliminarse '
                . 'directamente.'
            );
        }

        return back()->with(
            'success',
            'Cuenta de organización eliminada.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 7. ELIMINAR VOLUNTARIO
    |--------------------------------------------------------------------------
    |
    | No permite eliminar voluntarios
    | que tengan postulaciones registradas.
    |
    */

    public function destroyUser(
        User $user
    ): RedirectResponse {
        $this->authorizeAdmin();

        $resultado = DB::transaction(
            function () use ($user) {

                $cuenta = User::query()
                    ->lockForUpdate()
                    ->findOrFail(
                        $user->getKey()
                    );

                abort_unless(
                    $cuenta->esVoluntario(),
                    404
                );

                /*
                 * Mantener la protección
                 * de postulaciones existentes.
                 */
                $tienePostulaciones = Postulacion::query()
                    ->where(
                        'user_id',
                        $cuenta->getKey()
                    )
                    ->exists();

                if ($tienePostulaciones) {
                    return false;
                }

                $cuenta->delete();

                return true;
            },
            3
        );

        if (!$resultado) {
            return back()->with(
                'error',
                'Este voluntario tiene postulaciones '
                . 'registradas. No puede eliminarse '
                . 'directamente.'
            );
        }

        return back()->with(
            'success',
            'Voluntario eliminado correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 8. CREAR CATEGORÍA
    |--------------------------------------------------------------------------
    */

    public function storeCategoria(
        Request $request
    ): RedirectResponse {
        $this->authorizeAdmin();

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique(
                    'categorias',
                    'nombre'
                ),
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $categoria = new Categoria();

        $categoria->nombre = trim(
            $datos['nombre']
        );

        $categoria->descripcion =
            $datos['descripcion'] ?? null;

        $categoria->save();

        return back()->with(
            'success',
            'Categoría creada correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 9. ACTUALIZAR CATEGORÍA
    |--------------------------------------------------------------------------
    */

    public function updateCategoria(
        Request $request,
        Categoria $categoria
    ): RedirectResponse {
        $this->authorizeAdmin();

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique(
                    'categorias',
                    'nombre'
                )->ignore(
                    $categoria->getKey(),
                    $categoria->getKeyName()
                ),
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $categoria->nombre = trim(
            $datos['nombre']
        );

        $categoria->descripcion =
            $datos['descripcion'] ?? null;

        $categoria->save();

        return back()->with(
            'success',
            'Categoría actualizada correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 10. ELIMINAR CATEGORÍA
    |--------------------------------------------------------------------------
    |
    | Se evita eliminar categorías
    | utilizadas por oportunidades.
    |
    */

    public function destroyCategoria(
        Categoria $categoria
    ): RedirectResponse {
        $this->authorizeAdmin();

        $tieneOportunidades = Oportunidad::query()
            ->where(
                'id_categoria',
                $categoria->getKey()
            )
            ->exists();

        if ($tieneOportunidades) {
            return back()->with(
                'error',
                'No puedes eliminar una categoría '
                . 'utilizada por oportunidades.'
            );
        }

        $categoria->delete();

        return back()->with(
            'success',
            'Categoría eliminada correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 11. SUPERVISAR OPORTUNIDADES
    |--------------------------------------------------------------------------
    |
    | El administrador puede cambiar
    | el estado de las convocatorias.
    |
    | No se eliminan postulaciones,
    | asistencias ni certificados.
    |
    */

    public function cambiarEstadoOportunidad(
        Request $request,
        Oportunidad $oportunidad
    ): RedirectResponse {
        $this->authorizeAdmin();

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in([
                    'disponible',
                    'cerrada',
                ]),
            ],
        ]);

        /*
         * Guardar cambios de manera segura.
         */
        DB::transaction(
            function () use (
                $oportunidad,
                $datos
            ) {
                $registro = Oportunidad::query()
                    ->lockForUpdate()
                    ->findOrFail(
                        $oportunidad->getKey()
                    );

                if (
                    $registro->estado
                    === $datos['estado']
                ) {
                    return;
                }

                $registro->estado = $datos['estado'];

                $registro->save();
            },
            3
        );

        return back()->with(
            'success',
            'Estado de la oportunidad actualizado.'
        );
    }
}
