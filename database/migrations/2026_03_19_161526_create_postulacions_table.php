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
        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vacante_id')->constrained()->cascadeOnDelete();

            // validaciones iniciales
            $table->boolean('acepta_requisitos');
            $table->boolean('acepta_datos');

            // datos personales
            $table->string('documento');
            $table->string('nombre');
            $table->string('residencia');
            $table->date('fecha_nacimiento');
            $table->string('nacionalidad');
            $table->integer('edad');

            $table->string('email');
            $table->string('whatsapp')->nullable();
            $table->string('celular_principal');
            $table->string('celular_secundario')->nullable();

            $table->string('nivel_estudio');

            $table->string('referencia_nombre');
            $table->string('referencia_telefono');
            $table->string('referencia_parentesco');

            $table->boolean('familiares_empresa');

            // hoja de vida
            $table->string('cv')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postulacions');
    }
};
