<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('oportunidades')) {
            return;
        }

        if (
            !Schema::hasColumn(
                'oportunidades',
                'user_id'
            )
        ) {
            Schema::table(
                'oportunidades',
                function (Blueprint $table) {
                    $table->foreignId('user_id')
                        ->nullable()
                        ->constrained('users')
                        ->restrictOnDelete();
                }
            );
        }
    }

    public function down(): void
    {
        // Conservamos la relación y los datos existentes.
    }
};
