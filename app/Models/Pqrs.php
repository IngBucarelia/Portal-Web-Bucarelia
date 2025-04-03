<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pqrs extends Model
{
    use HasFactory;
    protected $fillable = [
        'radicado',
        'respuesta',
        'respondidoPor',
        'archivo', // Nombre del archivo (varchar)
    ];

    // Método para generar el número de radicado
    public static function generateConsecutiveRadicado()
    {
        $radicados = self::orderBy('id', 'desc')->first();
        $nextId = $radicados ? $radicados->id + 1 : 1;

        $radicado = sprintf('RAD-%06d', $nextId); // Formato: RAD-000001
        return $radicado;
    }
}