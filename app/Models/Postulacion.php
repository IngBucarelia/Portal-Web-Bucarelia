<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
     protected $table = 'postulaciones';
    protected $fillable = [
        'vacante_id',
        'acepta_requisitos','acepta_datos',
        'documento','nombre','residencia',
        'fecha_nacimiento','nacionalidad','edad',
        'email','whatsapp','celular_principal','celular_secundario',
        'nivel_estudio',
        'referencia_nombre','referencia_telefono','referencia_parentesco',
        'familiares_empresa',
        'cv',
        'estado',
        'experiencia_laboral'
    ];

    public function vacante()
    {
        return $this->belongsTo(Vacante::class);
    }
}