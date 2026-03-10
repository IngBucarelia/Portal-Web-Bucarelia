<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoSGC extends Model
{
    protected $table = 'documentos_sgc'; // IMPORTANTE

    protected $fillable = [
        'codigo',
        'titulo',
        'descripcion',
        'archivo',
        'proceso_id',
        'transversal',
        'activo'
    ];

    // 🔗 Proceso dueño del documento
    public function proceso()
    {
        return $this->belongsTo(Proceso::class);
    }

    // 🔗 Roles que pueden ver el documento
    public function roles()
    {
        return $this->belongsToMany(
            Rol::class,
            'documento_rol',
            'documento_sgc_id', // FK correcta
            'rol_id'            // FK correcta
        );
    }

    // 🔗 Historial de descargas
    public function descargas()
    {
        return $this->hasMany(DocumentoDescarga::class, 'documento_sgc_id');
    }

    // 🔗 Solicitudes de ajuste
    public function solicitudesAjuste()
    {
        return $this->hasMany(SolicitudAjuste::class, 'documento_sgc_id');
    }
    
}