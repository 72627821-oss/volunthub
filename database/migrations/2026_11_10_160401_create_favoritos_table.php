<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('favoritos')) {
            return;
        }

        Schema::create('favoritos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id');

            $table->foreignId('oportunidad_id');

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('oportunidad_id')
                ->references('id_oportunidad')
                ->on('oportunidades')
                ->cascadeOnDelete();

            $table->unique(
                ['user_id', 'oportunidad_id'],
                'favoritos_usuario_oportunidad_unique'
            );
        });
    }

    public function down(): void
    {
        // No borramos datos existentes.
    }
};
