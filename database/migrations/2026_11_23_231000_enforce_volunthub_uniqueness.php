<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function tieneIndiceUnico(
        string $tabla,
        array $columnas
    ): bool {
        $indices = collect(
            DB::select("SHOW INDEX FROM `{$tabla}`")
        );

        $agrupados = $indices->groupBy('Key_name');

        foreach ($agrupados as $filas) {
            $esUnico = $filas->every(
                fn ($fila) => (int) $fila->Non_unique === 0
            );

            $columnasIndice = $filas
                ->sortBy('Seq_in_index')
                ->pluck('Column_name')
                ->values()
                ->all();

            if (
                $esUnico
                && $columnasIndice === $columnas
            ) {
                return true;
            }
        }

        return false;
    }

    private function tieneDuplicados(
        string $tabla,
        array $columnas
    ): bool {
        $consulta = DB::table($tabla);

        foreach ($columnas as $columna) {
            $consulta->whereNotNull($columna);
        }

        return $consulta
            ->select($columnas)
            ->groupBy(...$columnas)
            ->havingRaw('COUNT(*) > 1')
            ->exists();
    }

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            throw new RuntimeException(
                'Esta migración está preparada para MySQL.'
            );
        }

        $restricciones = [
            [
                'tabla' => 'favoritos',
                'columnas' => [
                    'user_id',
                    'oportunidad_id',
                ],
                'nombre' => 'vh_favoritos_usuario_oportunidad_unq',
            ],
            [
                'tabla' => 'postulaciones',
                'columnas' => [
                    'user_id',
                    'oportunidad_id',
                ],
                'nombre' => 'vh_postulaciones_usuario_oportunidad_unq',
            ],
            [
                'tabla' => 'postulaciones',
                'columnas' => [
                    'certificado_codigo',
                ],
                'nombre' => 'vh_postulaciones_certificado_unq',
            ],
        ];

        $pendientes = [];

        // FASE 1: Revisar las condiciones de todas
        // las restricciones antes de modificar tablas.

        foreach ($restricciones as $restriccion) {
            $tabla = $restriccion['tabla'];
            $columnas = $restriccion['columnas'];

            if (!Schema::hasTable($tabla)) {
                throw new RuntimeException(
                    "No existe la tabla {$tabla}."
                );
            }

            foreach ($columnas as $columna) {
                if (!Schema::hasColumn($tabla, $columna)) {
                    throw new RuntimeException(
                        "Falta la columna {$tabla}.{$columna}."
                    );
                }
            }

            if ($this->tieneIndiceUnico($tabla, $columnas)) {
                continue;
            }

            if ($this->tieneDuplicados($tabla, $columnas)) {
                throw new RuntimeException(
                    "Existen valores duplicados en {$tabla}: " .
                    implode(', ', $columnas) . '. ' .
                    'No se eliminaron registros. ' .
                    'Debes revisar esos datos antes de continuar.'
                );
            }

            $pendientes[] = $restriccion;
        }

        // FASE 2: Crear solamente los índices
        // únicos que no existen.

        foreach ($pendientes as $restriccion) {
            Schema::table(
                $restriccion['tabla'],
                function (Blueprint $table) use ($restriccion) {
                    $table->unique(
                        $restriccion['columnas'],
                        $restriccion['nombre']
                    );
                }
            );
        }
    }

    public function down(): void
    {
        // No quitamos los índices automáticamente
        // para preservar las restricciones de integridad.
    }
};
