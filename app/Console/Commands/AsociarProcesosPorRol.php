<?php

namespace App\Console\Commands;

use App\Models\Proceso;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class AsociarProcesosPorRol extends Command
{
    protected $signature = 'usuarios:asociar-procesos-por-rol {--dry-run : Mostrar las asociaciones sin guardarlas}';

    protected $description = 'Asocia procesos a usuarios actuales cuando el rol coincide claramente por términos o siglas';

    private const STOP_WORDS = ['a', 'al', 'de', 'del', 'el', 'en', 'la', 'las', 'los', 'para', 'por', 'y'];

    private const GENERIC_TERMS = ['administracion', 'general', 'gerencia', 'ingenieria', 'personal'];

    /**
     * @return array<int, string>
     */
    private function terms(string $value): array
    {
        preg_match_all('/[a-z0-9]+/', Str::ascii(mb_strtolower($value)), $matches);

        $terms = [];
        foreach ($matches[0] as $term) {
            if (in_array($term, self::STOP_WORDS, true)) {
                continue;
            }

            if (mb_strlen($term) > 4 && str_ends_with($term, 's')) {
                $term = mb_substr($term, 0, -1);
            }
            if (mb_strlen($term) > 5 && preg_match('/[oa]$/', $term)) {
                $term = mb_substr($term, 0, -1);
            }

            $terms[] = $term;
        }

        return array_values(array_unique($terms));
    }

    private function acronym(string $value): string
    {
        $terms = $this->terms($value);

        return implode('', array_map(static fn (string $term): string => mb_substr($term, 0, 1), $terms));
    }

    public function handle(): int
    {
        $procesos = Proceso::where('activo', true)->orderBy('nombre')->get();
        $processTerms = [];
        $termFrequencies = [];

        foreach ($procesos as $proceso) {
            $terms = $this->terms($proceso->nombre);
            $processTerms[$proceso->id] = $terms;

            foreach ($terms as $term) {
                $termFrequencies[$term] = ($termFrequencies[$term] ?? 0) + 1;
            }
        }

        $plan = [];
        foreach (User::with('rol')->orderBy('id')->get() as $user) {
            $role = $user->effectiveRol();
            if (!$role) {
                continue;
            }

            $roleTerms = $this->terms($role->nombre);
            $roleTermSet = array_fill_keys($roleTerms, true);
            $matchedProcessIds = [];

            foreach ($procesos as $proceso) {
                $terms = $processTerms[$proceso->id];
                $allProcessTermsMatch = count(array_diff($terms, $roleTerms)) === 0;
                $acronymMatches = in_array($this->acronym($proceso->nombre), $roleTerms, true);
                $hasUniqueTermMatch = false;

                foreach ($terms as $term) {
                    if (
                        isset($roleTermSet[$term])
                        && ($termFrequencies[$term] ?? 0) === 1
                        && !in_array($term, self::GENERIC_TERMS, true)
                    ) {
                        $hasUniqueTermMatch = true;
                        break;
                    }
                }

                if ($allProcessTermsMatch || $acronymMatches || $hasUniqueTermMatch) {
                    $matchedProcessIds[] = (int) $proceso->id;
                }
            }

            if ($matchedProcessIds !== []) {
                $plan[] = [
                    'user' => $user,
                    'role' => $role->nombre,
                    'process_ids' => $matchedProcessIds,
                ];
            }
        }

        $grouped = [];
        foreach ($plan as $assignment) {
            $key = $assignment['role'];
            $grouped[$key]['users'] = ($grouped[$key]['users'] ?? 0) + 1;
            $grouped[$key]['process_ids'] = array_values(array_unique(array_merge(
                $grouped[$key]['process_ids'] ?? [],
                $assignment['process_ids']
            )));
        }

        foreach ($grouped as $roleName => $assignment) {
            $names = $procesos->whereIn('id', $assignment['process_ids'])->pluck('nombre')->implode(', ');
            $this->line("{$roleName} ({$assignment['users']} usuarios): {$names}");
        }

        if ($this->option('dry-run')) {
            $this->info('Vista previa únicamente; no se guardaron asociaciones.');

            return self::SUCCESS;
        }

        $linkedPairs = 0;
        foreach ($plan as $assignment) {
            $assignment['user']->procesos()->syncWithoutDetaching($assignment['process_ids']);
            $linkedPairs += count($assignment['process_ids']);
        }

        $this->info("Asociación completada: {$linkedPairs} vínculos revisados en " . count($plan) . ' usuarios.');

        return self::SUCCESS;
    }
}
