<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use App\Models\Postulacion;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AUTORIZACIÓN DE ORGANIZACIONES
    |--------------------------------------------------------------------------
    |
    | Solo organizaciones aprobadas pueden
    | registrar asistencias y emitir certificados.
    |
    */

    private function autorizarOrganizacion(): void
    {
        $usuario = auth()->user();

        abort_unless(
            $usuario !== null
                && $usuario->esOrganizacionAprobada(),
            403,
            'No tienes permisos para gestionar asistencias.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR PROPIEDAD DE POSTULACIÓN
    |--------------------------------------------------------------------------
    |
    | Impide gestionar participantes
    | de otras organizaciones.
    |
    */

    private function verificarPropiedad(
        Postulacion $postulacion
    ): void {
        $this->autorizarOrganizacion();

        $pertenece = $postulacion
            ->oportunidad()
            ->whereHas(
                'organizacion',
                function ($query) {
                    $query->where(
                        'user_id',
                        auth()->id()
                    );
                }
            )
            ->exists();

        abort_unless(
            $pertenece,
            403,
            'No puedes modificar participaciones de otra organización.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | OBTENER OPORTUNIDAD PROPIA BLOQUEADA
    |--------------------------------------------------------------------------
    |
    | Se ejecuta dentro de una transacción.
    |
    | Mantiene el mismo orden de bloqueo:
    |
    | 1. Oportunidad.
    | 2. Postulación.
    |
    */

    private function oportunidadPropiaBloqueada(
        int $oportunidadId
    ): Oportunidad {
        $this->autorizarOrganizacion();

        return Oportunidad::query()
            ->whereHas(
                'organizacion',
                function ($query) {
                    $query->where(
                        'user_id',
                        auth()->id()
                    );
                }
            )
            ->whereKey($oportunidadId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALIZAR HORAS
    |--------------------------------------------------------------------------
    |
    | Formatos admitidos:
    |
    | 09:00
    | 09:00:00
    |
    | Se devuelve siempre H:i:s.
    |
    | No se permite interpretar como válida
    | una hora mal formada.
    |
    */

    private function normalizarHora($valor): ?string
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        $hora = trim((string) $valor);

        if (!preg_match(
            '/^\d{2}:\d{2}(?::\d{2})?$/',
            $hora
        )) {
            return null;
        }

        if (strlen($hora) === 5) {
            $hora .= ':00';
        }

        [$horas, $minutos, $segundos] =
            array_map('intval', explode(':', $hora));

        if (
            $horas > 23
            || $minutos > 59
            || $segundos > 59
        ) {
            return null;
        }

        return sprintf(
            '%02d:%02d:%02d',
            $horas,
            $minutos,
            $segundos
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FECHA Y HORA DE FINALIZACIÓN
    |--------------------------------------------------------------------------
    |
    | El sistema utiliza la zona horaria
    | configurada en config/app.php.
    |
    */

    private function fechaFinalizacion(
        Oportunidad $oportunidad
    ): ?Carbon {
        if (empty($oportunidad->fecha)) {
            return null;
        }

        $horaFin = $this->normalizarHora(
            $oportunidad->hora_fin
        );

        if ($horaFin === null) {
            return null;
        }

        try {
            $fecha = Carbon::parse(
                $oportunidad->fecha
            )->format('Y-m-d');

            return Carbon::createFromFormat(
                '!Y-m-d H:i:s',
                $fecha . ' ' . $horaFin,
                config('app.timezone')
            );
        } catch (\Throwable $e) {
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR FINALIZACIÓN DE ACTIVIDAD
    |--------------------------------------------------------------------------
    */

    private function actividadFinalizada(
        Postulacion $postulacion
    ): bool {
        $oportunidad = $postulacion->oportunidad;

        if (!$oportunidad) {
            return false;
        }

        $finalizacion = $this->fechaFinalizacion(
            $oportunidad
        );

        if (!$finalizacion) {
            return false;
        }

        return now()->greaterThanOrEqualTo(
            $finalizacion
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULAR DURACIÓN PROGRAMADA
    |--------------------------------------------------------------------------
    |
    | Se valida que la hora de finalización
    | sea posterior a la hora inicial.
    |
    | Se mantienen actividades que comienzan
    | y terminan durante el mismo día,
    | como en el formulario actual.
    |
    */

    private function duracionProgramada(
        Oportunidad $oportunidad
    ): float {
        $inicio = $this->normalizarHora(
            $oportunidad->hora_inicio
        );

        $fin = $this->normalizarHora(
            $oportunidad->hora_fin
        );

        if ($inicio === null || $fin === null) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'La actividad no tiene un horario válido.',
            ]);
        }

        try {
            /*
             * Convertir ambas horas a segundos
             * transcurridos desde medianoche.
             */
            [$hi, $mi, $si] = array_map(
                'intval',
                explode(':', $inicio)
            );

            [$hf, $mf, $sf] = array_map(
                'intval',
                explode(':', $fin)
            );

            $segundosInicio =
                ($hi * 3600)
                + ($mi * 60)
                + $si;

            $segundosFin =
                ($hf * 3600)
                + ($mf * 60)
                + $sf;

            $duracionSegundos =
                $segundosFin - $segundosInicio;

            if ($duracionSegundos <= 0) {
                throw ValidationException::withMessages([
                    'horas_validadas' =>
                        'La hora final debe ser posterior '
                        . 'a la hora inicial.',
                ]);
            }

            return $duracionSegundos / 3600;
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'No fue posible calcular la duración '
                    . 'de la actividad.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PANEL DE ASISTENCIAS
    |--------------------------------------------------------------------------
    |
    | Se conservan las variables:
    |
    | $postulaciones
    | $estadisticas
    | $buscar
    |
    */

    public function index(Request $request): View
    {
        $this->autorizarOrganizacion();

        $datos = $request->validate([
            'buscar' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $buscar = trim(
            (string) ($datos['buscar'] ?? '')
        );

        /*
         * Solo participaciones aceptadas
         * de oportunidades propias.
         */
        $base = Postulacion::query()
            ->whereHas(
                'oportunidad.organizacion',
                function ($query) {
                    $query->where(
                        'user_id',
                        auth()->id()
                    );
                }
            )
            ->where(
                'estado',
                'aceptado'
            );

        /*
         * Listado con buscador.
         */
        $postulaciones = (clone $base)
            ->with([
                'voluntario',
                'oportunidad',
            ])
            ->when(
                $buscar !== '',
                function ($query) use ($buscar) {
                    $query->where(
                        function ($q) use ($buscar) {
                            $q->whereHas(
                                'voluntario',
                                function ($v) use ($buscar) {
                                    $v->where(
                                        'name',
                                        'like',
                                        "%{$buscar}%"
                                    )->orWhere(
                                        'email',
                                        'like',
                                        "%{$buscar}%"
                                    );
                                }
                            )->orWhereHas(
                                'oportunidad',
                                function ($o) use ($buscar) {
                                    $o->where(
                                        'titulo',
                                        'like',
                                        "%{$buscar}%"
                                    );
                                }
                            );
                        }
                    );
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
         * Estadísticas sin aplicar el buscador.
         */
        $estadisticas = [
            'aceptados' => (clone $base)
                ->count(),

            'asistieron' => (clone $base)
                ->where('asistio', true)
                ->count(),

            'horas' => (clone $base)
                ->where('asistio', true)
                ->sum('horas_validadas'),

            'certificados' => (clone $base)
                ->whereNotNull('certificado_codigo')
                ->whereNotNull('certificado_emitido_at')
                ->count(),
        ];

        return view(
            'organizacion.asistencia',
            compact(
                'postulaciones',
                'estadisticas',
                'buscar'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTRAR ASISTENCIA Y HORAS
    |--------------------------------------------------------------------------
    |
    | Solo una organización propietaria
    | puede registrar asistencia.
    |
    | No se permite registrar asistencia
    | antes de finalizar la actividad.
    |
    */

    public function registrar(
        Request $request,
        Postulacion $postulacion
    ): RedirectResponse {
        $this->verificarPropiedad(
            $postulacion
        );

        /*
        |--------------------------------------------------------------------------
        | VALIDAR DATOS
        |--------------------------------------------------------------------------
        */

        $datos = $request->validate([
            'asistio' => [
                'required',
                'boolean',
            ],

            'horas_validadas' => [
                'required',
                'integer',
                'min:0',
                'max:24',
            ],
        ], [
            'asistio.required' =>
                'Debes indicar si el voluntario asistió.',

            'horas_validadas.required' =>
                'Debes ingresar las horas verificadas.',

            'horas_validadas.integer' =>
                'Las horas deben ser un número entero.',

            'horas_validadas.max' =>
                'No puedes registrar más de 24 horas.',
        ]);

        $asistio = (bool) $datos['asistio'];

        $horas = (int) $datos['horas_validadas'];

        /*
         * Consistencia de asistencia y horas.
         */
        if (!$asistio && $horas !== 0) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'Una persona que no asistió '
                    . 'no puede tener horas verificadas.',
            ]);
        }

        if ($asistio && $horas === 0) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'Debes ingresar las horas de participación.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | TRANSACCIÓN
        |--------------------------------------------------------------------------
        */

        DB::transaction(
            function () use (
                $postulacion,
                $asistio,
                $horas
            ) {
                /*
                 * Bloquear la oportunidad propia.
                 */
                $oportunidad =
                    $this->oportunidadPropiaBloqueada(
                        (int) $postulacion->oportunidad_id
                    );

                /*
                 * Bloquear la postulación.
                 */
                $registro = Postulacion::query()
                    ->whereKey(
                        $postulacion->getKey()
                    )
                    ->where(
                        'oportunidad_id',
                        $oportunidad->getKey()
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                $registro->setRelation(
                    'oportunidad',
                    $oportunidad
                );

                /*
                 * Debe seguir aceptada.
                 */
                if ($registro->estado !== 'aceptado') {
                    throw ValidationException::withMessages([
                        'asistio' =>
                            'Solo puedes registrar asistencia '
                            . 'de voluntarios aceptados.',
                    ]);
                }

                /*
                 * La actividad debe haber terminado.
                 */
                if (!$this->actividadFinalizada(
                    $registro
                )) {
                    throw ValidationException::withMessages([
                        'asistio' =>
                            'La asistencia solo puede registrarse '
                            . 'cuando haya finalizado la actividad.',
                    ]);
                }

                /*
                 * No alterar certificados emitidos
                 * ni registros parcialmente emitidos.
                 */
                if (
                    $registro->certificado_codigo !== null
                    || $registro->certificado_emitido_at !== null
                ) {
                    throw ValidationException::withMessages([
                        'asistio' =>
                            'La participación ya tiene datos '
                            . 'de un certificado emitido.',
                    ]);
                }

                /*
                 * Comprobar duración programada.
                 *
                 * Se mantiene la política actual
                 * de aceptar horas enteras y
                 * redondear hacia arriba la
                 * duración al compararla.
                 */
                $duracion = $this->duracionProgramada(
                    $oportunidad
                );

                if ($horas > ceil($duracion)) {
                    throw ValidationException::withMessages([
                        'horas_validadas' =>
                            'Las horas exceden la duración '
                            . 'programada de la actividad.',
                    ]);
                }

                /*
                 * Guardar asistencia.
                 */
                $registro->asistio = $asistio;

                $registro->horas_validadas =
                    $asistio ? $horas : 0;

                $registro->save();
            },
            3
        );

        return back()->with(
            'success',
            'Asistencia y horas guardadas correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EMITIR CERTIFICADO
    |--------------------------------------------------------------------------
    |
    | Solo para participantes:
    |
    | - Aceptados.
    | - Con asistencia registrada.
    | - Con horas mayores a cero.
    | - De actividades finalizadas.
    |
    | Una segunda solicitud no genera
    | otro código si ya hay certificado.
    |
    */

    public function emitir(
        Postulacion $postulacion
    ): RedirectResponse {
        $this->verificarPropiedad(
            $postulacion
        );

        DB::transaction(
            function () use ($postulacion) {

                $oportunidad =
                    $this->oportunidadPropiaBloqueada(
                        (int) $postulacion->oportunidad_id
                    );

                $registro = Postulacion::query()
                    ->whereKey(
                        $postulacion->getKey()
                    )
                    ->where(
                        'oportunidad_id',
                        $oportunidad->getKey()
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                $registro->setRelation(
                    'oportunidad',
                    $oportunidad
                );

                /*
                 * No emitir antes de finalizar.
                 */
                if (!$this->actividadFinalizada(
                    $registro
                )) {
                    throw ValidationException::withMessages([
                        'certificado' =>
                            'No puedes emitir certificados '
                            . 'antes de que finalice la actividad.',
                    ]);
                }

                /*
                 * Verificar participación.
                 */
                if (
                    $registro->estado !== 'aceptado'
                    || !(bool) $registro->asistio
                    || (float) $registro->horas_validadas <= 0
                ) {
                    throw ValidationException::withMessages([
                        'certificado' =>
                            'Primero debes validar la asistencia '
                            . 'y las horas de participación.',
                    ]);
                }

                /*
                 * Certificado ya emitido.
                 *
                 * Evita duplicar el código.
                 */
                if (
                    $registro->certificado_codigo !== null
                    && $registro->certificado_emitido_at !== null
                ) {
                    return;
                }

                /*
                 * Proteger registros incompletos.
                 */
                if (
                    $registro->certificado_codigo !== null
                    || $registro->certificado_emitido_at !== null
                ) {
                    throw ValidationException::withMessages([
                        'certificado' =>
                            'El registro tiene información '
                            . 'de certificado incompleta. '
                            . 'Requiere revisión administrativa.',
                    ]);
                }

                /*
                 * Código público de verificación.
                 */
                $registro->certificado_codigo =
                    (string) Str::uuid();

                $registro->certificado_emitido_at = now();

                $registro->save();
            },
            3
        );

        return back()->with(
            'success',
            'Certificado emitido correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CONSULTAR CERTIFICADO PRIVADO
    |--------------------------------------------------------------------------
    |
    | Acceso permitido para:
    |
    | - Voluntario propietario.
    | - Administrador.
    | - Organización propietaria aprobada.
    |
    */

    public function certificado(
        Postulacion $postulacion
    ): View {
        abort_unless(
            auth()->check(),
            401,
            'Debes iniciar sesión para ver este certificado.'
        );

        $postulacion->load([
            'voluntario',
            'oportunidad.organizacion',
        ]);

        $usuario = auth()->user();

        /*
         * Voluntario propietario.
         */
        $esVoluntario =
            $usuario->esVoluntario()
            && (int) $postulacion->user_id
                === (int) $usuario->getKey();

        /*
         * Administrador.
         */
        $esAdministrador = $usuario->esAdmin();

        /*
         * Organización propietaria aprobada.
         */
        $esOrganizacion =
            $usuario->esOrganizacionAprobada()
            && (int) (
                $postulacion->oportunidad
                    ?->organizacion
                    ?->user_id ?? 0
            ) === (int) $usuario->getKey();

        abort_unless(
            $esVoluntario
                || $esAdministrador
                || $esOrganizacion,
            403,
            'No tienes autorización para consultar este certificado.'
        );

        /*
         * Mostrar únicamente certificados
         * emitidos y válidos.
         *
         * Se conserva el método existente
         * del modelo Postulacion.
         */
        abort_unless(
            $postulacion->tieneCertificado(),
            404,
            'Este certificado todavía no está disponible.'
        );

        return view(
            'certificados.mostrar',
            compact('postulacion')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFICACIÓN PÚBLICA DEL CERTIFICADO
    |--------------------------------------------------------------------------
    |
    | Se consulta usando el código UUID.
    |
    | Solo se envían a la vista:
    |
    | - codigo
    | - valido
    |
    | No se exponen aquí datos personales.
    |
    */

    public function verificar(
        string $codigo
    ): View {
        abort_unless(
            Str::isUuid($codigo),
            404,
            'El código del certificado no es válido.'
        );

        $postulacion = Postulacion::query()
            ->where(
                'certificado_codigo',
                $codigo
            )
            ->first();

        $valido =
            $postulacion !== null
            && $postulacion->tieneCertificado();

        return view(
            'certificados.verificar',
            compact(
                'codigo',
                'valido'
            )
        );
    }
}
