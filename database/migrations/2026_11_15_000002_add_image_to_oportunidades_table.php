<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('oportunidades')
            && !Schema::hasColumn('oportunidades', 'imagen')
        ) {
            Schema::table('oportunidades', function (Blueprint $table) {
                $table->string('imagen')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Se conserva la columna para evitar
        // perder las rutas de imágenes existentes.
    }
};
