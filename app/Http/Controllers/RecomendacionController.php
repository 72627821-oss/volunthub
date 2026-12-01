<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RecomendacionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AUTORIZACIÓN DE VOLUNTARIOS
    |--------------------------------------------------------------------------
    */

    private function autorizarVoluntario(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'voluntario',
            403,
            'Solo los voluntarios pueden acceder a las recomendaciones.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFICAR CAMPOS DEL PERFIL
    |--------------------------------------------------------------------------
    |
    | Se mantienen los campos existentes:
    |
    | users.intereses
    | users.habilidades
    |
    | No se crean columnas nuevas.
    |
    */

    private function verificarCampos(): void
    {
        abort_unless(
            Schema::hasColumn('users', 'intereses')
            && Schema::hasColumn('users', 'habilidades'),
            503,
            'Primero debes ejecutar la migración de intereses y habilidades.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MOSTRAR RECOMENDACIONES PERSONALIZADAS
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $this->autorizarVoluntario();

        $this->verificarCampos();

        $usuario = auth()->user();

        /*
         * Obtener las preferencias del voluntario.
         */
        $intereses = $this->separarPalabras(
            $usuario->intereses
        );

        $habilidades = $this->separarPalabras(
            $usuario->habilidades
        );

        /*
         * Determinar si el voluntario configuró
         * sus intereses o habilidades.
         */
        $tienePreferencias =
            count($intereses) > 0
            || count($habilidades) > 0;

        /*
         * Obtener únicamente oportunidades disponibles
         * cuya fecha todavía no haya pasado.
         *
         * Cargamos las relaciones necesarias
         * para evitar consultas repetidas.
         */
        $oportunidades = Oportunidad::query()
            ->with([
                'categoria',
                'organizacion'
            ])
            ->where('estado', 'disponible')
            ->whereDate(
                'fecha',
                '>=',
                now()->toDateString()
            )
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        /*
         * Calcular una puntuación por oportunidad.
         *
         * PUNTUACIONES:
         *
         * +5: interés que coincide con categoría
         * +3: interés que coincide con el contenido
         * +2: habilidad que coincide con el contenido
         *
         * La coincidencia se realiza con texto
         * normalizado para ignorar diferencias
         * de mayúsculas y espacios.
         */
        $recomendaciones = $oportunidades->map(
            function ($oportunidad) use (
                $intereses,
                $habilidades
            ) {

                /*
                 * Normalizar la categoría.
                 */
                $categoria = $this->normalizarTexto(
                    $oportunidad->categoria?->nombre ?? ''
                );

                /*
                 * Preparar el contenido completo.
                 */
                $texto = $this->normalizarTexto(
                    implode(' ', [
                        $oportunidad->titulo ?? '',
                        $oportunidad->descripcion ?? '',
                        $oportunidad->categoria?->nombre ?? '',
                    ])
                );

                $puntuacion = 0;
                $coincidencias = [];

                /*
                 * Evaluar los intereses.
                 */
                foreach ($intereses as $interes) {

                    if (
                        $this->contieneTermino(
                            $categoria,
                            $interes
                        )
                    ) {

                        $puntuacion += 5;

                        $coincidencias[] = $interes;

                    } elseif (
                        $this->contieneTermino(
                            $texto,
                            $interes
                        )
                    ) {

                        $puntuacion += 3;

                        $coincidencias[] = $interes;

                    }
                }

                /*
                 * Evaluar las habilidades.
                 */
                foreach ($habilidades as $habilidad) {

                    if (
                        $this->contieneTermino(
                            $texto,
                            $habilidad
                        )
                    ) {

                        $puntuacion += 2;

                        $coincidencias[] = $habilidad;

                    }
                }

                /*
                 * Eliminar coincidencias duplicadas.
                 */
                $coincidencias = array_values(
                    array_unique($coincidencias)
                );

                /*
                 * Conservar la estructura utilizada
                 * por la vista actual.
                 */
                return [
                    'oportunidad' => $oportunidad,
                    'puntuacion' => $puntuacion,
                    'coincidencias' => $coincidencias,
                ];
            }
        );

        /*
         * Ordenar por relevancia.
         *
         * Primero las oportunidades con mayor
         * puntuación y, en caso de empate,
         * las actividades con fecha más próxima.
         */
        $recomendaciones = $recomendaciones
            ->sort(function ($a, $b) {

                $comparacion = $b['puntuacion']
                    <=> $a['puntuacion'];

                if ($comparacion !== 0) {
                    return $comparacion;
                }

                $fechaA = (string) (
                    $a['oportunidad']->fecha ?? ''
                );

                $fechaB = (string) (
                    $b['oportunidad']->fecha ?? ''
                );

                $comparacionFecha = strcmp(
                    $fechaA,
                    $fechaB
                );

                if ($comparacionFecha !== 0) {
                    return $comparacionFecha;
                }

                return strcmp(
                    (string) (
                        $a['oportunidad']->hora_inicio ?? ''
                    ),
                    (string) (
                        $b['oportunidad']->hora_inicio ?? ''
                    )
                );
            })
            ->take(12)
            ->values();

        /*
         * Cuando no hay preferencias configuradas,
         * las oportunidades próximas se muestran
         * igualmente como alternativas para explorar.
         */

        return view(
            'voluntario.recomendaciones',
            compact(
                'usuario',
                'recomendaciones',
                'tienePreferencias'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR INTERESES Y HABILIDADES
    |--------------------------------------------------------------------------
    */

    public function actualizarPerfil(
        Request $request
    ): RedirectResponse {

        $this->autorizarVoluntario();

        $this->verificarCampos();

        /*
         * Validar los datos enviados por el formulario.
         */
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
        ], [
            'intereses.max' =>
                'Los intereses no deben superar los 1000 caracteres.',

            'habilidades.max' =>
                'Las habilidades no deben superar los 1000 caracteres.',
        ]);

        /*
         * Normalizar preferencias.
         *
         * Separamos las palabras por comas,
         * eliminamos duplicados y limitamos
         * a 20 preferencias por campo.
         */
        $intereses = $this->separarPalabras(
            $datos['intereses'] ?? null
        );

        $habilidades = $this->separarPalabras(
            $datos['habilidades'] ?? null
        );

        /*
         * Actualizar únicamente el perfil
         * del voluntario autenticado.
         */
        $usuario = auth()->user();

        $usuario->intereses = count($intereses) > 0
            ? implode(', ', $intereses)
            : null;

        $usuario->habilidades = count($habilidades) > 0
            ? implode(', ', $habilidades)
            : null;

        $usuario->save();

        return redirect()
            ->route('voluntario.recomendaciones')
            ->with(
                'success',
                'Tus intereses y habilidades fueron actualizados. Las recomendaciones se han reorganizado según tus preferencias.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALIZAR TEXTO
    |--------------------------------------------------------------------------
    |
    | Convierte todo a minúsculas y elimina
    | espacios adicionales.
    |
    */

    private function normalizarTexto(
        ?string $texto
    ): string {

        if (!$texto) {
            return '';
        }

        $texto = Str::lower(
            trim($texto)
        );

        $texto = preg_replace(
            '/\s+/u',
            ' ',
            $texto
        );

        return $texto ?? '';
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR COINCIDENCIAS
    |--------------------------------------------------------------------------
    |
    | La coincidencia funciona tanto con palabras
    | individuales como con frases.
    |
    | Ejemplos:
    |
    | Educación
    | Medio ambiente
    | Primeros auxilios
    |
    */

    private function contieneTermino(
        string $texto,
        string $termino
    ): bool {

        if ($texto === '' || $termino === '') {
            return false;
        }

        /*
         * Comparación por términos completos.
         *
         * Evita coincidencias accidentales
         * dentro de otras palabras.
         */
        $patron = '/(?<![\p{L}\p{N}])'
            . preg_quote($termino, '/')
            . '(?![\p{L}\p{N}])/u';

        return preg_match(
            $patron,
            $texto
        ) === 1;
    }

    /*
    |--------------------------------------------------------------------------
    | SEPARAR PREFERENCIAS
    |--------------------------------------------------------------------------
    |
    | Ejemplo recibido:
    |
    | "Educación, Medio ambiente, Salud"
    |
    | Resultado:
    |
    | [
    |    'educación',
    |    'medio ambiente',
    |    'salud'
    | ]
    |
    */

    private function separarPalabras(
        ?string $texto
    ): array {

        if (!$texto) {
            return [];
        }

        return collect(
            explode(',', $texto)
        )
            ->map(
                fn ($palabra) =>
                    $this->normalizarTexto($palabra)
            )
            ->filter(
                fn ($palabra) =>
                    mb_strlen($palabra) >= 3
            )
            ->unique()
            ->take(20)
            ->values()
            ->all();
    }
}
