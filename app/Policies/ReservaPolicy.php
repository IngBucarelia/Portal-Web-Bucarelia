<?php

namespace App\Policies;

use App\Models\Reserva;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReservaPolicy
{
    public function approve(User $user)
    {
        return $user->tienePermiso('reservas.approve');
    }
}
