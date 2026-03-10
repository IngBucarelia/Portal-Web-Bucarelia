<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Multimedia extends Model
{
    protected $table = 'multimedia';

    protected $fillable = [
        'titulo',
        'descripcion',
        'archivo',
        'tipo',
        'user_id',
        'descargas',
        'activo'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}