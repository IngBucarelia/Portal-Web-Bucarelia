<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarjetas_bienvenida extends Model
{
    use HasFactory;
    protected $fillable = ['filename', 'url']; // Campos que se pueden llenar
    protected $table = 'tarjetas_bienvenida';
}
