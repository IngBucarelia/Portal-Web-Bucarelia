<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('permisos')) {
            return;
        }

        $now = now();
        $permissions = [
            ['clave' => 'documentos.documento.create', 'nombre' => 'Crear documentos', 'descripcion' => 'Registrar documentos asociados a los procesos asignados.', 'orden' => 22],
            ['clave' => 'documentos.politica.create', 'nombre' => 'Crear políticas', 'descripcion' => 'Registrar políticas asociadas a los procesos asignados.', 'orden' => 23],
            ['clave' => 'documentos.circular.create', 'nombre' => 'Crear circulares', 'descripcion' => 'Registrar circulares internas.', 'orden' => 24],
            ['clave' => 'documentos.update', 'nombre' => 'Editar documentos y circulares', 'descripcion' => 'Actualizar datos o archivos de documentos, políticas y circulares.', 'orden' => 25],
            ['clave' => 'documentos.delete', 'nombre' => 'Eliminar documentos y circulares', 'descripcion' => 'Eliminar documentos, políticas y circulares.', 'orden' => 26],
            ['clave' => 'documentos.all_areas', 'nombre' => 'Publicar para todas las áreas', 'descripcion' => 'Asignar documentos o políticas a todas las áreas.', 'orden' => 27],
        ];

        foreach ($permissions as $permission) {
            DB::table('permisos')->updateOrInsert(
                ['clave' => $permission['clave']],
                array_merge($permission, [
                    'modulo' => 'Documentos',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('permisos')) {
            DB::table('permisos')->whereIn('clave', [
                'documentos.documento.create',
                'documentos.politica.create',
                'documentos.circular.create',
                'documentos.update',
                'documentos.delete',
                'documentos.all_areas',
            ])->delete();
        }
    }
};
