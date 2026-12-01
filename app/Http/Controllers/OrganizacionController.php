<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Notifications\PostulacionEstadoActualizado;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrganizacionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. AUTORIZACIÓN DE ORGANIZACIONES
    |--------------------------------------------------------------------------
    |
    | Solo una organización aprobada puede
    | utilizar las funciones administrativas
    | de este controlador.
    |
    | Se mantiene esta validación incluso
    | si las rutas ya utilizan middleware.
    |
    */

    private function autorizar(): void
    {
        $usuario = auth()->user();

        abort_unless(
            $usuario !== null
            && $usuario->esOrganizacionAprobada(),
            403,
            'No tienes permisos para gestionar esta organización.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. OPORTUNIDADES DE LA ORGANIZACIÓN ACTUAL
    |--------------------------------------------------------------------------
    |
    | Todas las consultas deben quedar
    | restringidas al usuario autenticado.
    |
    | Evita consultar oportunidades
    | pertenecientes a otra organización.
    |
    */

    private function oportunidadesPropias(): Builder
    {
        $this->autorizar();

        $usuarioId = auth()->id();

        return Oportunidad::query()
            ->whereHas(
                'organizacion',
                function (Builder $query) use ($usuarioId) {
                    $query->where('user_id', $usuarioId);
                }
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. OBTENER UNA OPORTUNIDAD PROPIA
    |--------------------------------------------------------------------------
    |
    | Si el identificador pertenece a otra
    | organización, devuelve un error 404.
    |
    */

    private function oportunidadPropia(int $id): Oportunidad
    {
        return $this->oportunidadesPropias()
            ->findOrFail($id);
    }

    /*
    |--------------------------------------------------------------------------
    | 4. DASHBOARD DE ORGANIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Se conservan:
    |
    | - $convocatorias
    | - $estadisticas
    | - $buscar
    | - $estado
    |
    | También se conservan las relaciones
    | necesarias para la vista existente.
    |
    */

    public function index(Request $request): View
    {
        $this->autorizar();

        $datos = $request->validate([
            'buscar' => [
                'nullable',
                'string',
                'max:150',
            ],

            'estado' => [
                'nullable',
                Rule::in([
                    'todas',
                    'disponible',
                    'cerrada',
                ]),
            ],
        ]);

        $buscar = trim(
            (string) ($datos['buscar'] ?? '')
        );

        $estado = $datos['estado'] ?? 'todas';

        /*
         * Consulta de oportunidades propias.
         */
        $base = $this->oportunidadesPropias();

        /*
         * Listado con filtros y relaciones.
         */
        $convocatorias = (clone $base)
            ->with([
                'categoria',
                'postulaciones.voluntario',
            ])
            ->when(
                $buscar !== '',
                function ($query) use ($buscar) {
                    $query->where(
                        function ($q) use ($buscar) {
                            $q->where(
                                'titulo',
                                'like',
                                "%{$buscar}%"
                            )->orWhere(
                                'ubicacion',
                                'like',
                                "%{$buscar}%"
                            );
                        }
                    );
                }
            )
            ->when(
                in_array(
                    $estado,
                    ['disponible', 'cerrada'],
                    true
                ),
                function ($query) use ($estado) {
                    $query->where(
                        'estado',
                        $estado
                    );
                }
            )
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();

        /*
         * Postulaciones relacionadas exclusivamente
         * con oportunidades propias.
         */
        $usuarioId = auth()->id();

        $postulacionesBase = Postulacion::query()
            ->whereHas(
                'oportunidad.organizacion',
                function (Builder $query) use ($usuarioId) {
                    $query->where('user_id', $usuarioId);
                }
            );

        /*
         * Estadísticas generales.
         *
         * No dependen de los filtros aplicados
         * al listado de oportunidades.
         */
        $estadisticas = [
            'oportunidades' => (clone $base)
                ->count(),

            'disponibles' => (clone $base)
                ->where('estado', 'disponible')
                ->count(),

            'postulaciones' => (clone $postulacionesBase)
                ->count(),

            'pendientes' => (clone $postulacionesBase)
                ->where('estado', 'pendiente')
                ->count(),

            'aceptadas' => (clone $postulacionesBase)
                ->where('estado', 'aceptado')
                ->count(),
        ];

        return view(
            'organizacion.panel',
            compact(
                'convocatorias',
                'estadisticas',
                'buscar',
                'estado'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 5. ACTUALIZAR OPORTUNIDAD
    |--------------------------------------------------------------------------
    |
    | Solo el propietario puede modificarla.
    |
    | No se permiten menos cupos que
    | voluntarios ya aceptados.
    |
    */

    public function actualizar(
        Request $request,
        int $id
    ): RedirectResponse {
        $this->autorizar();

        $datos = $request->validate([
            'titulo' => [
                'required',
                'string',
                'max:150',
            ],

            'descripcion' => [
                'required',
                'string',
            ],

            'ubicacion' => [
                'required',
                'string',
                'max:150',
            ],

            'fecha' => [
                'required',
                'date',
            ],

            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],

            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
            ],

            'cupos' => [
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'titulo.required' =>
                'Debes ingresar el título.',

            'descripcion.required' =>
                'Debes ingresar una descripción.',

            'ubicacion.required' =>
                'Debes ingresar la ubicación.',

            'fecha.required' =>
                'Debes seleccionar una fecha.',

            'hora_fin.after' =>
                'La hora de fin debe ser posterior a la hora de inicio.',

            'cupos.min' =>
                'La convocatoria debe tener al menos un cupo.',
        ]);

        DB::transaction(
            function () use ($id, $datos) {

                /*
                 * Bloquear oportunidad propia.
                 *
                 * Coordina los cambios de cupos
                 * con la aceptación de voluntarios.
                 */
                $oportunidad = $this->oportunidadesPropias()
                    ->lockForUpdate()
                    ->findOrFail($id);

                /*
                 * Obtener voluntarios aceptados.
                 */
                $aceptados = $oportunidad
                    ->postulaciones()
                    ->where('estado', 'aceptado')
                    ->count();

                /*
                 * Nunca reducir los cupos por
                 * debajo del número de aceptados.
                 */
                if (
                    (int) $datos['cupos']
                    < $aceptados
                ) {
                    throw ValidationException::withMessages([
                        'cupos' =>
                            'No puedes establecer menos cupos '
                            . 'que los voluntarios ya aceptados.',
                    ]);
                }

                /*
                 * Actualizar solamente los
                 * atributos validados.
                 */
                $oportunidad->update($datos);
            },
            3
        );

        return back()->with(
            'success',
            'Oportunidad actualizada correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. CERRAR O REABRIR CONVOCATORIA
    |--------------------------------------------------------------------------
    |
    | Se conserva la posibilidad de
    | cerrar y reabrir oportunidades.
    |
    */

    public function cambiarEstado(
        Request $request,
        int $id
    ): RedirectResponse {
        $this->autorizar();

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in([
                    'disponible',
                    'cerrada',
                ]),
            ],
        ]);

        DB::transaction(
            function () use ($id, $datos) {

                /*
                 * Consultar exclusivamente
                 * una oportunidad propia.
                 */
                $oportunidad = $this->oportunidadesPropias()
                    ->lockForUpdate()
                    ->findOrFail($id);

                /*
                 * Evitar escrituras innecesarias.
                 */
                if (
                    $oportunidad->estado
                    === $datos['estado']
                ) {
                    return;
                }

                $oportunidad->estado = $datos['estado'];

                $oportunidad->save();
            },
            3
        );

        return back()->with(
            'success',
            $datos['estado'] === 'disponible'
                ? 'La convocatoria fue reabierta correctamente.'
                : 'La convocatoria fue cerrada correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 7. ACEPTAR O RECHAZAR POSTULACIÓN
    |--------------------------------------------------------------------------
    |
    | Protección:
    |
    | - Solo la organización propietaria.
    | - Solo estados permitidos.
    | - No duplicar decisiones.
    | - No superar los cupos.
    | - No cambiar certificados emitidos.
    | - No alterar asistencias verificadas.
    | - Notificación después del commit.
    |
    */

    public function decidirPostulacion(
        Request $request,
        int $id
    ): RedirectResponse {
        $this->autorizar();

        /*
        |--------------------------------------------------------------------------
        | VALIDAR ESTADO SOLICITADO
        |--------------------------------------------------------------------------
        */

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in([
                    'aceptado',
                    'rechazado',
                ]),
            ],
        ]);

        $estadoSolicitado = $datos['estado'];

        /*
        |--------------------------------------------------------------------------
        | TRANSACCIÓN
        |--------------------------------------------------------------------------
        */

        $resultado = DB::transaction(
            function () use (
                $id,
                $estadoSolicitado
            ) {

                /*
                |--------------------------------------------------------------------------
                | A. LOCALIZAR POSTULACIÓN PROPIA
                |--------------------------------------------------------------------------
                |
                | Comprobamos la propiedad antes
                | de modificar cualquier registro.
                |
                */

                $referencia = Postulacion::query()
                    ->whereHas(
                        'oportunidad.organizacion',
                        function (Builder $query) {
                            $query->where(
                                'user_id',
                                auth()->id()
                            );
                        }
                    )
                    ->findOrFail($id);

                /*
                |--------------------------------------------------------------------------
                | B. BLOQUEAR LA OPORTUNIDAD
                |--------------------------------------------------------------------------
                |
                | Todas las aceptaciones de esta
                | convocatoria bloquean primero
                | la misma fila de oportunidad.
                |
                */

                $oportunidad = $this->oportunidadesPropias()
                    ->lockForUpdate()
                    ->findOrFail(
                        (int) $referencia->oportunidad_id
                    );

                /*
                |--------------------------------------------------------------------------
                | C. BLOQUEAR LA POSTULACIÓN
                |--------------------------------------------------------------------------
                */

                $postulacion = Postulacion::query()
                    ->with('voluntario')
                    ->whereKey($id)
                    ->where(
                        'oportunidad_id',
                        $oportunidad->getKey()
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | D. EVITAR CAMBIOS DUPLICADOS
                |--------------------------------------------------------------------------
                */

                if (
                    $postulacion->estado
                    === $estadoSolicitado
                ) {
                    return false;
                }

                /*
                |--------------------------------------------------------------------------
                | E. PROTEGER CERTIFICADOS
                |--------------------------------------------------------------------------
                |
                | No puede cambiarse una decisión
                | que ya tenga certificado emitido.
                |
                */

                if (
                    !empty(
                        $postulacion->certificado_codigo
                    )
                ) {
                    throw ValidationException::withMessages([
                        'estado' =>
                            'No puedes cambiar el estado '
                            . 'de una postulación que ya '
                            . 'tiene un certificado emitido.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | F. PROTEGER ASISTENCIAS REGISTRADAS
                |--------------------------------------------------------------------------
                |
                | Si la organización ya confirmó
                | una asistencia o validó horas,
                | no puede cambiar posteriormente
                | la decisión de esa postulación.
                |
                | Esto evita inconsistencias en
                | los reportes de impacto social.
                |
                */

                if (
                    (bool) $postulacion->asistio
                    || (float) (
                        $postulacion->horas_validadas ?? 0
                    ) > 0
                ) {
                    throw ValidationException::withMessages([
                        'estado' =>
                            'No puedes cambiar la decisión '
                            . 'de una postulación que ya '
                            . 'tiene asistencia registrada '
                            . 'u horas validadas.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | G. VALIDACIONES PARA ACEPTAR
                |--------------------------------------------------------------------------
                */

                if (
                    $estadoSolicitado === 'aceptado'
                ) {

                    /*
                     * No aceptar si está cerrada.
                     */
                    if (
                        $oportunidad->estado
                        !== 'disponible'
                    ) {
                        throw ValidationException::withMessages([
                            'estado' =>
                                'No puedes aceptar voluntarios '
                                . 'porque esta convocatoria '
                                . 'está cerrada.',
                        ]);
                    }

                    /*
                     * Contar los aceptados dentro
                     * de la transacción.
                     */
                    $aceptados = Postulacion::query()
                        ->where(
                            'oportunidad_id',
                            $oportunidad->getKey()
                        )
                        ->where(
                            'estado',
                            'aceptado'
                        )
                        ->count();

                    /*
                     * Impedir superar los cupos.
                     */
                    if (
                        $aceptados
                        >= (int) $oportunidad->cupos
                    ) {
                        throw ValidationException::withMessages([
                            'estado' =>
                                'No quedan cupos disponibles '
                                . 'para esta convocatoria.',
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | H. GUARDAR DECISIÓN
                |--------------------------------------------------------------------------
                */

                $postulacion->estado = $estadoSolicitado;

                $postulacion->save();

                /*
                |--------------------------------------------------------------------------
                | I. NOTIFICAR AL VOLUNTARIO
                |--------------------------------------------------------------------------
                |
                | Se conserva la clase existente:
                |
                | PostulacionEstadoActualizado
                |
                | El constructor recibe:
                |
                | - Estado nuevo
                | - Título de la oportunidad
                |
                */

                $voluntario = $postulacion->voluntario;

                if ($voluntario) {

                    $titulo = $oportunidad->titulo;

                    $nuevoEstado = $estadoSolicitado;

                    /*
                     * Notificar únicamente después
                     * de guardar los cambios.
                     */
                    DB::afterCommit(
                        function () use (
                            $voluntario,
                            $titulo,
                            $nuevoEstado
                        ) {
                            $voluntario->notify(
                                new PostulacionEstadoActualizado(
                                    $nuevoEstado,
                                    $titulo
                                )
                            );
                        }
                    );
                }

                return true;
            },
            3
        );

        /*
        |--------------------------------------------------------------------------
        | RESPUESTA
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            $resultado
                ? (
                    $estadoSolicitado === 'aceptado'
                        ? 'Voluntario aceptado correctamente. '
                            . 'Se ha generado la notificación correspondiente.'
                        : 'Postulación rechazada correctamente. '
                            . 'Se ha generado la notificación correspondiente.'
                )
                : 'Esta postulación ya tenía el estado seleccionado.'
        );
    }
}
