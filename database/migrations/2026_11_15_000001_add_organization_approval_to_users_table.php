<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'organizacion_aprobada')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('organizacion_aprobada')
                    ->default(false);
            });
        }
    }

    public function down(): void
    {
        // No eliminamos la columna para evitar
        // perder el estado de aprobación existente.
    }
};
