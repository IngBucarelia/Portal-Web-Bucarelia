<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'sala_id',
        'user_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'motivo',
        'estado',
        'atendido_por',
        'atendida',
        'observaciones_atencion'
    ];

    public function sala()
    {
        return $this->belongsTo(Sala::class);
    }

    public function recursos()
    {
        return $this->belongsToMany(Recurso::class, 'reserva_recurso');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function encargado()
    {
        return $this->belongsTo(User::class, 'atendido_por');
    }
    public function atendidoPor()
    {
        return $this->belongsTo(User::class, 'atendido_por');
    }
}