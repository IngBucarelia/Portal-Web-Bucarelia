<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SyncLegacyMigrations extends Command
{
    protected $signature = 'migrations:sync-legacy {--dry-run : Muestra qué migraciones se registrarían sin modificar la base de datos}';

    protected $description = 'Registra en la tabla migrations las migraciones históricas cuyas tablas/columnas ya existen en la BD';

    /**
     * Migraciones previas al sistema granular de permisos y su verificación real en esquema.
     *
     * @return array<string, array{type: 'table'|'column', table: string, column?: string}>
     */
    private function legacyChecks(): array
    {
        return [
            '2014_10_12_000000_create_users_table' => ['type' => 'table', 'table' => 'users'],
            '2014_10_12_100000_create_password_reset_tokens_table' => ['type' => 'table', 'table' => 'password_reset_tokens'],
            '2019_08_19_000000_create_failed_jobs_table' => ['type' => 'table', 'table' => 'failed_jobs'],
            '2019_12_14_000001_create_personal_access_tokens_table' => ['type' => 'table', 'table' => 'personal_access_tokens'],
            '2024_04_01_193934_create_vacantes' => ['type' => 'table', 'table' => 'vacantes'],
            '2024_04_02_193002_create_noticias' => ['type' => 'table', 'table' => 'noticias'],
            '2024_04_08_152738_create_documentos' => ['type' => 'table', 'table' => 'documentos'],
            '2024_07_05_155733_add_carpeta_to_documentos_table' => ['type' => 'column', 'table' => 'documentos', 'column' => 'carpeta'],
            '2024_07_05_200228_create_circular_table' => ['type' => 'table', 'table' => 'circular'],
            '2024_07_05_201145_create_detalle_descarga_table' => ['type' => 'table', 'table' => 'detalle_descarga'],
            '2024_07_09_200140_create_pqrs' => ['type' => 'table', 'table' => 'pqrs'],
            '2025_03_17_191510_create_productos_table' => ['type' => 'table', 'table' => 'productos'],
            '2025_03_18_175959_create_documentos_publicos_table' => ['type' => 'table', 'table' => 'documentos_publicos'],
            '2025_04_03_191827_create_powerbi_url_table' => ['type' => 'table', 'table' => 'powerbi_url'],
            '2026_02_18_202742_create_eventos_table' => ['type' => 'table', 'table' => 'eventos'],
            '2026_02_20_161336_create_cumpleano_trabajadors_table' => ['type' => 'table', 'table' => 'cumpleano_trabajadors'],
            '2026_02_26_131157_create_salas_table' => ['type' => 'table', 'table' => 'salas'],
            '2026_02_26_131244_create_recursos_table' => ['type' => 'table', 'table' => 'recursos'],
            '2026_02_26_131311_create_reservas_table' => ['type' => 'table', 'table' => 'reservas'],
            '2026_02_26_131344_create_reserva_recurso_table' => ['type' => 'table', 'table' => 'reserva_recurso'],
            '2026_02_26_134641_add_estado_to_reservas_table' => ['type' => 'column', 'table' => 'reservas', 'column' => 'estado'],
            '2026_02_26_135313_add_color_to_salas_table' => ['type' => 'column', 'table' => 'salas', 'column' => 'color'],
            '2026_02_26_142240_create_reserva_recurso_table' => ['type' => 'table', 'table' => 'reserva_recurso'],
            '2026_03_02_093710_create_procesos_table' => ['type' => 'table', 'table' => 'procesos'],
            '2026_03_02_094250_create_roles_table' => ['type' => 'table', 'table' => 'roles'],
            '2026_03_02_094342_create_documentos_sgc_table' => ['type' => 'table', 'table' => 'documentos_sgc'],
            '2026_03_02_094448_create_documento_rol_table' => ['type' => 'table', 'table' => 'documento_rol'],
            '2026_03_02_095046_create_documento_descargas_table' => ['type' => 'table', 'table' => 'documento_descargas'],
            '2026_03_02_135610_create_procesos_table' => ['type' => 'table', 'table' => 'procesos'],
            '2026_03_02_152600_add_codigo_to_documentos_sgc_table' => ['type' => 'column', 'table' => 'documentos_sgc', 'column' => 'codigo'],
            '2026_03_02_162251_create_solicitud_ajustes_table' => ['type' => 'table_any', 'tables' => ['solicitudes_ajuste', 'solicitud_ajustes']],
            '2026_03_03_131044_create_solicitud_ajustes_table' => ['type' => 'table_any', 'tables' => ['solicitudes_ajuste', 'solicitud_ajustes']],
            '2026_03_03_154954_add_rol_id_to_users_table' => ['type' => 'column', 'table' => 'users', 'column' => 'rol_id'],
            '2026_03_05_094314_create_multimedia_table' => ['type' => 'table', 'table' => 'multimedia'],
            '2026_03_19_161150_create_vacantes_table' => ['type' => 'table', 'table' => 'vacantes'],
            '2026_03_19_161526_create_postulacions_table' => ['type' => 'table', 'table' => 'postulaciones'],
            '2026_03_26_162110_add_estado_to_postulaciones' => ['type' => 'column', 'table' => 'postulaciones', 'column' => 'estado'],
        ];
    }

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $repository = app('migrator')->getRepository();

        if (!$repository->repositoryExists()) {
            if ($dryRun) {
                $this->line('Se crearía el repositorio migrations.');
                $ran = [];
                $nextBatch = 1;
            } else {
                $repository->createRepository();
                $ran = [];
                $nextBatch = 1;
            }
        } else {
            $ran = $repository->getRan();
            $maxBatch = (int) (DB::table('migrations')->max('batch') ?? 0);
            $nextBatch = max(1, $maxBatch);
        }

        $ranLookup = array_flip($ran);
        $registered = 0;

        foreach ($this->legacyChecks() as $migration => $check) {
            if (isset($ranLookup[$migration])) {
                continue;
            }

            if ($check['type'] === 'column') {
                $exists = Schema::hasTable($check['table']) && Schema::hasColumn($check['table'], $check['column'] ?? '');
            } elseif ($check['type'] === 'table_any') {
                $exists = false;
                foreach ($check['tables'] ?? [] as $tbl) {
                    if (Schema::hasTable($tbl)) {
                        $exists = true;
                        break;
                    }
                }
            } else {
                $exists = Schema::hasTable($check['table']);
            }

            if (!$exists) {
                continue;
            }

            if ($dryRun) {
                $this->line("[DryRun] Registraría: {$migration}");
            } else {
                $repository->log($migration, $nextBatch);
                $this->line("Registrada: {$migration}");
            }
            $registered++;
        }

        if ($registered === 0) {
            $this->info('Las migraciones históricas ya estaban sincronizadas.');
        } else {
            $this->info(($dryRun ? 'Pendientes por registrar: ' : 'Migraciones históricas sincronizadas: ') . $registered);
        }

        return self::SUCCESS;
    }
}
