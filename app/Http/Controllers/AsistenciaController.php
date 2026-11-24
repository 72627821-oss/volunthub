<?php

namespace App\Http\Controllers;

use App\Models\Postulacion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    private function autorizarOrganizacion(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'organizacion'
            && auth()->user()->organizacion_aprobada,
            403
        );
    }

    private function verificarPropiedad(
        Postulacion $postulacion
    ): void {
        $this->autorizarOrganizacion();

        $pertenece = $postulacion->oportunidad()
            ->whereHas('organizacion', function ($query) {
                $query->where(
                    'user_id',
                    auth()->id()
                );
            })
            ->exists();

        abort_unless(
            $pertenece,
            403,
            'No puedes modificar participaciones de otra organización.'
        );
    }

    private function actividadFinalizada(
        Postulacion $postulacion
    ): bool {
        $oportunidad = $postulacion->oportunidad;

        if (
            !$oportunidad
            || !$oportunidad->fecha
            || !$oportunidad->hora_fin
        ) {
            return false;
        }

        $fecha = Carbon::parse(
            $oportunidad->fecha
        )->format('Y-m-d');

        $hora = substr(
            (string) $oportunidad->hora_fin,
            0,
            8
        );

        $finalizacion = Carbon::parse(
            $fecha . ' ' . $hora,
            config('app.timezone')
        );

        return now()->greaterThanOrEqualTo(
            $finalizacion
        );
    }

    public function index(Request $request): View
    {
        $this->autorizarOrganizacion();

        $datos = $request->validate([
            'buscar' => [
                'nullable',
                'string',
                'max:100'
            ]
        ]);

        $buscar = trim($datos['buscar'] ?? '');

        $base = Postulacion::whereHas(
            'oportunidad.organizacion',
            function ($query) {
                $query->where(
                    'user_id',
                    auth()->id()
                );
            }
        )->where('estado', 'aceptado');

        $postulaciones = (clone $base)
            ->with([
                'voluntario',
                'oportunidad'
            ])
            ->when(
                $buscar !== '',
                function ($query) use ($buscar) {

                    $query->where(function ($q) use ($buscar) {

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
                        );

                        $q->orWhereHas(
                            'oportunidad',
                            function ($o) use ($buscar) {
                                $o->where(
                                    'titulo',
                                    'like',
                                    "%{$buscar}%"
                                );
                            }
                        );
                    });
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $estadisticas = [
            'aceptados' => (clone $base)->count(),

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

    public function registrar(
        Request $request,
        Postulacion $postulacion
    ): RedirectResponse {
        $this->verificarPropiedad($postulacion);

        $datos = $request->validate([
            'asistio' => [
                'required',
                'boolean'
            ],
            'horas_validadas' => [
                'required',
                'integer',
                'min:0',
                'max:24'
            ]
        ]);

        $postulacion->load('oportunidad');

        if (!$this->actividadFinalizada($postulacion)) {
            throw ValidationException::withMessages([
                'asistio' =>
                    'La asistencia solo puede registrarse ' .
                    'cuando haya finalizado la actividad.'
            ]);
        }

        $asistio = (bool) $datos['asistio'];
        $horas = (int) $datos['horas_validadas'];

        if (!$asistio && $horas !== 0) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'Una persona que no asistió no puede tener horas verificadas.'
            ]);
        }

        if ($asistio && $horas === 0) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'Debes ingresar las horas de participación.'
            ]);
        }

        $oportunidad = $postulacion->oportunidad;

        $inicio = strtotime(
            (string) $oportunidad->hora_inicio
        );

        $fin = strtotime(
            (string) $oportunidad->hora_fin
        );

        if (
            $inicio === false
            || $fin === false
            || $fin <= $inicio
        ) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'El horario de la actividad no es válido.'
            ]);
        }

        $duracion = ($fin - $inicio) / 3600;

        if ($horas > ceil($duracion)) {
            throw ValidationException::withMessages([
                'horas_validadas' =>
                    'Las horas exceden la duración programada.'
            ]);
        }

        DB::transaction(function () use (
            $postulacion,
            $asistio,
            $horas
        ) {
            $registro = Postulacion::whereKey(
                $postulacion->getKey()
            )
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $registro->estado === 'aceptado',
                422
            );

            if (
                $registro->certificado_codigo !== null
            ) {
                throw ValidationException::withMessages([
                    'asistio' =>
                        'La participación ya tiene un certificado emitido.'
                ]);
            }

            $registro->asistio = $asistio;
            $registro->horas_validadas =
                $asistio ? $horas : 0;

            $registro->save();
        });

        return back()->with(
            'success',
            'Asistencia y horas guardadas correctamente.'
        );
    }

    public function emitir(
        Postulacion $postulacion
    ): RedirectResponse {
        $this->verificarPropiedad($postulacion);

        $postulacion->load('oportunidad');

        if (!$this->actividadFinalizada($postulacion)) {
            throw ValidationException::withMessages([
                'certificado' =>
                    'No puedes emitir certificados antes ' .
                    'de que finalice la actividad.'
            ]);
        }

        DB::transaction(function () use ($postulacion) {

            $registro = Postulacion::whereKey(
                $postulacion->getKey()
            )
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $registro->estado !== 'aceptado'
                || !(bool) $registro->asistio
                || (float) $registro->horas_validadas <= 0
            ) {
                throw ValidationException::withMessages([
                    'certificado' =>
                        'Primero debes validar la asistencia y las horas.'
                ]);
            }

            if (!$registro->certificado_codigo) {
                $registro->certificado_codigo =
                    (string) Str::uuid();

                $registro->certificado_emitido_at = now();
                $registro->save();
            }
        });

        return back()->with(
            'success',
            'Certificado emitido correctamente.'
        );
    }

    public function certificado(
        Postulacion $postulacion
    ): View {
        abort_unless(
            auth()->check(),
            401
        );

        $postulacion->load([
            'voluntario',
            'oportunidad.organizacion'
        ]);

        $usuario = auth()->user();

        $esVoluntario = $usuario->role === 'voluntario'
            && (int) $postulacion->user_id
                === (int) $usuario->getKey();

        $esAdministrador =
            $usuario->role === 'admin';

        $esOrganizacion =
            $usuario->role === 'organizacion'
            && (int) (
                $postulacion->oportunidad
                    ?->organizacion
                    ?->user_id ?? 0
            ) === (int) $usuario->getKey();

        abort_unless(
            $esVoluntario
            || $esAdministrador
            || $esOrganizacion,
            403
        );

        abort_unless(
            $postulacion->tieneCertificado(),
            404
        );

        return view(
            'certificados.mostrar',
            compact('postulacion')
        );
    }

    public function verificar(
        string $codigo
    ): View {
        abort_unless(
            Str::isUuid($codigo),
            404
        );

        $postulacion = Postulacion::where(
            'certificado_codigo',
            $codigo
        )->first();

        $valido = $postulacion !== null
            && $postulacion->tieneCertificado();

        return view(
            'certificados.verificar',
            compact('codigo', 'valido')
        );
    }
}
