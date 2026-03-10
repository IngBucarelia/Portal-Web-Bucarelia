<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('cumpleano_trabajadors', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->string('nombre');
            $table->string('cargo')->nullable();
            $table->string('area')->nullable();
            $table->date('fecha_nacimiento');
            $table->unsignedTinyInteger('mes_nacimiento');
            $table->unsignedTinyInteger('dia_nacimiento');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cumpleano_trabajadors');
    }
};
