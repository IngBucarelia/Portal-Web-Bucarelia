<?php

// app/Models/Proceso.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    protected $fillable = ['nombre', 'activo'];

    public function documentos()
    {
        return $this->hasMany(DocumentoSGC::class);
    }

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'proceso_usuario', 'proceso_id', 'user_id')
            ->withTimestamps();
    }
}