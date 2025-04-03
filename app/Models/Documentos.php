<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documentos extends Model
{
    use HasFactory;
    protected $table = 'documentos';
    protected $fillable = [
        'titulo',
        'nombre_doc', // Este campo es de tipo BLOB
        'area_del_documento',
        'creado_por',
        'carpeta',
    ];
}