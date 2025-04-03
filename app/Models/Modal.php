<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modal extends Model
{
    use HasFactory;

    protected $table = 'modals'; // Nombre de la tabla

    protected $fillable = ['titulo', 'texto', 'imagen'];
}
