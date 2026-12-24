<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modal extends Model
{
    use HasFactory;

    protected $table = 'modals'; // Nombre de la tabla

    protected $fillable = ['titulo', 'texto', 'imagen'];

    public function esVideo(): bool
    {
        $extension = strtolower(pathinfo((string) $this->imagen, PATHINFO_EXTENSION));

        return in_array($extension, ['mp4', 'webm', 'mov'], true);
    }

    public function tipoArchivo(): string
    {
        return $this->esVideo() ? 'video' : 'imagen';
    }
}
