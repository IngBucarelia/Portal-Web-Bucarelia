<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoPublico extends Model {
    use HasFactory;
    protected $table = 'documentos_publicos';
    protected $fillable = ['titulo', 'descripcion', 'archivo'];
}
