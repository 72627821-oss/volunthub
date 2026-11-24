<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function relaciones(): array
    {
        $claveOportunidad = Schema::hasColumn(
            'oportunidades',
            'id_oportunidad'
        ) ? 'id_oportunidad' : 'id';

        return [
            [
                'tabla' => 'organizaciones',
                'columna' => 'user_id',
                'referencia' => 'users',
                'clave' => 'id',
                'nombre' => 'vh_organizaciones_user_fk',
            ],
            [
                'tabla' => 'oportunidades',
                'columna' => 'id_organizacion',
                'referencia' => 'organizaciones',
                'clave' => 'id_organizacion',
                'nombre' => 'vh_oportunidades_org_fk',
            ],
            [
                'tabla' => 'oportunidades',
                'columna' => 'id_categoria',
                'referencia' => 'categorias',
                'clave' => 'id_categoria',
                'nombre' => 'vh_oportunidades_cat_fk',
            ],
            [
                'tabla' => 'postulaciones',
                'columna' => 'user_id',
                'referencia' => 'users',
                'clave' => 'id',
                'nombre' => 'vh_postulaciones_user_fk',
            ],
            [
                'tabla' => 'postulaciones',
                'columna' => 'oportunidad_id',
                'referencia' => 'oportunidades',
                'clave' => $claveOportunidad,
                'nombre' => 'vh_postulaciones_op_fk',
            ],
        ];
    }

    private function existeRelacion(
        string $tabla,
        string $columna
    ): bool {
        return DB::table('information_schema.KEY_COLUMN_USAGE')
            ->whereRaw('TABLE_SCHEMA = DATABASE()')
            ->where('TABLE_NAME', $tabla)
            ->where('COLUMN_NAME', $columna)
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->exists();
    }

    private function tipoColumna(
        string $tabla,
        string $columna
    ): ?string {
        return DB::table('information_schema.COLUMNS')
            ->whereRaw('TABLE_SCHEMA = DATABASE()')
            ->where('TABLE_NAME', $tabla)
            ->where('COLUMN_NAME', $columna)
            ->value('COLUMN_TYPE');
    }

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            throw new RuntimeException(
                'Esta migración está preparada para MySQL.'
            );
        }

        $pendientes = [];

        // Revisar todas las relaciones antes de modificar el esquema.
        foreach ($this->relaciones() as $relacion) {
            $tabla = $relacion['tabla'];
            $columna = $relacion['columna'];
            $referencia = $relacion['referencia'];
            $clave = $relacion['clave'];

            if (
                !Schema::hasTable($tabla)
                || !Schema::hasTable($referencia)
            ) {
                throw new RuntimeException(
                    "Falta una tabla necesaria: {$tabla} o {$referencia}."
                );
            }

            if (
                !Schema::hasColumn($tabla, $columna)
                || !Schema::hasColumn($referencia, $clave)
            ) {
                throw new RuntimeException(
                    "Faltan columnas para relacionar {$tabla} con {$referencia}."
                );
            }

            if ($this->existeRelacion($tabla, $columna)) {
                continue;
            }

            $tipoOrigen = $this->tipoColumna(
                $tabla,
                $columna
            );

            $tipoDestino = $this->tipoColumna(
                $referencia,
                $clave
            );

            if (
                !$tipoOrigen
                || !$tipoDestino
                || strtolower($tipoOrigen) !== strtolower($tipoDestino)
            ) {
                throw new RuntimeException(
                    "Los tipos de {$tabla}.{$columna} y " .
                    "{$referencia}.{$clave} no coinciden. " .
                    'No se ha cambiado ningún tipo de columna.'
                );
            }

            $huerfanos = DB::table($tabla . ' as hijo')
                ->leftJoin(
                    $referencia . ' as padre',
                    'hijo.' . $columna,
                    '=',
                    'padre.' . $clave
                )
                ->whereNotNull('hijo.' . $columna)
                ->whereNull('padre.' . $clave)
                ->exists();

            if ($huerfanos) {
                throw new RuntimeException(
                    "Existen registros sin relación válida " .
                    "en {$tabla}.{$columna}. " .
                    'No se ha eliminado ningún registro.'
                );
            }

            $pendientes[] = $relacion;
        }

        // Crear solamente las claves foráneas que faltan.
        foreach ($pendientes as $relacion) {
            Schema::table(
                $relacion['tabla'],
                function (Blueprint $table) use ($relacion) {
                    $table->foreign(
                        $relacion['columna'],
                        $relacion['nombre']
                    )
                    ->references($relacion['clave'])
                    ->on($relacion['referencia'])
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                }
            );
        }
    }

    public function down(): void
    {
        // Conservamos las restricciones y los datos.
    }
};
