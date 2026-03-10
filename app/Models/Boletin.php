<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boletin extends Model
{
    protected $table = 'boletines';

    protected $fillable = [
        'titulo',
        'descripcion',
        'archivo_pdf',
        'mes',
        'anio',
        'activo'
    ];
}