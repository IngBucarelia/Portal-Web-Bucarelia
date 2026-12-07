<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mail_settings')) {
            Schema::create('mail_settings', function (Blueprint $table) {
                $table->id();
                $table->string('mailer', 50)->default('smtp');
                $table->string('host')->nullable();
                $table->unsignedInteger('port')->nullable();
                $table->string('encryption', 20)->nullable();
                $table->string('username')->nullable();
                $table->text('password_encrypted')->nullable();
                $table->string('from_address')->nullable();
                $table->string('from_name')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        $now = now();

        DB::table('permisos')->updateOrInsert(
            ['clave' => 'mail.view'],
            [
                'nombre' => 'Ver configuración y guía SMTP',
                'modulo' => 'Configuración del Sistema',
                'descripcion' => 'Permite consultar el módulo de correo SMTP y la guía paso a paso de contraseña de aplicación.',
                'orden' => 110,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        DB::table('permisos')->updateOrInsert(
            ['clave' => 'mail.manage'],
            [
                'nombre' => 'Configurar contraseña SMTP y enviar pruebas',
                'modulo' => 'Configuración del Sistema',
                'descripcion' => 'Permite actualizar los parámetros SMTP, almacenar la contraseña cifrada en base de datos y enviar correos de prueba.',
                'orden' => 111,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        DB::table('permisos')->whereIn('clave', ['mail.view', 'mail.manage'])->delete();
        Schema::dropIfExists('mail_settings');
    }
};
