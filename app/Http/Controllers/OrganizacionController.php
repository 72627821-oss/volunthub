<?php

namespace App\Http\Controllers;

use App\Models\Organizacion;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Notifications\PostulacionEstadoActualizado;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrganizacionController extends Controller
{
    private function autorizar(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'organizacion'
            && auth()->user()->organizacion_aprobada,
            403
        );
    }

    private function oportunidadPropia(int $id): Oportunidad
    {
        $this->autorizar();

        return Oportunidad::whereHas(
            'organizacion',
            function ($query) {
                $query->where('user_id', auth()->id());
            }
        )->findOrFail($id);
    }

    public function index(Request $request): View
    {
        $this->autorizar();

        $buscar = trim((string) $request->input('buscar', ''));
        $estado = $request->input('estado', 'todas');

        $base = Oportunidad::whereHas(
            'organizacion',
            function ($query) {
                $query->where('user_id', auth()->id());
            }
        );

        $convocatorias = (clone $base)
            ->with([
                'categoria',
                'postulaciones.voluntario'
            ])
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('titulo', 'like', "%{$buscar}%")
                      ->orWhere('ubicacion', 'like', "%{$buscar}%");
                });
            })
            ->when(
                in_array($estado, ['disponible', 'cerrada']),
                function ($query) use ($estado) {
                    $query->where('estado', $estado);
                }
            )
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();

        $postulacionesBase = Postulacion::whereHas(
            'oportunidad.organizacion',
            function ($query) {
                $query->where('user_id', auth()->id());
            }
        );

        $estadisticas = [
            'oportunidades' => (clone $base)->count(),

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

        return view('organizacion.panel', compact(
            'convocatorias',
            'estadisticas',
            'buscar',
            'estado'
        ));
    }

    public function actualizar(
        Request $request,
        int $id
    ): RedirectResponse {
        $oportunidad = $this->oportunidadPropia($id);

        $datos = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string'],
            'ubicacion' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio'
            ],
            'cupos' => ['required', 'integer', 'min:1'],
        ]);

        $aceptados = $oportunidad->postulaciones()
            ->where('estado', 'aceptado')
            ->count();

        if ($datos['cupos'] < $aceptados) {
            return back()->with(
                'error',
                'No puedes establecer menos cupos que voluntarios aceptados.'
            );
        }

        $oportunidad->update($datos);

        return back()->with(
            'success',
            'Oportunidad actualizada correctamente.'
        );
    }

    public function cambiarEstado(
        Request $request,
        int $id
    ): RedirectResponse {
        $oportunidad = $this->oportunidadPropia($id);

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in(['disponible', 'cerrada'])
            ],
        ]);

        $oportunidad->estado = $datos['estado'];
        $oportunidad->save();

        return back()->with(
            'success',
            'Estado de la oportunidad actualizado.'
        );
    }

    public function decidirPostulacion(
        Request $request,
        int $id
    ): RedirectResponse {
        $this->autorizar();

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in(['aceptado', 'rechazado'])
            ],
        ]);

        $notificar = false;

        DB::transaction(function () use (
            $id,
            $datos,
            &$notificar
        ) {
            $postulacion = Postulacion::with(
                'voluntario'
            )->findOrFail($id);

            $oportunidad = $this->oportunidadPropia(
                (int) $postulacion->oportunidad_id
            );

            $oportunidad = Oportunidad::whereKey(
                $oportunidad->getKey()
            )->lockForUpdate()->firstOrFail();

            if ($datos['estado'] === 'aceptado'
                && $postulacion->estado !== 'aceptado') {

                $aceptados = Postulacion::where(
                    'oportunidad_id',
                    $oportunidad->getKey()
                )
                ->where('estado', 'aceptado')
                ->count();

                if ($aceptados >= $oportunidad->cupos) {
                    abort(422, 'No quedan cupos disponibles.');
                }

                if ($oportunidad->estado !== 'disponible') {
                    abort(422, 'Esta convocatoria está cerrada.');
                }
            }

            if ($postulacion->estado !== $datos['estado']) {
                $postulacion->estado = $datos['estado'];
                $postulacion->save();

                $notificar = true;

                $voluntario = $postulacion->voluntario;
                $titulo = $oportunidad->titulo;
                $nuevoEstado = $datos['estado'];

                if ($voluntario) {
                    DB::afterCommit(function () use (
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
                    });
                }
            }
        });

        return back()->with(
            'success',
            $notificar
                ? 'Postulación actualizada correctamente.'
                : 'La postulación ya tenía ese estado.'
        );
    }
}
