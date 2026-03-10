<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('solicitud_ajustes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('documento_sgc_id')
                  ->constrained('documentos_sgc')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->text('comentario');

            $table->enum('estado', [
                'recibida',
                'en_revision',
                'atendida',
                'rechazada'
            ])->default('recibida');

            $table->text('respuesta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud_ajustes');
    }
};