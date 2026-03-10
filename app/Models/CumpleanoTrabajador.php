<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CumpleanoTrabajador extends Model
{
    use HasFactory;

    protected $fillable = [
        'documento',
        'nombre',
        'cargo',
        'area',
        'fecha_nacimiento',
        'mes_nacimiento',
        'dia_nacimiento',
        'activo'
    ];
    protected static function booted()
    {
        static::saving(function ($model) {
            $model->mes_nacimiento = date('m', strtotime($model->fecha_nacimiento));
            $model->dia_nacimiento = date('d', strtotime($model->fecha_nacimiento));
        });
    }
}
