<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BannerSeccionController extends Controller
{
    private const BANNERS = [
        'nosotros' => [
            'title' => 'Nosotros',
            'description' => 'Banner principal de la página Nosotros.',
            'file' => 'portada_somos.jpg',
            'type' => 'image',
        ],
        'historia' => [
            'title' => 'Historia',
            'description' => 'Banner de la página Historia.',
            'file' => 'portada_his.jpg',
            'type' => 'image',
        ],
        'sostenibilidad' => [
            'title' => 'Iniciativas ambientales',
            'description' => 'Banner de la sección de sostenibilidad.',
            'file' => 'portada_iniciativas_amb.jpg',
            'type' => 'image',
        ],
        'pqrs_gestion' => [
            'title' => 'Gestión PQRS',
            'description' => 'Banner de la página de gestión PQRS.',
            'file' => 'img_portada_gestion.jpg',
            'type' => 'image',
        ],
        'pqrs_formulario_consulta' => [
            'title' => 'Formulario y consulta PQRS',
            'description' => 'Banner compartido por el formulario y la consulta de PQRS.',
            'file' => 'portada_pqrs.jpg',
            'type' => 'image',
            'shared' => true,
        ],
        'pqrs_atencion_cliente' => [
            'title' => 'Atención al cliente',
            'description' => 'Banner de la página de atención al cliente.',
            'file' => 'portada_atencion_cliente.jpg',
            'type' => 'image',
        ],
        'multimedia' => [
            'title' => 'Multimedia',
            'description' => 'Video de portada de la sección Multimedia.',
            'file' => 'banermultimedia.mp4',
            'type' => 'video',
        ],
        'contacto' => [
            'title' => 'Contacto',
            'description' => 'Banner del formulario de contacto.',
            'file' => 'portada_contacto.jpg',
            'type' => 'image',
        ],
        'politicas_corporativas' => [
            'title' => 'Políticas corporativas',
            'description' => 'Banner de la página de políticas corporativas.',
            'file' => 'portada_politicas.jpg',
            'type' => 'image',
        ],
    ];

    private function ensureCanManageBanners(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('banners.manage'), 403);
    }

    private function resolveBannerFile(array $banner): string
    {
        if ($banner['type'] === 'video') {
            return $banner['file'];
        }

        $baseName = pathinfo($banner['file'], PATHINFO_FILENAME);
        foreach (['png', 'jpg'] as $extension) {
            $candidate = $baseName . '.' . $extension;
            if (is_file(public_path('storage/img/' . $candidate))) {
                return $candidate;
            }
        }

        return $baseName . '.jpg';
    }

    public function index()
    {
        $this->ensureCanManageBanners();

        $banners = collect(self::BANNERS)->map(function (array $banner, string $key) {
            $file = $this->resolveBannerFile($banner);
            $path = public_path('storage/img/' . $file);
            $banner['key'] = $key;
            $banner['file'] = $file;
            $banner['exists'] = is_file($path);
            $banner['url'] = asset('storage/img/' . $banner['file'])
                . '?v=' . ($banner['exists'] ? filemtime($path) : 0);

            return $banner;
        })->values();

        return view('admin.banners.index', compact('banners'));
    }

    public function update(Request $request, string $key)
    {
        $this->ensureCanManageBanners();

        $banner = self::BANNERS[$key] ?? abort(404);
        $field = 'archivo_' . $key;
        $fileRules = $banner['type'] === 'video'
            ? ['required', 'file', 'mimes:mp4', 'max:102400']
            : ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:20480'];

        $request->validate([
            $field => $fileRules,
        ]);

        $file = $request->file($field);
        if (!$file) {
            throw new RuntimeException('No se recibió el archivo seleccionado para el banner.');
        }

        $baseName = pathinfo($banner['file'], PATHINFO_FILENAME);
        $extension = $banner['type'] === 'video'
            ? 'mp4'
            : ($file->getMimeType() === 'image/png' ? 'png' : 'jpg');
        $storedName = $baseName . '.' . $extension;
        $storedPath = Storage::disk('local')->putFileAs('img', $file, $storedName);
        if ($storedPath === false) {
            throw new RuntimeException('No fue posible guardar el nuevo archivo del banner.');
        }

        if ($banner['type'] === 'image') {
            $alternateExtension = $extension === 'png' ? 'jpg' : 'png';
            $alternatePath = 'img/' . $baseName . '.' . $alternateExtension;
            if (
                Storage::disk('local')->exists($alternatePath)
                && !Storage::disk('local')->delete($alternatePath)
            ) {
                throw new RuntimeException('No fue posible retirar la versión anterior del banner.');
            }
        }

        return redirect()->route('banners.index')
            ->with('alerta', 'Se actualizó el banner de ' . $banner['title'] . '.');
    }
}
