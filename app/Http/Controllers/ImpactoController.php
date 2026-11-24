<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\View\View;

class ImpactoController extends Controller
{
    public function index(): View
    {
        $participaciones = Postulacion::query()
            ->where('estado', 'aceptado')
            ->where('asistio', true)
            ->where('horas_validadas', '>', 0);

        $estadisticas = [
            'voluntarios' => User::where('role', 'voluntario')
                ->count(),

            'organizaciones' => User::where('role', 'organizacion')
                ->where('organizacion_aprobada', true)
                ->count(),

            'oportunidades' => Oportunidad::count(),

            'actividades_realizadas' => Postulacion::query()
                ->where('estado', 'aceptado')
                ->where('asistio', true)
                ->where('horas_validadas', '>', 0)
                ->distinct()
                ->count('oportunidad_id'),

            'voluntarios_participantes' => (clone $participaciones)
                ->distinct()
                ->count('user_id'),

            'participaciones' => (clone $participaciones)
                ->count(),

            'horas' => (clone $participaciones)
                ->sum('horas_validadas'),

            'certificados' => (clone $participaciones)
                ->whereNotNull('certificado_codigo')
                ->whereNotNull('certificado_emitido_at')
                ->count(),
        ];

        $oportunidades = Oportunidad::query()
            ->with('categoria')
            ->withCount([
                'postulaciones as participantes_verificados' =>
                    function ($query) {
                        $query->where('estado', 'aceptado')
                            ->where('asistio', true)
                            ->where('horas_validadas', '>', 0);
                    }
            ])
            ->withSum([
                'postulaciones as horas_verificadas' =>
                    function ($query) {
                        $query->where('estado', 'aceptado')
                            ->where('asistio', true)
                            ->where('horas_validadas', '>', 0);
                    }
            ], 'horas_validadas')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('impacto.index', compact(
            'estadisticas',
            'oportunidades'
        ));
    }
}
