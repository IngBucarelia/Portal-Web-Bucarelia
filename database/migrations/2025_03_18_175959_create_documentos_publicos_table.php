<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::create('documentos_publicos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->string('archivo'); // Ruta del archivo PDF
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('documentos_publicos');
    }
};
