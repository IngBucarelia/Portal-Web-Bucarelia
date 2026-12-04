<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('permisos')->updateOrInsert(
            ['clave' => 'banners.manage'],
            [
                'nombre' => 'Administrar banners por sección',
                'modulo' => 'Sitio Web Público y PQRS',
                'descripcion' => 'Reemplazar los banners de las secciones públicas del sitio.',
                'orden' => 92,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        DB::table('permisos')->where('clave', 'banners.manage')->delete();
    }
};
