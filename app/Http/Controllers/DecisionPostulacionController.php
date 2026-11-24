<?php

namespace App\Http\Controllers;

use App\Models\Organizacion;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Notifications\PostulacionEstadoActualizado;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class DecisionPostulacionController extends Controller
{
    public function actualizar(
        Request $request,
        int $id
    ): RedirectResponse {

        abort_unless(
            auth()->check()
            && auth()->user()->role === 'organizacion'
            && auth()->user()->organizacion_aprobada,
            403,
            'Solo las organizaciones aprobadas pueden gestionar postulaciones.'
        );

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in(['aceptado', 'rechazado'])
            ]
        ]);

        $resultado = DB::transaction(function () use (
            $id,
            $datos
        ) {

            $postulacion = Postulacion::findOrFail($id);

            $oportunidad = Oportunidad::whereKey(
                $postulacion->oportunidad_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $esPropietaria = Organizacion::whereKey(
                $oportunidad->id_organizacion
            )
                ->where('user_id', auth()->id())
                ->exists();

            abort_unless(
                $esPropietaria,
                403,
                'Esta postulación no pertenece a tu organización.'
            );

            $postulacion = Postulacion::whereKey(
                $postulacion->getKey()
            )
                ->lockForUpdate()
                ->firstOrFail();

            $nuevoEstado = $datos['estado'];

            if ($postulacion->estado === $nuevoEstado) {
                return false;
            }

            if (
                $postulacion->certificado_codigo !== null
                || (bool) $postulacion->asistio
                || (float) $postulacion->horas_validadas > 0
            ) {
                throw ValidationException::withMessages([
                    'estado' => 'No puedes cambiar el estado de una participación con asistencia u horas validadas.'
                ]);
            }

            if ($nuevoEstado === 'aceptado') {

                if ($oportunidad->estado !== 'disponible') {
                    throw ValidationException::withMessages([
                        'estado' => 'La convocatoria está cerrada.'
                    ]);
                }

                if (
                    $oportunidad->fecha
                    < now()->toDateString()
                ) {
                    throw ValidationException::withMessages([
                        'estado' => 'La actividad ya pasó y no admite nuevas aceptaciones.'
                    ]);
                }

                $aceptados = Postulacion::where(
                    'oportunidad_id',
                    $oportunidad->getKey()
                )
                    ->where('estado', 'aceptado')
                    ->count();

                if ($aceptados >= $oportunidad->cupos) {
                    throw ValidationException::withMessages([
                        'estado' => 'La oportunidad ya alcanzó el límite de voluntarios.'
                    ]);
                }
            }

            $postulacion->estado = $nuevoEstado;
            $postulacion->save();

            $voluntario = $postulacion->voluntario;
            $titulo = $oportunidad->titulo;

            if ($voluntario) {
                DB::afterCommit(function () use (
                    $voluntario,
                    $nuevoEstado,
                    $titulo
                ) {
                    try {
                        $voluntario->notify(
                            new PostulacionEstadoActualizado(
                                $nuevoEstado,
                                $titulo
                            )
                        );
                    } catch (Throwable $error) {
                        report($error);
                    }
                });
            }

            return true;
        });

        return back()->with(
            'success',
            $resultado
                ? 'El estado de la postulación se actualizó correctamente.'
                : 'La postulación ya tenía ese estado.'
        );
    }
}
