<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudAjuste extends Model
{
    protected $table = 'solicitudes_ajuste';
    protected $fillable = [
        'documento_sgc_id',
        'user_id',
        'comentario',
        'estado'
    ];

    public function documento()
    {
        return $this->belongsTo(DocumentoSGC::class, 'documento_sgc_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}