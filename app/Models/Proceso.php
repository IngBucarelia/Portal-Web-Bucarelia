<?php

// app/Models/Proceso.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    protected $fillable = ['nombre','descripcion','activo'];

    public function documentos()
    {
        return $this->hasMany(DocumentoSGC::class);
    }
}