<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RecomendacionController extends Controller
{
    private function autorizarVoluntario(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'voluntario',
            403
        );
    }

    private function verificarCampos(): void
    {
        abort_unless(
            Schema::hasColumn('users', 'intereses')
            && Schema::hasColumn('users', 'habilidades'),
            503,
            'Primero debes ejecutar la migración de intereses y habilidades.'
        );
    }

    public function index(): View
    {
        $this->autorizarVoluntario();
        $this->verificarCampos();

        $usuario = auth()->user();

        $intereses = $this->separarPalabras(
            $usuario->intereses
        );

        $habilidades = $this->separarPalabras(
            $usuario->habilidades
        );

        $oportunidades = Oportunidad::with([
                'categoria',
                'organizacion'
            ])
            ->where('estado', 'disponible')
            ->whereDate('fecha', '>=', now()->toDateString())
            ->orderBy('fecha')
            ->get();

        $recomendaciones = $oportunidades->map(
            function ($oportunidad) use (
                $intereses,
                $habilidades
            ) {
                $categoria = Str::lower(
                    $oportunidad->categoria?->nombre ?? ''
                );

                $texto = Str::lower(implode(' ', [
                    $oportunidad->titulo ?? '',
                    $oportunidad->descripcion ?? '',
                    $categoria,
                ]));

                $puntuacion = 0;
                $coincidencias = [];

                foreach ($intereses as $interes) {
                    if (Str::contains($categoria, $interes)) {
                        $puntuacion += 5;
                        $coincidencias[] = $interes;
                    } elseif (Str::contains($texto, $interes)) {
                        $puntuacion += 3;
                        $coincidencias[] = $interes;
                    }
                }

                foreach ($habilidades as $habilidad) {
                    if (Str::contains($texto, $habilidad)) {
                        $puntuacion += 2;
                        $coincidencias[] = $habilidad;
                    }
                }

                return [
                    'oportunidad' => $oportunidad,
                    'puntuacion' => $puntuacion,
                    'coincidencias' => array_values(
                        array_unique($coincidencias)
                    ),
                ];
            }
        );

        $recomendaciones = $recomendaciones
            ->sortByDesc('puntuacion')
            ->take(12)
            ->values();

        $tienePreferencias = count($intereses) > 0
            || count($habilidades) > 0;

        return view('voluntario.recomendaciones', compact(
            'usuario',
            'recomendaciones',
            'tienePreferencias'
        ));
    }

    public function actualizarPerfil(
        Request $request
    ): RedirectResponse {
        $this->autorizarVoluntario();
        $this->verificarCampos();

        $datos = $request->validate([
            'intereses' => [
                'nullable',
                'string',
                'max:1000'
            ],
            'habilidades' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        $usuario = auth()->user();

        $usuario->intereses = $datos['intereses'] ?? null;
        $usuario->habilidades = $datos['habilidades'] ?? null;

        $usuario->save();

        return redirect()
            ->route('voluntario.recomendaciones')
            ->with(
                'success',
                'Tus preferencias fueron actualizadas.'
            );
    }

    private function separarPalabras(?string $texto): array
    {
        if (!$texto) {
            return [];
        }

        return collect(explode(',', $texto))
            ->map(fn ($palabra) => Str::lower(
                trim($palabra)
            ))
            ->filter(fn ($palabra) => mb_strlen($palabra) >= 3)
            ->unique()
            ->take(20)
            ->values()
            ->all();
    }
}
