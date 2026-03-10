<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoDescarga extends Model
{
    protected $table = 'documento_descargas';

    protected $fillable = [
        'documento_sgc_id',
        'user_id',
        'fecha_descarga'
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
