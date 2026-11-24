<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('users')
            && !Schema::hasColumn('users', 'ruc')
        ) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('ruc', 11)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Se conserva el campo y su información
        // para evitar pérdidas de datos.
    }
};
