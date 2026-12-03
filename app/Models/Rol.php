<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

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
        return $this->hasMany(User::class, 'rol_id');
    }

    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'rol_permiso', 'rol_id', 'permiso_id')->withTimestamps();
    }
}
