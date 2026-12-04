<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacante extends Model
{
    protected $fillable = [
        'titulo','descripcion',
        'imagen',
        'estudios','conocimientos','destrezas',
        'experiencia','requisitos_adicionales','activa','estado'
    ];

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}