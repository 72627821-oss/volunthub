<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class AuditarVoluntHub extends Command
{
    protected $signature = 'volunthub:auditar';

    protected $description =
        'Revisa la estructura de VoluntHub sin modificar la base de datos';

    private int $correctos = 0;
    private int $advertencias = 0;

    private function correcto(string $mensaje): void
    {
        $this->line('[OK] ' . $mensaje);
        $this->correctos++;
    }

    private function advertencia(string $mensaje): void
    {
        $this->warn('[REVISAR] ' . $mensaje);
        $this->advertencias++;
    }

    public function handle(): int
    {
        $this->info('====================================');
        $this->info('DIAGNÓSTICO DE VOLUNTHUB');
        $this->info('====================================');

        $this->newLine();

        if (DB::getDriverName() !== 'mysql') {
            $this->advertencia(
                'La conexión activa no utiliza MySQL.'
            );
        } else {
            $this->correcto(
                'Conexión configurada con MySQL.'
            );
        }

        $this->revisarTablas();
        $this->revisarColumnas();
        $this->revisarIndices();
        $this->revisarRelaciones();
        $this->revisarRutas();
        $this->revisarArchivos();

        $this->newLine();
        $this->info('====================================');
        $this->info('RESUMEN');
        $this->info('====================================');

        $this->line(
            'Comprobaciones correctas: ' . $this->correctos
        );

        $this->line(
            'Advertencias: ' . $this->advertencias
        );

        if ($this->advertencias > 0) {
            $this->warn(
                'Existen elementos pendientes de revisión.'
            );

            return self::FAILURE;
        }

        $this->info(
            'No se detectaron problemas en las comprobaciones configuradas.'
        );

        return self::SUCCESS;
    }

    private function revisarTablas(): void
    {
        $this->newLine();
        $this->info('1. TABLAS PRINCIPALES');

        $tablas = [
            'users',
            'organizaciones',
            'categorias',
            'oportunidades',
            'postulaciones',
            'favoritos',
            'notifications',
            'migrations',
        ];

        foreach ($tablas as $tabla) {
            if (Schema::hasTable($tabla)) {
                $this->correcto('Tabla: ' . $tabla);
            } else {
                $this->advertencia(
                    'No existe la tabla: ' . $tabla
                );
            }
        }
    }

    private function revisarColumnas(): void
    {
        $this->newLine();
        $this->info('2. COLUMNAS NECESARIAS');

        $columnas = [
            'users' => [
                'id',
                'name',
                'email',
                'password',
                'role',
                'organizacion_aprobada',
                'intereses',
                'habilidades',
            ],

            'organizaciones' => [
                'id_organizacion',
                'user_id',
                'nombre',
            ],

            'categorias' => [
                'id_categoria',
                'nombre',
            ],

            'oportunidades' => [
                'id_organizacion',
                'id_categoria',
                'titulo',
                'descripcion',
                'ubicacion',
                'fecha',
                'hora_inicio',
                'hora_fin',
                'cupos',
                'estado',
                'latitud',
                'longitud',
            ],

            'postulaciones' => [
                'user_id',
                'oportunidad_id',
                'estado',
                'asistio',
                'horas_validadas',
                'certificado_codigo',
                'certificado_emitido_at',
            ],

            'notifications' => [
                'id',
                'type',
                'notifiable_type',
                'notifiable_id',
                'data',
                'read_at',
            ],

            'favoritos' => [
                'user_id',
                'oportunidad_id',
            ],
        ];

        foreach ($columnas as $tabla => $campos) {
            if (!Schema::hasTable($tabla)) {
                $this->advertencia(
                    'No se pueden revisar columnas de ' . $tabla
                );

                continue;
            }

            foreach ($campos as $campo) {
                if (Schema::hasColumn($tabla, $campo)) {
                    $this->correcto(
                        $tabla . '.' . $campo
                    );
                } else {
                    $this->advertencia(
                        'Falta: ' . $tabla . '.' . $campo
                    );
                }
            }
        }

        if (Schema::hasTable('oportunidades')) {
            if (
                Schema::hasColumn('oportunidades', 'id_oportunidad')
                || Schema::hasColumn('oportunidades', 'id')
            ) {
                $this->correcto(
                    'Oportunidades tiene una columna de identificación reconocida.'
                );
            } else {
                $this->advertencia(
                    'No se encontró id ni id_oportunidad.'
                );
            }
        }
    }

    private function revisarIndices(): void
    {
        $this->newLine();
        $this->info('3. INTEGRIDAD DE POSTULACIONES');

        if (!Schema::hasTable('postulaciones')) {
            $this->advertencia(
                'No se pueden revisar índices de postulaciones.'
            );
            return;
        }

        if (DB::getDriverName() !== 'mysql') {
            $this->advertencia(
                'La revisión detallada de índices requiere MySQL.'
            );
            return;
        }

        $indices = collect(
            DB::select('SHOW INDEX FROM `postulaciones`')
        );

        $agrupados = $indices->groupBy('Key_name');

        $tieneUnicoPostulaciones = false;
        $tieneUnicoCertificados = false;

        foreach ($agrupados as $columnasIndice) {
            $columnasOrdenadas = $columnasIndice
                ->sortBy('Seq_in_index')
                ->pluck('Column_name')
                ->values()
                ->all();

            $esUnico = $columnasIndice->every(
                fn ($indice) => (int) $indice->Non_unique === 0
            );

            if (
                $esUnico
                && $columnasOrdenadas === [
                    'user_id',
                    'oportunidad_id'
                ]
            ) {
                $tieneUnicoPostulaciones = true;
            }

            if (
                $esUnico
                && $columnasOrdenadas === [
                    'certificado_codigo'
                ]
            ) {
                $tieneUnicoCertificados = true;
            }
        }

        if ($tieneUnicoPostulaciones) {
            $this->correcto(
                'Existe índice UNIQUE para usuario y oportunidad.'
            );
        } else {
            $this->advertencia(
                'Falta índice UNIQUE para user_id y oportunidad_id.'
            );
        }

        if ($tieneUnicoCertificados) {
            $this->correcto(
                'Existe índice UNIQUE para certificados.'
            );
        } else {
            $this->advertencia(
                'Falta índice UNIQUE para certificado_codigo.'
            );
        }

        if (
            Schema::hasColumn('postulaciones', 'user_id')
            && Schema::hasColumn('postulaciones', 'oportunidad_id')
        ) {
            $duplicados = DB::table('postulaciones')
                ->select('user_id', 'oportunidad_id')
                ->groupBy('user_id', 'oportunidad_id')
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if ($duplicados) {
                $this->advertencia(
                    'Existen postulaciones duplicadas.'
                );
            } else {
                $this->correcto(
                    'No se encontraron postulaciones duplicadas.'
                );
            }
        }
    }

    private function revisarRelaciones(): void
    {
        $this->newLine();
        $this->info('4. CLAVES FORÁNEAS');

        if (DB::getDriverName() !== 'mysql') {
            $this->advertencia(
                'La revisión de claves foráneas requiere MySQL.'
            );
            return;
        }

        $relaciones = [
            ['organizaciones', 'user_id'],
            ['oportunidades', 'id_organizacion'],
            ['oportunidades', 'id_categoria'],
            ['postulaciones', 'user_id'],
            ['postulaciones', 'oportunidad_id'],
        ];

        foreach ($relaciones as [$tabla, $columna]) {
            if (
                !Schema::hasTable($tabla)
                || !Schema::hasColumn($tabla, $columna)
            ) {
                $this->advertencia(
                    'No se puede revisar ' . $tabla . '.' . $columna
                );
                continue;
            }

            $existe = DB::table(
                'information_schema.KEY_COLUMN_USAGE'
            )
                ->whereRaw('TABLE_SCHEMA = DATABASE()')
                ->where('TABLE_NAME', $tabla)
                ->where('COLUMN_NAME', $columna)
                ->whereNotNull('REFERENCED_TABLE_NAME')
                ->exists();

            if ($existe) {
                $this->correcto(
                    'Clave foránea: ' . $tabla . '.' . $columna
                );
            } else {
                $this->advertencia(
                    'Sin clave foránea: ' . $tabla . '.' . $columna
                );
            }
        }
    }

    private function revisarRutas(): void
    {
        $this->newLine();
        $this->info('5. RUTAS DE LA PLATAFORMA');

        $rutas = [
            'home',
            'dashboard',
            'admin.index',
            'admin.reportes',
            'admin.reportes.resumen',
            'admin.reportes.oportunidades',
            'organizacion.panel',
            'organizacion.asistencia',
            'organizacion.asistencia.registrar',
            'organizacion.certificados.emitir',
            'organizacion.postulaciones.decidir',
            'voluntario.recomendaciones',
            'voluntario.notificaciones',
            'voluntario.notificaciones.leida',
            'voluntario.notificaciones.todas',
            'oportunidades.index',
            'oportunidades.show',
            'oportunidades.postular',
            'calendario.index',
            'impacto.index',
            'mapa.index',
            'certificados.mostrar',
            'certificados.verificar',
        ];

        foreach ($rutas as $ruta) {
            if (Route::has($ruta)) {
                $this->correcto('Ruta: ' . $ruta);
            } else {
                $this->advertencia(
                    'No existe la ruta: ' . $ruta
                );
            }
        }
    }

    private function revisarArchivos(): void
    {
        $this->newLine();
        $this->info('6. ARCHIVOS Y VISTAS');

        $archivos = [
            'app/Models/User.php',
            'app/Models/Organizacion.php',
            'app/Models/Oportunidad.php',
            'app/Models/Postulacion.php',
            'app/Models/Categoria.php',
            'app/Notifications/PostulacionEstadoActualizado.php',
            'resources/views/admin/index.blade.php',
            'resources/views/admin/usuario-detalle.blade.php',
            'resources/views/admin/reportes.blade.php',
            'resources/views/organizacion/panel.blade.php',
            'resources/views/organizacion/asistencia.blade.php',
            'resources/views/voluntario/panel.blade.php',
            'resources/views/voluntario/notificaciones.blade.php',
            'resources/views/voluntario/recomendaciones.blade.php',
            'resources/views/certificados/mostrar.blade.php',
            'resources/views/certificados/verificar.blade.php',
            'resources/views/calendario/index.blade.php',
            'resources/views/impacto/index.blade.php',
            'resources/views/mapa/index.blade.php',
        ];

        foreach ($archivos as $archivo) {
            if (is_file(base_path($archivo))) {
                $this->correcto('Archivo: ' . $archivo);
            } else {
                $this->advertencia(
                    'Falta el archivo: ' . $archivo
                );
            }
        }
    }
}
