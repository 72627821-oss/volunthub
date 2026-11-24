<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {

            if (!Schema::hasColumn('users', 'intereses')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->text('intereses')->nullable();
                });
            }

            if (!Schema::hasColumn('users', 'habilidades')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->text('habilidades')->nullable();
                });
            }

        }

        if (Schema::hasTable('oportunidades')) {

            if (!Schema::hasColumn('oportunidades', 'latitud')) {
                Schema::table('oportunidades', function (Blueprint $table) {
                    $table->decimal('latitud', 10, 7)->nullable();
                });
            }

            if (!Schema::hasColumn('oportunidades', 'longitud')) {
                Schema::table('oportunidades', function (Blueprint $table) {
                    $table->decimal('longitud', 10, 7)->nullable();
                });
            }

        }

        if (Schema::hasTable('postulaciones')) {

            if (!Schema::hasColumn('postulaciones', 'asistio')) {
                Schema::table('postulaciones', function (Blueprint $table) {
                    $table->boolean('asistio')->nullable();
                });
            }

            if (!Schema::hasColumn('postulaciones', 'horas_validadas')) {
                Schema::table('postulaciones', function (Blueprint $table) {
                    $table->decimal('horas_validadas', 8, 2)
                        ->default(0);
                });
            }

            if (!Schema::hasColumn('postulaciones', 'certificado_codigo')) {
                Schema::table('postulaciones', function (Blueprint $table) {
                    $table->uuid('certificado_codigo')
                        ->nullable()
                        ->unique();
                });
            }

            if (!Schema::hasColumn('postulaciones', 'certificado_emitido_at')) {
                Schema::table('postulaciones', function (Blueprint $table) {
                    $table->timestamp('certificado_emitido_at')
                        ->nullable();
                });
            }

        }
    }

    public function down(): void
    {
        // No eliminamos columnas para proteger los registros
        // existentes de VoluntHub.
    }
};
