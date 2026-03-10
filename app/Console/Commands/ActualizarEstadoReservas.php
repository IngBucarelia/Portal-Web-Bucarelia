<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reserva;
use Carbon\Carbon;

class ActualizarEstadoReservas extends Command
{
    protected $signature = 'reservas:actualizar-estados';
    protected $description = 'Actualiza automáticamente los estados de las reservas';

    public function handle()
    {
        $ahora = Carbon::now();

        $reservas = Reserva::whereIn('estado', ['aprobada', 'en_curso'])->get();

        foreach ($reservas as $reserva) {

            $inicio = Carbon::parse($reserva->fecha.' '.$reserva->hora_inicio);
            $fin    = Carbon::parse($reserva->fecha.' '.$reserva->hora_fin);

            // 👉 EN CURSO
            if ($ahora->between($inicio, $fin)) {
                if ($reserva->estado !== 'en_curso') {
                    $reserva->update(['estado' => 'en_curso']);
                }
            }

            // 👉 FINALIZADA
            if ($ahora->greaterThan($fin)) {
                if ($reserva->estado !== 'finalizada') {
                    $reserva->update(['estado' => 'finalizada']);
                }
            }
        }

        $this->info('Estados de reservas actualizados correctamente');
    }
}