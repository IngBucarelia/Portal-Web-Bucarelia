<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticias extends Model
{
    use HasFactory;

    protected $table = 'noticias';

    protected $fillable = [
        'titulo',
        'descripcion',
        'foto_noticia',
        'texto_noticia',
        'creado_por',
        'Estado',
    ];

    /**
     * Decodifica la lista de rutas de imágenes almacenadas en foto_noticia.
     *
     * @return array<int, string>
     */
    public function imagenesLista(): array
    {
        $raw = (string) $this->foto_noticia;
        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('strval', $decoded)));
        }

        return [$raw];
    }
}
