<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sala extends Model
{
   protected $fillable = ['nombre','ubicacion','capacidad','activo','color'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
