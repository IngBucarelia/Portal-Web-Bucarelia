<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('permisos')) {
            Schema::create('permisos', function (Blueprint $table) {
                $table->id();
                $table->string('clave')->unique();
                $table->string('nombre');
                $table->string('modulo');
                $table->string('descripcion')->nullable();
                $table->unsignedInteger('orden')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('rol_permiso')) {
            Schema::create('rol_permiso', function (Blueprint $table) {
                $table->id();
                $table->foreignId('rol_id')->constrained('roles')->cascadeOnDelete();
                $table->foreignId('permiso_id')->constrained('permisos')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['rol_id', 'permiso_id']);
            });
        }

        if (!Schema::hasTable('usuario_permiso')) {
            Schema::create('usuario_permiso', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('permiso_id')->constrained('permisos')->cascadeOnDelete();
                $table->boolean('permitido')->default(true);
                $table->timestamps();
                $table->unique(['user_id', 'permiso_id']);
            });
        }

        // Sincronizar usuarios existentes cuyo rol solo quedó guardado en area_de_trabajo
        $roleIds = DB::table('roles')->pluck('id')->all();
        if (!empty($roleIds)) {
            $usersToFix = DB::table('users')
                ->whereNull('rol_id')
                ->whereNotNull('area_de_trabajo')
                ->get(['id', 'area_de_trabajo']);

            foreach ($usersToFix as $u) {
                if (is_numeric($u->area_de_trabajo) && in_array((int) $u->area_de_trabajo, $roleIds, true)) {
                    DB::table('users')->where('id', $u->id)->update(['rol_id' => (int) $u->area_de_trabajo]);
                }
            }
        }

        // Sembrar catálogo completo de permisos reales del sistema
        $now = now();
        $catalogo = [
            ['clave' => 'powerbi.view', 'nombre' => 'Ver Power BI', 'modulo' => 'Power BI', 'descripcion' => 'Acceso al enlace y tablero corporativo de Power BI.', 'orden' => 10],
            ['clave' => 'documentos.view', 'nombre' => 'Consultar documentos y circulares', 'modulo' => 'Documentos', 'descripcion' => 'Ver y descargar documentos y circulares internas.', 'orden' => 20],
            ['clave' => 'documentos.manage', 'nombre' => 'Gestionar documentos, políticas y URL Power BI', 'modulo' => 'Documentos', 'descripcion' => 'Cargar documentos, políticas, circulares y actualizar URL Power BI.', 'orden' => 21],
            ['clave' => 'sgc.view', 'nombre' => 'Consultar documentos SGC', 'modulo' => 'Calidad (SGC)', 'descripcion' => 'Ver y descargar documentos de Calidad asociados al rol.', 'orden' => 30],
            ['clave' => 'sgc.manage', 'nombre' => 'Administrar SGC, procesos y descargas', 'modulo' => 'Calidad (SGC)', 'descripcion' => 'Cargar documentos SGC, gestionar procesos, historial y ajustes.', 'orden' => 31],
            ['clave' => 'reservas.view', 'nombre' => 'Ver y crear reservas de salas', 'modulo' => 'Reservas de Salas', 'descripcion' => 'Consultar reservas, calendario de salas y solicitar espacios.', 'orden' => 40],
            ['clave' => 'reservas.approve', 'nombre' => 'Aprobar o rechazar reservas', 'modulo' => 'Reservas de Salas', 'descripcion' => 'Revisar solicitudes pendientes de salas.', 'orden' => 41],
            ['clave' => 'reservas.attend', 'nombre' => 'Atender reservas aprobadas', 'modulo' => 'Reservas de Salas', 'descripcion' => 'Gestionar logística y cierre de reservas aprobadas.', 'orden' => 42],
            ['clave' => 'reservas.admin', 'nombre' => 'Administrar salas y recursos', 'modulo' => 'Reservas de Salas', 'descripcion' => 'Crear y administrar salas y recursos.', 'orden' => 43],
            ['clave' => 'eventos.view', 'nombre' => 'Ver eventos y boletines', 'modulo' => 'Eventos y Boletines', 'descripcion' => 'Consultar listado, calendario, muro de eventos y boletines.', 'orden' => 50],
            ['clave' => 'eventos.manage', 'nombre' => 'Administrar eventos y boletines', 'modulo' => 'Eventos y Boletines', 'descripcion' => 'Registrar, editar y eliminar eventos y boletines.', 'orden' => 51],
            ['clave' => 'cumpleanos.view', 'nombre' => 'Ver cumpleaños', 'modulo' => 'Cumpleaños', 'descripcion' => 'Consultar listado y calendario de cumpleaños.', 'orden' => 60],
            ['clave' => 'cumpleanos.manage', 'nombre' => 'Administrar cumpleaños', 'modulo' => 'Cumpleaños', 'descripcion' => 'Registrar, editar y eliminar cumpleaños.', 'orden' => 61],
            ['clave' => 'multimedia.view', 'nombre' => 'Ver biblioteca multimedia', 'modulo' => 'Multimedia', 'descripcion' => 'Consultar y descargar archivos multimedia internos.', 'orden' => 70],
            ['clave' => 'multimedia.manage', 'nombre' => 'Administrar multimedia', 'modulo' => 'Multimedia', 'descripcion' => 'Cargar y eliminar archivos multimedia.', 'orden' => 71],
            ['clave' => 'vacantes.manage', 'nombre' => 'Gestionar vacantes y postulaciones', 'modulo' => 'Vacantes y Talento', 'descripcion' => 'Publicar vacantes y administrar postulaciones de candidatos.', 'orden' => 80],
            ['clave' => 'sitio_publico.manage', 'nombre' => 'Administrar sitio web público', 'modulo' => 'Sitio Web Público y PQRS', 'descripcion' => 'Gestionar productos, modales, sliders, documentos públicos y noticias.', 'orden' => 90],
            ['clave' => 'pqrs.manage', 'nombre' => 'Gestionar y responder PQRS', 'modulo' => 'Sitio Web Público y PQRS', 'descripcion' => 'Atender peticiones, quejas y reclamos.', 'orden' => 91],
            ['clave' => 'usuarios.manage', 'nombre' => 'Administrar usuarios', 'modulo' => 'Usuarios y Roles', 'descripcion' => 'Crear, editar, activar/desactivar usuarios y permisos individuales.', 'orden' => 100],
            ['clave' => 'roles.manage', 'nombre' => 'Administrar roles y permisos', 'modulo' => 'Usuarios y Roles', 'descripcion' => 'Crear, editar, eliminar roles y definir sus permisos.', 'orden' => 101],
        ];

        foreach ($catalogo as $item) {
            DB::table('permisos')->updateOrInsert(
                ['clave' => $item['clave']],
                array_merge($item, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // Sembrar divisiones existentes del código solo si rol_permiso aún está vacío
        if (DB::table('rol_permiso')->count() === 0 && !empty($roleIds)) {
            $permisoIds = DB::table('permisos')->pluck('id', 'clave');
            $baseClaves = [
                'documentos.view',
                'sgc.view',
                'reservas.view',
                'eventos.view',
                'cumpleanos.view',
                'multimedia.view',
            ];

            $rows = [];
            foreach ($roleIds as $rId) {
                $clavesRol = $baseClaves;

                // Divisiones existentes codificadas en el sistema
                if (in_array((int) $rId, [1, 2], true)) {
                    $clavesRol[] = 'powerbi.view';
                }
                if ((int) $rId === 5) {
                    $clavesRol[] = 'reservas.approve';
                }
                if ((int) $rId === 10) {
                    $clavesRol[] = 'reservas.attend';
                }

                foreach (array_unique($clavesRol) as $clave) {
                    if (isset($permisoIds[$clave])) {
                        $rows[] = [
                            'rol_id' => (int) $rId,
                            'permiso_id' => (int) $permisoIds[$clave],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
            }

            if (!empty($rows)) {
                DB::table('rol_permiso')->insert($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_permiso');
        Schema::dropIfExists('rol_permiso');
        Schema::dropIfExists('permisos');
    }
};
