<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Rol.php
class Rol extends Model
{
    protected $table = 'roles'; // 👈 obligatorio
    protected $fillable = ['nombre'];

    public function documentos()
    {
        return $this->belongsToMany(
            DocumentoSGC::class,
            'documento_rol',
            'rol_id',
            'documento_sgc_id'
        );
    }

    public function usuarios()
    {
        return $this->hasMany(User::class);
    }
}