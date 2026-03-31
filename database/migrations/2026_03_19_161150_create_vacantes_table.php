<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vacantes', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');
        $table->text('descripcion')->nullable();

        // requisitos desplegables
        $table->text('estudios')->nullable();
        $table->text('conocimientos')->nullable();
        $table->text('destrezas')->nullable();
        $table->text('experiencia')->nullable();
        $table->text('requisitos_adicionales')->nullable();

        $table->boolean('activa')->default(1);

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacantes');
    }
};
