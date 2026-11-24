<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('postulaciones')) {
            return;
        }

        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id');

            $table->foreignId('oportunidad_id');

            $table->string('estado', 30)
                ->default('pendiente');

            $table->text('mensaje')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('oportunidad_id')
                ->references('id_oportunidad')
                ->on('oportunidades')
                ->restrictOnDelete();

            $table->unique(
                ['user_id', 'oportunidad_id'],
                'postulaciones_usuario_oportunidad_unique'
            );
        });
    }

    public function down(): void
    {
        // Conservamos las postulaciones.
    }
};
